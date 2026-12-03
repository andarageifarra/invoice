<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDataUserRequest;
use App\Models\DataInvoice;
use App\Models\DataLayanan;
use App\Models\DataUser;
use App\Support\DataUserExcel;
use App\Support\Terbilang;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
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
            ->paginate(10)
            ->withQueryString();

        return view('data-user.index', [
            'users' => $users,
            'q' => $q,
            'area' => $area,
        ]);
    }

    public function create(): View
    {
        $layanan = DataLayanan::orderBy('kategori_produk')
            ->orderBy('nama_layanan')
            ->get();

        return view('data-user.create', [
            'layanan' => $layanan,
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

    public function exportExcel(): StreamedResponse
    {
        $spreadsheet = (new DataUserExcel)->export();

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, 'data-user-'.now()->format('Ymd-His').'.xlsx', [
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

        if (! $hasCurrentPeriod) {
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
        ]);
    }

    public function storeInvoice(string $id): RedirectResponse
    {
        $user = DataUser::with('layanan')->findOrFail($id);
        $periode = now()->format('Y-m');

        if ($user->invoices()->where('periode', $periode)->exists()) {
            return redirect()
                ->route('data-user.invoices', $user->id_user)
                ->with('success', 'Invoice periode '.DataInvoice::periodeLabel($periode).' sudah tersedia.');
        }

        $draft = $this->buildDraftInvoice($user, $periode);

        DB::transaction(function () use ($user, $draft) {
            DataInvoice::create([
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
            ]);
        });

        return redirect()
            ->route('data-user.invoices', $user->id_user)
            ->with('success', 'Invoice periode '.DataInvoice::periodeLabel($periode).' berhasil dibuat.');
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

        $filename = str_replace('/', '-', $invoice->no_tagihan).'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function edit(string $id): View
    {
        $user = DataUser::findOrFail($id);

        $layanan = DataLayanan::orderBy('kategori_produk')
            ->orderBy('nama_layanan')
            ->get();

        return view('data-user.edit', [
            'user' => $user,
            'layanan' => $layanan,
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
            DataUser::create($data);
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
            $user->update($data);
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
        $data['proyeksi_area'] = $data['alamat'];
        $data['blok_alamat'] = trim($data['blok']).' / '.trim($data['alamat']);

        if (! isset($data['harga_khusus']) || $data['harga_khusus'] === '' || $data['harga_khusus'] === null) {
            $data['harga_khusus'] = null;
        }

        if (! isset($data['email']) || $data['email'] === '') {
            $data['email'] = null;
        }

        if (! isset($data['terbilang']) || $data['terbilang'] === '') {
            $data['terbilang'] = Terbilang::rupiah($data['harga_sat']);
        }

        return $data;
    }

    private function resolveInvoiceForDocument(string $id, string $periode): array
    {
        $user = DataUser::with('layanan')->findOrFail($id);
        $invoice = $user->invoices()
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

        $nilai = (float) ($user->nilai ?? $layanan->dpp ?? 0);
        $ppn = (float) ($user->ppn ?? $layanan->ppn ?? 0);
        $hargaSat = (float) ($user->harga_sat ?? $user->harga_khusus ?? $layanan->harga_total ?? 0);
        $terbilang = $user->terbilang ?: Terbilang::rupiah($hargaSat);

        return [
            'periode' => $periode,
            'no_tagihan' => $this->resolveNoTagihan($user, $periode),
            'tgl_tagihan' => $tglTagihan,
            'tgl_jatuh_tempo' => $tglJatuhTempo,
            'deskripsi_layanan' => $user->deskripsi_layanan ?: ($layanan->nama_layanan ?? 'Layanan Internet'),
            'nilai' => $nilai,
            'ppn' => $ppn,
            'harga_sat' => $hargaSat,
            'terbilang' => $terbilang,
        ];
    }

    private function resolveNoTagihan(DataUser $user, string $periode): string
    {
        $prefix = 'INV/'.str_replace('-', '/', $periode).'/';

        if ($user->no_tagihan
            && str_starts_with($user->no_tagihan, $prefix)
            && ! DataInvoice::where('no_tagihan', $user->no_tagihan)->exists()) {
            return $user->no_tagihan;
        }

        return $this->generateNoTagihanForPeriod($periode);
    }

    private function generateNoTagihanForPeriod(string $periode): string
    {
        $prefix = 'INV/'.str_replace('-', '/', $periode).'/';

        $lastNumber = DataInvoice::query()
            ->where('no_tagihan', 'like', $prefix.'%')
            ->orderByDesc('no_tagihan')
            ->value('no_tagihan');

        $next = 1;

        if ($lastNumber) {
            $segments = explode('/', (string) $lastNumber);
            $next = ((int) end($segments)) + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function generateSuggestedId(): string
    {
        $prefix = now()->format('Y').'/DPI/'.now()->format('m').'/';

        $lastId = DataUser::query()
            ->where('id_user', 'like', $prefix.'%')
            ->orderByDesc('id_user')
            ->value('id_user');

        $next = 1;

        if ($lastId) {
            $segments = explode('/', (string) $lastId);
            $next = ((int) end($segments)) + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function generateSuggestedNoTagihan(): string
    {
        $prefix = 'INV/'.now()->format('Y/m').'/';

        $lastNumber = collect([
            DataUser::query()
                ->where('no_tagihan', 'like', $prefix.'%')
                ->orderByDesc('no_tagihan')
                ->value('no_tagihan'),
            DataInvoice::query()
                ->where('no_tagihan', 'like', $prefix.'%')
                ->orderByDesc('no_tagihan')
                ->value('no_tagihan'),
        ])->filter()->sortDesc()->first();

        $next = 1;

        if ($lastNumber) {
            $segments = explode('/', (string) $lastNumber);
            $next = ((int) end($segments)) + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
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
