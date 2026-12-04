<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDataUserRequest;
use App\Models\DataInvoice;
use App\Models\DataLayanan;
use App\Models\DataUser;
use App\Services\WhatsAppGateway;
use App\Support\DataUserExcel;
use App\Support\Terbilang;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataUserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $area = $request->query('proyeksi_area');
        $perPage = (int) $request->query('per_page', 10);

        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $areaTotals = DataUser::query()
            ->selectRaw('proyeksi_area, COUNT(*) as total')
            ->groupBy('proyeksi_area')
            ->pluck('total', 'proyeksi_area');

        $areaCounts = [
            'all' => (int) $areaTotals->sum(),
            'Cijambe' => (int) ($areaTotals['Cijambe'] ?? 0),
            'Retail' => (int) ($areaTotals['Retail'] ?? 0),
            'Celeste' => (int) ($areaTotals['Celeste'] ?? 0),
        ];

        $users = DataUser::with('layanan')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_pelanggan', 'like', "%{$q}%")
                        ->orWhere('id_user', 'like', "%{$q}%")
                        ->orWhere('blok', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%")
                        ->orWhere('no_tagihan', 'like', "%{$q}%")
                        ->orWhere('blok_alamat', 'like', "%{$q}%");
                });
            })
            ->when(in_array($area, ['Celeste', 'Cijambe', 'Retail'], true), function ($query) use ($area) {
                $query->where('proyeksi_area', $area);
            })
            ->orderBy('nama_pelanggan')
            ->paginate($perPage)
            ->withQueryString();

        $availablePeriods = DataInvoice::query()
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        return view('data-user.index', [
            'users' => $users,
            'q' => $q,
            'area' => $area,
            'perPage' => $perPage,
            'areaCounts' => $areaCounts,
            'availablePeriods' => $availablePeriods,
        ]);
    }

    public function create(): View
    {
        $layanan = DataLayanan::orderBy('kategori_produk')
            ->orderBy('nama_layanan')
            ->get();

        return view('data-user.create', [
            'layanan' => $layanan,
            'serviceOptions' => $this->serviceOptions($layanan),
            'suggestedId' => $this->generateSuggestedId(),
            'suggestedNoTagihan' => $this->generateSuggestedNoTagihan(),
            'defaultTglTagihan' => now()->format('Y-m-d'),
            'defaultJatuhTempo' => now()->addDays(14)->format('Y-m-d'),
        ]);
    }

    public function show(string $id): View
    {
        $user = DataUser::with('layanan')->findOrFail($id);

        return view('data-user.show', [
            'user' => $user,
        ]);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $periode = trim((string) $request->query('periode', ''));
        $area = trim((string) $request->query('proyeksi_area', ''));
        $spreadsheet = (new DataUserExcel)->export(
            $periode !== '' ? $periode : null,
            $area !== '' ? $area : null,
        );

        $suffix = $periode !== '' ? $periode : now()->format('Ymd-His');

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, "data-invoice-{$suffix}.xlsx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importForm(): View
    {
        return view('data-user.import', [
            'columns' => DataUserExcel::COLUMNS,
        ]);
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'file.required' => 'Pilih file Excel yang akan diimport.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $result = (new DataUserExcel)->import($request->file('file'));

        $message = "Import selesai: {$result['created']} data dibuat, {$result['updated']} data diperbarui, {$result['skipped']} baris dilewati.";

        return redirect()
            ->route('data-user.import')
            ->with('success', $message)
            ->with('import_errors', $result['errors']);
    }

    public function invoices(string $id): View
    {
        $user = DataUser::with('layanan')->findOrFail($id);
        $currentPeriod = now()->format('Y-m');

        $invoices = $user->invoices()->orderBy('periode')->get();
        $hasCurrentPeriod = $invoices->contains(
            fn (DataInvoice $invoice) => $invoice->periode === $currentPeriod
        );

        $entries = $invoices->map(function (DataInvoice $invoice) use ($currentPeriod) {
            return [
                'type' => 'invoice',
                'periode' => $invoice->periode,
                'label' => $invoice->periode_label,
                'invoice' => $invoice,
                'draft' => null,
                'is_past' => $invoice->periode < $currentPeriod,
                'is_active' => $invoice->periode === $currentPeriod,
            ];
        });

        if (! $hasCurrentPeriod && $user->status_user === 'aktif') {
            $entries->push([
                'type' => 'draft',
                'periode' => $currentPeriod,
                'label' => DataInvoice::periodeLabel($currentPeriod),
                'invoice' => null,
                'draft' => $this->buildDraftInvoice($user, $currentPeriod),
                'is_past' => false,
                'is_active' => true,
            ]);
        }

        return view('data-user.invoices', [
            'user' => $user,
            'entries' => $entries->sortBy('periode')->values(),
            'currentPeriod' => $currentPeriod,
            'gatewayConfigured' => app(WhatsAppGateway::class)->isConfigured(),
        ]);
    }

    public function storeInvoice(string $id): RedirectResponse
    {
        $user = DataUser::with('layanan')->findOrFail($id);
        $periode = now()->format('Y-m');

        if ($user->status_user !== 'aktif') {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('error', 'Pelanggan berstatus nonaktif tidak dapat dibuatkan invoice baru.');
        }

        if ($user->invoices()->where('periode', $periode)->exists()) {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('success', 'Invoice periode '.DataInvoice::periodeLabel($periode).' sudah tersedia.');
        }

        $draft = $this->buildDraftInvoice($user, $periode);

        DB::transaction(function () use ($user, $draft) {
            $invoice = DataInvoice::create([
                'id_user' => $user->id_user,
                'periode' => $draft['periode'],
                'no_tagihan' => $draft['no_tagihan'],
                'tgl_tagihan' => $draft['tgl_tagihan']->toDateString(),
                'tgl_jatuh_tempo' => $draft['tgl_jatuh_tempo']->toDateString(),
                'deskripsi_layanan' => $draft['deskripsi_layanan'],
                'nilai' => $draft['nilai'],
                'ppn' => $draft['ppn'],
                'harga_sat' => $draft['harga_sat'],
                'terbilang' => $draft['terbilang'],
                'status_pembayaran' => 'belum_lunas',
            ]);

            $invoice->syncItems($user->resolvedItems());
        });

        return redirect()
            ->route('data-user.invoices', $user->id_user)
            ->with('success', 'Invoice periode '.DataInvoice::periodeLabel($periode).' berhasil dibuat.');
    }

    public function bulkGenerateInvoices(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'proyeksi_area' => ['required', 'in:Cijambe,Retail,Celeste'],
            'periode' => ['nullable', 'date_format:Y-m'],
            'redirect_to' => ['nullable', 'in:index,whatsapp'],
        ], [
            'proyeksi_area.required' => 'Pilih area terlebih dahulu (Cijambe, Retail, atau Celeste) untuk generate invoice.',
        ]);

        $area = $validated['proyeksi_area'];
        $periode = $validated['periode'] ?? now()->format('Y-m');
        $redirectTo = $validated['redirect_to'] ?? 'index';
        [$tahun, $bulan] = array_map('intval', explode('-', $periode));
        $daysInMonth = Carbon::create($tahun, $bulan, 1)->daysInMonth;

        $users = DataUser::with(['layanan', 'items'])
            ->where('status_user', 'aktif')
            ->when($area !== null && $area !== '', fn ($query) => $query->where('proyeksi_area', $area))
            ->orderBy('nama_pelanggan')
            ->get();

        $existingUserIds = DataInvoice::query()
            ->where('periode', $periode)
            ->pluck('id_user')
            ->flip();

        $numbers = DataUser::query()
            ->pluck('no_tagihan')
            ->merge(DataInvoice::query()->pluck('no_tagihan'));

        $nextSeq = $this->maxInvoiceSequence($numbers) + 1;
        $suffix = $this->clientInvoiceSuffix($periode);

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($users, $existingUserIds, $periode, $tahun, $bulan, $daysInMonth, &$nextSeq, $suffix, &$created, &$skipped) {
            foreach ($users as $user) {
                if ($existingUserIds->has($user->id_user)) {
                    $skipped++;

                    continue;
                }

                $draft = $this->buildDraftInvoice($user, $periode);
                $rule = DataUser::billingRuleForArea($user->proyeksi_area);
                $sendDay = $rule['send_day'] ?? ($user->tgl_tagihan?->day ?? now()->day);
                $tglTagihan = Carbon::create($tahun, $bulan, min((int) $sendDay, $daysInMonth));

                $selisihHari = 14;
                if ($user->tgl_tagihan && $user->tgl_jatuh_tempo) {
                    $selisihHari = max(0, (int) $user->tgl_tagihan->diffInDays($user->tgl_jatuh_tempo));
                }

                $tglJatuhTempo = $tglTagihan->copy()->addDays($selisihHari);
                $noTagihan = str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT).$suffix;
                $nextSeq++;

                $invoice = DataInvoice::create([
                    'id_user' => $user->id_user,
                    'periode' => $periode,
                    'no_tagihan' => $noTagihan,
                    'tgl_tagihan' => $tglTagihan->toDateString(),
                    'tgl_jatuh_tempo' => $tglJatuhTempo->toDateString(),
                    'deskripsi_layanan' => $draft['deskripsi_layanan'],
                    'nilai' => $draft['nilai'],
                    'ppn' => $draft['ppn'],
                    'harga_sat' => $draft['harga_sat'],
                    'terbilang' => $draft['terbilang'],
                    'status_pembayaran' => 'belum_lunas',
                ]);

                $invoice->syncItems($user->resolvedItems());
                $created++;
            }
        });

        $areaLabel = $area ? "Area {$area}" : 'Semua Area';
        $periodeLabel = DataInvoice::periodeLabel($periode);
        $message = "Generate invoice {$areaLabel} ({$periodeLabel}) selesai: {$created} invoice dibuat, {$skipped} sudah ada.";

        if ($redirectTo === 'whatsapp') {
            return redirect()
                ->route('data-user.whatsapp.bulk', array_filter([
                    'proyeksi_area' => $area,
                    'periode' => $periode,
                ]))
                ->with('success', $message);
        }

        return redirect()
            ->route('data-user.index', array_filter(['proyeksi_area' => $area]))
            ->with('success', $message);
    }

    public function bulkWhatsapp(Request $request): View
    {
        $area = trim((string) $request->query('proyeksi_area', ''));
        $periode = trim((string) $request->query('periode', now()->format('Y-m')));

        if (! preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = now()->format('Y-m');
        }

        $users = DataUser::with([
            'layanan',
            'invoices' => fn ($query) => $query->where('periode', $periode),
        ])
            ->where('status_user', 'aktif')
            ->when(in_array($area, ['Cijambe', 'Retail', 'Celeste'], true), fn ($query) => $query->where('proyeksi_area', $area))
            ->orderBy('nama_pelanggan')
            ->get();

        $periodeLabel = DataInvoice::periodeLabel($periode);

        $recipients = $users->map(function (DataUser $user) use ($periodeLabel) {
            $invoice = $user->invoices->first();
            $waNumber = preg_replace('/\D+/', '', (string) $user->no_kontak);

            if (str_starts_with($waNumber, '0')) {
                $waNumber = '62'.substr($waNumber, 1);
            }

            if ($invoice) {
                $nominal = 'Rp '.number_format((float) $invoice->nilai, 0, ',', '.');
                $jatuhTempo = $invoice->tgl_jatuh_tempo_formatted ?? '-';
                $signedPdfUrl = $invoice->signedPdfUrl();
                $message = "Halo {$user->nama_pelanggan}, berikut tagihan Urban Access periode {$periodeLabel}.\n\nNo Tagihan: {$invoice->no_tagihan}\nJatuh Tempo: {$jatuhTempo}\nTotal: {$nominal}\nUnduh Invoice PDF: {$signedPdfUrl}\n\nTerima kasih.";
            } else {
                $signedPdfUrl = null;
                $message = '';
            }

            return [
                'id_user' => $user->id_user,
                'nama_pelanggan' => $user->nama_pelanggan,
                'proyeksi_area' => $user->proyeksi_area,
                'blok_atau_alamat' => $user->proyeksi_area === 'Retail' ? ($user->alamat_lengkap ?: '-') : ($user->blok ?: '-'),
                'no_kontak' => $user->no_kontak ?? '-',
                'wa_number' => $waNumber,
                'has_invoice' => $invoice !== null,
                'no_tagihan' => $invoice?->no_tagihan ?? 'Belum digenerate',
                'nilai' => $invoice ? (float) $invoice->nilai : $user->hargaBerlaku(),
                'status_pembayaran' => $invoice?->status_pembayaran ?? 'belum_dibuat',
                'pdf_url' => $invoice ? route('data-user.invoices.download', [$user->id_user, $invoice->periode]) : null,
                'signed_pdf_url' => $signedPdfUrl,
                'message' => $message,
                'wa_url' => ($invoice && $waNumber !== '') ? 'https://wa.me/'.$waNumber.'?text='.rawurlencode($message) : null,
            ];
        })->sortBy(fn (array $item) => [$item['has_invoice'] ? 0 : 1, $item['no_tagihan'], $item['nama_pelanggan']])->values();

        $missingInvoiceCount = $recipients->where('has_invoice', false)->count();

        $gateway = app(WhatsAppGateway::class);

        return view('data-user.whatsapp-bulk', [
            'area' => $area,
            'periode' => $periode,
            'periodeLabel' => $periodeLabel,
            'recipients' => $recipients,
            'missingInvoiceCount' => $missingInvoiceCount,
            'gatewayConfigured' => $gateway->isConfigured(),
            'gatewayDriver' => $gateway->driver(),
        ]);
    }

    public function sendBulkWhatsapp(Request $request, WhatsAppGateway $gateway): RedirectResponse
    {
        $validated = $request->validate([
            'proyeksi_area' => ['nullable', 'in:Cijambe,Retail,Celeste'],
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $area = $validated['proyeksi_area'] ?? null;
        $periode = $validated['periode'];

        if (! $gateway->isConfigured()) {
            return redirect()
                ->route('data-user.whatsapp.bulk', array_filter([
                    'proyeksi_area' => $area,
                    'periode' => $periode,
                ]))
                ->with('error', 'WHATSAPP_TOKEN belum diatur di .env. Atur token Fonnte/Wablas terlebih dahulu untuk mengirim file PDF otomatis.');
        }

        $invoices = DataInvoice::with(['user.layanan', 'user.items', 'items'])
            ->where('periode', $periode)
            ->whereHas('user', function ($query) use ($area) {
                $query->where('status_user', 'aktif');

                if ($area !== null && $area !== '') {
                    $query->where('proyeksi_area', $area);
                }
            })
            ->orderBy('no_tagihan')
            ->get();

        $sent = 0;
        $failed = 0;
        $errors = [];

        foreach ($invoices as $invoice) {
            $user = $invoice->user;
            $waNumber = $this->normalizeWaNumber($user?->no_kontak);

            if ($user === null || $waNumber === '') {
                $failed++;
                $errors[] = "{$invoice->no_tagihan}: nomor WhatsApp tidak valid.";

                continue;
            }

            $pdf = $this->renderInvoicePdf($user, $invoice);
            $caption = $this->buildWhatsappCaption($user, $invoice);
            $result = $gateway->sendDocument($waNumber, $caption, $pdf['filename'], $pdf['content']);

            if ($result['ok']) {
                $sent++;
            } else {
                $failed++;
                $errors[] = "{$user->nama_pelanggan} ({$invoice->no_tagihan}): {$result['message']}";
            }
        }

        $redirect = redirect()->route('data-user.whatsapp.bulk', array_filter([
            'proyeksi_area' => $area,
            'periode' => $periode,
        ]));

        if ($errors !== []) {
            $redirect->with('wa_errors', $errors);
        }

        return $redirect->with('success', "Pengiriman PDF WhatsApp selesai: {$sent} berhasil dikirim, {$failed} gagal/dilewati.");
    }

    public function sendInvoiceWhatsapp(string $id, string $periode, WhatsAppGateway $gateway): RedirectResponse
    {
        [$user, $invoice] = $this->resolveInvoiceForDocument($id, $periode);

        if (! $gateway->isConfigured()) {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('error', 'WHATSAPP_TOKEN belum diatur di .env. Atur token Fonnte/Wablas untuk mengirim file PDF langsung.');
        }

        $waNumber = $this->normalizeWaNumber($user->no_kontak);

        if ($waNumber === '') {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('error', 'Nomor WhatsApp pelanggan tidak valid.');
        }

        $pdf = $this->renderInvoicePdf($user, $invoice);
        $caption = $this->buildWhatsappCaption($user, $invoice);
        $result = $gateway->sendDocument($waNumber, $caption, $pdf['filename'], $pdf['content']);

        if (! $result['ok']) {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('error', "Gagal mengirim PDF ke WhatsApp: {$result['message']}");
        }

        return redirect()
            ->route('data-user.invoices', $user->id_user)
            ->with('success', "File PDF invoice {$invoice->no_tagihan} berhasil dikirim ke WhatsApp {$user->nama_pelanggan}.");
    }

    public function updateInvoicePayment(Request $request, string $id, string $periode): RedirectResponse
    {
        [$user, $invoice] = $this->resolveInvoiceForDocument($id, $periode);

        $validated = $request->validate([
            'status_pembayaran' => ['required', 'in:belum_lunas,lunas'],
            'tgl_bayar' => ['nullable', 'date'],
            'catatan_pembayaran' => ['nullable', 'string', 'max:255'],
        ], [
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.in' => 'Status pembayaran tidak valid.',
            'tgl_bayar.date' => 'Tanggal pembayaran tidak valid.',
            'catatan_pembayaran.max' => 'Catatan pembayaran maksimal 255 karakter.',
        ]);

        $isLunas = $validated['status_pembayaran'] === 'lunas';

        $invoice->update([
            'status_pembayaran' => $validated['status_pembayaran'],
            'tgl_bayar' => $isLunas ? ($validated['tgl_bayar'] ?? now()) : null,
            'catatan_pembayaran' => $isLunas ? (trim((string) ($validated['catatan_pembayaran'] ?? '')) ?: null) : null,
        ]);

        $label = $isLunas ? 'Lunas' : 'Belum Lunas';

        return redirect()
            ->route('data-user.invoices', $user->id_user)
            ->with('success', "Status pembayaran invoice {$invoice->no_tagihan} diperbarui menjadi {$label}.");
    }

    public function previewInvoice(string $id, string $periode): View
    {
        [$user, $invoice] = $this->resolveInvoiceForDocument($id, $periode);

        return view('data-user.invoice-document', [
            'user' => $user,
            'invoice' => $invoice,
            'calibriFonts' => null,
            'printMode' => true,
        ]);
    }

    public function downloadInvoice(string $id, string $periode): Response
    {
        [$user, $invoice] = $this->resolveInvoiceForDocument($id, $periode);

        return $this->buildInvoicePdfResponse($user, $invoice);
    }

    public function downloadSignedInvoice(int $invoice): Response
    {
        $invoiceModel = DataInvoice::with(['user.layanan', 'user.items', 'items'])->findOrFail($invoice);
        $user = $invoiceModel->user;

        abort_if($user === null, 404);

        return $this->buildInvoicePdfResponse($user, $invoiceModel);
    }

    private function buildInvoicePdfResponse(DataUser $user, DataInvoice $invoice): Response
    {
        $pdf = $this->renderInvoicePdf($user, $invoice);

        return response($pdf['content'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$pdf['filename'].'"',
        ]);
    }

    /**
     * @return array{filename: string, content: string}
     */
    private function renderInvoicePdf(DataUser $user, DataInvoice $invoice): array
    {
        $calibriFonts = $this->calibriFontFiles();

        $html = view('data-user.invoice-document', [
            'user' => $user,
            'invoice' => $invoice,
            'calibriFonts' => $calibriFonts,
            'printMode' => true,
        ])->render();

        $options = new Options;
        $options->set('isRemoteEnabled', false);

        if ($calibriFonts !== null) {
            $fontCacheDirectory = storage_path('framework/cache/dompdf');

            if (! is_dir($fontCacheDirectory)
                && ! mkdir($fontCacheDirectory, 0755, true)
                && ! is_dir($fontCacheDirectory)) {
                throw new RuntimeException('Unable to create the Dompdf font cache directory.');
            }

            if (! is_writable($fontCacheDirectory)) {
                throw new RuntimeException('The Dompdf font cache directory is not writable.');
            }

            $options->set('chroot', [base_path(), $calibriFonts['directory']]);
            $options->set('fontDir', $fontCacheDirectory);
            $options->set('fontCache', $fontCacheDirectory);
            $options->set('defaultFont', 'Calibri');
        } else {
            $options->set('defaultFont', 'DejaVu Sans');
        }

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return [
            'filename' => str_replace('/', '-', $invoice->no_tagihan).'.pdf',
            'content' => $dompdf->output(),
        ];
    }

    private function normalizeWaNumber(?string $phone): string
    {
        $waNumber = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }

        return $waNumber;
    }

    private function buildWhatsappCaption(DataUser $user, DataInvoice $invoice): string
    {
        $nominal = 'Rp '.number_format((float) $invoice->nilai, 0, ',', '.');
        $jatuhTempo = $invoice->tgl_jatuh_tempo_formatted ?? '-';

        return "Halo {$user->nama_pelanggan}, terlampir invoice Urban Access periode {$invoice->periode_label}.\n\nNo Tagihan: {$invoice->no_tagihan}\nJatuh Tempo: {$jatuhTempo}\nTotal: {$nominal}\n\nTerima kasih.";
    }

    public function edit(string $id): View
    {
        $user = DataUser::with('items')->findOrFail($id);

        $layanan = DataLayanan::orderBy('kategori_produk')
            ->orderBy('nama_layanan')
            ->get();

        return view('data-user.edit', [
            'user' => $user,
            'layanan' => $layanan,
            'serviceOptions' => $this->serviceOptions($layanan),
            'suggestedId' => $user->id_user,
            'suggestedNoTagihan' => $user->no_tagihan ?? $this->generateSuggestedNoTagihan(),
            'defaultTglTagihan' => $user->tgl_tagihan?->format('Y-m-d') ?? now()->format('Y-m-d'),
            'defaultJatuhTempo' => $user->tgl_jatuh_tempo?->format('Y-m-d') ?? now()->addDays(14)->format('Y-m-d'),
        ]);
    }

    public function store(StoreDataUserRequest $request): RedirectResponse
    {
        $data = $this->normalizeForSave($request->validated());

        DB::transaction(function () use ($data) {
            $items = $data['items'] ?? [];
            unset($data['items']);

            $user = DataUser::create($data);
            $user->syncItems($items !== [] ? $items : $user->resolvedItems());
        });

        return redirect()
            ->route('data-user.index')
            ->with('success', "Data pelanggan {$data['nama_pelanggan']} berhasil disimpan.");
    }

    public function update(StoreDataUserRequest $request, string $id): RedirectResponse
    {
        $user = DataUser::findOrFail($id);
        $data = $this->normalizeForSave($request->validated());

        DB::transaction(function () use ($user, $data) {
            $items = $data['items'] ?? [];
            unset($data['items']);

            $user->update($data);
            $freshUser = $user->fresh();

            if ($items === []) {
                $hargaSat = (float) ($freshUser->harga_sat ?? 0);
                $items = [[
                    'kategori_layanan' => $freshUser->kategori_layanan,
                    'kecepatan' => $freshUser->kecepatan,
                    'deskripsi_layanan' => $freshUser->nama_layanan_tampil !== '-' ? $freshUser->nama_layanan_tampil : 'Layanan Internet',
                    'kuantiti' => 1,
                    'harga_satuan' => $hargaSat,
                ]];
            }

            $freshUser->syncItems($items);
            DataInvoice::syncFromUser($freshUser->fresh('items'));
        });

        return redirect()
            ->route('data-user.show', $user->id_user)
            ->with('success', "Data pelanggan {$user->nama_pelanggan} berhasil diperbarui.");
    }

    public function destroy(string $id): RedirectResponse
    {
        $user = DataUser::findOrFail($id);
        $nama = $user->nama_pelanggan;

        DB::transaction(function () use ($user) {
            $user->delete();
        });

        return redirect()
            ->route('data-user.index')
            ->with('success', "Data pelanggan {$nama} berhasil dihapus.");
    }

    private function normalizeForSave(array $data): array
    {
        return DataUser::normalizeBillingAttributes($data);
    }

    private function resolveInvoiceForDocument(string $id, string $periode): array
    {
        $user = DataUser::with(['layanan', 'items'])->findOrFail($id);
        $invoice = $user->invoices()
            ->with('items')
            ->where('periode', $periode)
            ->firstOrFail();

        return [$user, $invoice];
    }

    private function buildDraftInvoice(DataUser $user, string $periode): array
    {
        [$tahun, $bulan] = array_map('intval', explode('-', $periode));

        $hariTagihan = $user->tgl_tagihan?->day ?? now()->day;
        $hariTagihan = min($hariTagihan, Carbon::create($tahun, $bulan, 1)->daysInMonth);

        $tglTagihan = Carbon::create($tahun, $bulan, $hariTagihan);

        $selisihHari = 14;

        if ($user->tgl_tagihan && $user->tgl_jatuh_tempo) {
            $selisihHari = max(0, $user->tgl_tagihan->diffInDays($user->tgl_jatuh_tempo));
        }

        $tglJatuhTempo = $tglTagihan->copy()->addDays($selisihHari);
        $layanan = $user->layanan;

        if ($user->harga_khusus !== null) {
            $nilai = (float) $user->harga_khusus;
            $ppn = (float) ($user->ppn ?? 0);
            $hargaSat = ($user->harga_sat !== null && (float) $user->nilai === $nilai)
                ? (float) $user->harga_sat
                : max(0, $nilai - $ppn);
            $terbilang = $user->terbilang ?: Terbilang::rupiah($nilai);
        } else {
            $hargaSat = (float) ($user->harga_sat ?? $layanan->dpp ?? 0);
            $ppn = (float) ($user->ppn ?? $layanan->ppn ?? 0);
            $nilai = (float) ($user->nilai ?? ($hargaSat + $ppn));
            $terbilang = $user->terbilang ?: Terbilang::rupiah($nilai);
        }

        return [
            'periode' => $periode,
            'no_tagihan' => $this->resolveNoTagihan($user, $periode),
            'tgl_tagihan' => $tglTagihan,
            'tgl_jatuh_tempo' => $tglJatuhTempo,
            'deskripsi_layanan' => $user->nama_layanan_tampil !== '-' ? $user->nama_layanan_tampil : 'Layanan Internet',
            'nilai' => $nilai,
            'ppn' => $ppn,
            'harga_sat' => $hargaSat,
            'terbilang' => $terbilang,
        ];
    }

    private function resolveNoTagihan(DataUser $user, string $periode): string
    {
        $clientSuffix = $this->clientInvoiceSuffix($periode);
        $legacyPrefix = 'INV/'.str_replace('-', '/', $periode).'/';

        if ($user->no_tagihan
            && (str_ends_with($user->no_tagihan, $clientSuffix) || str_starts_with($user->no_tagihan, $legacyPrefix))
            && ! DataInvoice::where('no_tagihan', $user->no_tagihan)->exists()) {
            return $user->no_tagihan;
        }

        return $this->generateNoTagihanForPeriod($periode);
    }

    private function generateNoTagihanForPeriod(string $periode): string
    {
        $numbers = DataUser::query()
            ->pluck('no_tagihan')
            ->merge(DataInvoice::query()->pluck('no_tagihan'));

        $next = $this->maxInvoiceSequence($numbers) + 1;

        return str_pad((string) $next, 4, '0', STR_PAD_LEFT).$this->clientInvoiceSuffix($periode);
    }

    private function clientInvoiceSuffix(string $periode): string
    {
        [$tahun, $bulan] = array_map('intval', explode('-', $periode));
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ][$bulan] ?? (string) $bulan;

        return '/INV-NON/DPI-PM/'.$romawi.'/'.$tahun;
    }

    private function generateSuggestedId(): string
    {
        $prefix = now()->format('Y').'/DPI/'.now()->format('m').'/';

        $ids = DataUser::query()
            ->where('id_user', 'like', $prefix.'%')
            ->pluck('id_user');

        $next = $this->maxSequenceFromValues($ids) + 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function generateSuggestedNoTagihan(): string
    {
        return $this->generateNoTagihanForPeriod(now()->format('Y-m'));
    }

    /**
     * @param  iterable<int, string|null>  $values
     */
    private function maxInvoiceSequence(iterable $values): int
    {
        $max = 0;

        foreach ($values as $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $value = trim((string) $value);
            $sequence = 0;

            if (preg_match('/^(\d+)\//', $value, $matches)) {
                $sequence = (int) $matches[1];
            } else {
                $segments = explode('/', $value);
                $sequence = (int) end($segments);
            }

            if ($sequence > $max) {
                $max = $sequence;
            }
        }

        return $max;
    }

    /**
     * @param  iterable<int, string|null>  $values
     */
    private function maxSequenceFromValues(iterable $values): int
    {
        $max = 0;

        foreach ($values as $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $segments = explode('/', (string) $value);
            $sequence = (int) end($segments);

            if ($sequence > $max) {
                $max = $sequence;
            }
        }

        return $max;
    }

    /**
     * @param  Collection<int, DataLayanan>  $layanan
     * @return array<int, string>
     */
    private function serviceOptions($layanan): array
    {
        return array_values(array_unique(array_merge(
            DataUser::SERVICE_OPTIONS,
            $layanan->pluck('kategori_produk')->all(),
        )));
    }

    /**
     * @return array{directory: string, regular: string, bold: string, italic: string, bold_italic: string}|null
     */
    private function calibriFontFiles(): ?array
    {
        $windowsDirectory = getenv('WINDIR');

        if ($windowsDirectory === false || $windowsDirectory === '') {
            return null;
        }

        $fontDirectory = rtrim($windowsDirectory, '\\/').DIRECTORY_SEPARATOR.'Fonts';
        $fontFiles = [
            'regular' => 'calibri.ttf',
            'bold' => 'calibrib.ttf',
            'italic' => 'calibrii.ttf',
            'bold_italic' => 'calibriz.ttf',
        ];

        foreach ($fontFiles as $fontFile) {
            if (! is_file($fontDirectory.DIRECTORY_SEPARATOR.$fontFile)) {
                return null;
            }
        }

        $fontUriDirectory = 'file://'.str_replace('\\', '/', $fontDirectory);

        return [
            'directory' => $fontDirectory,
            'regular' => $fontUriDirectory.'/calibri.ttf',
            'bold' => $fontUriDirectory.'/calibrib.ttf',
            'italic' => $fontUriDirectory.'/calibrii.ttf',
            'bold_italic' => $fontUriDirectory.'/calibriz.ttf',
        ];
    }
}
