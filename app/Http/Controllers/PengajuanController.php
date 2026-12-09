<?php

namespace App\Http\Controllers;

use App\Models\DataInvoice;
use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use App\Support\ApplicationDate;
use App\Support\CalibriFontFiles;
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
use RuntimeException;

class PengajuanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $periode = $this->resolvePeriode($request->query('periode'));
        $isHistoryView = $request->boolean('riwayat');

        if (! $isHistoryView) {
            $document = $this->findOrCreateDraft($periode);

            return redirect()->route('pengajuan.documents.show', $document);
        }

        $documentQuery = PengajuanDokumen::query()
            ->where('periode', $periode)
            ->withCount('items')
            ->withSum('items', 'nominal');

        $documentQuery->whereNotNull('generated_at');

        $documents = $documentQuery
            ->orderByDesc('nomor')
            ->get();

        $totalNominal = (float) $documents->sum(fn (PengajuanDokumen $document): float => (float) $document->items_sum_nominal);

        return view('pengajuan.index', [
            'periode' => $periode,
            'periodeLabel' => DataInvoice::periodeLabel($periode),
            'documents' => $documents,
            'totalNominal' => $totalNominal,
        ]);
    }

    public function history(): View
    {
        $periods = PengajuanDokumen::query()
            ->whereNotNull('pengajuan_dokumen.generated_at')
            ->leftJoin('pengajuan', 'pengajuan_dokumen.id', '=', 'pengajuan.pengajuan_dokumen_id')
            ->select('pengajuan_dokumen.periode')
            ->selectRaw('COUNT(DISTINCT pengajuan_dokumen.id) as total_documents')
            ->selectRaw('COALESCE(SUM(pengajuan.nominal), 0) as total_nominal')
            ->groupBy('pengajuan_dokumen.periode')
            ->orderByDesc('pengajuan_dokumen.periode')
            ->paginate(12);

        $totalNominal = (float) DB::table('pengajuan')
            ->join('pengajuan_dokumen', 'pengajuan_dokumen.id', '=', 'pengajuan.pengajuan_dokumen_id')
            ->whereNotNull('pengajuan_dokumen.generated_at')
            ->sum('pengajuan.nominal');

        return view('pengajuan.history', [
            'periods' => $periods,
            'totalNominal' => $totalNominal,
        ]);
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $document = $this->createDocument($validated['periode']);

        return redirect()
            ->route('pengajuan.documents.show', $document)
            ->with('success', "Draft Pengajuan #{$document->nomor} berhasil dibuat.");
    }

    public function showDocument(Request $request, PengajuanDokumen $pengajuanDokumen): View
    {
        $minggu = $this->resolveMinggu($request->query('minggu'));
        $fromHistory = $request->boolean('riwayat');
        $allItems = $pengajuanDokumen->items()
            ->orderBy('minggu')
            ->orderBy('id')
            ->get();

        $weeklyTotals = [
            1 => (float) $allItems->where('minggu', 1)->sum('nominal'),
            2 => (float) $allItems->where('minggu', 2)->sum('nominal'),
            3 => (float) $allItems->where('minggu', 3)->sum('nominal'),
            4 => (float) $allItems->where('minggu', 4)->sum('nominal'),
        ];
        $items = $minggu !== null
            ? $allItems->where('minggu', $minggu)->values()
            : $allItems;

        return view('pengajuan.document', [
            'document' => $pengajuanDokumen,
            'periode' => $pengajuanDokumen->periode,
            'periodeLabel' => DataInvoice::periodeLabel($pengajuanDokumen->periode),
            'minggu' => $minggu,
            'items' => $items,
            'weeklyTotals' => $weeklyTotals,
            'totalNominal' => (float) $items->sum('nominal'),
            'periodHasItems' => $allItems->isNotEmpty(),
            'isGenerated' => $pengajuanDokumen->generated_at !== null,
            'fromHistory' => $fromHistory,
        ]);
    }

    public function generate(Request $request, PengajuanDokumen $pengajuanDokumen): RedirectResponse
    {
        $result = DB::transaction(function () use ($pengajuanDokumen): string {
            $document = PengajuanDokumen::query()
                ->lockForUpdate()
                ->findOrFail($pengajuanDokumen->id);

            if ($document->generated_at !== null) {
                return 'generated';
            }

            if (! $document->items()->exists()) {
                return 'empty';
            }

            $document->forceFill(['generated_at' => now()])->save();

            return 'finalized';
        });
        $minggu = $this->resolveMinggu($request->query('minggu'));
        $fromHistory = $request->boolean('riwayat');
        $redirectParams = array_filter([
            'pengajuanDokumen' => $pengajuanDokumen,
            'minggu' => $minggu,
            'riwayat' => $fromHistory ? 1 : null,
        ], fn ($value) => $value !== null);

        if ($result === 'empty') {
            return redirect()
                ->route('pengajuan.documents.show', $redirectParams)
                ->with('error', 'Tambahkan minimal satu item sebelum generate pengajuan.');
        }

        if ($result === 'generated') {
            return $this->redirectToLockedDocument($pengajuanDokumen, $minggu, $fromHistory);
        }

        return redirect()
            ->route('pengajuan.documents.show', $redirectParams)
            ->with('success', "Pengajuan #{$pengajuanDokumen->nomor} berhasil digenerate dan dikunci.");
    }

    public function store(Request $request, PengajuanDokumen $pengajuanDokumen): RedirectResponse
    {
        $validated = $request->validate([
            'minggu' => ['required', 'integer', 'between:1,4'],
            'nama_item' => ['required', 'string', 'max:150'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'jumlah' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'nominal' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nama_item.required' => 'Nama item pengajuan wajib diisi.',
            'minggu.between' => 'Minggu harus antara 1 sampai 4.',
        ]);

        $satuan = trim((string) ($validated['satuan'] ?? ''));
        $wasCreated = DB::transaction(function () use ($pengajuanDokumen, $validated, $satuan): bool {
            $document = PengajuanDokumen::query()
                ->lockForUpdate()
                ->findOrFail($pengajuanDokumen->id);

            if ($document->generated_at !== null) {
                return false;
            }

            $document->items()->create([
                'periode' => $document->periode,
                'minggu' => (int) $validated['minggu'],
                'nama_item' => trim($validated['nama_item']),
                'satuan' => $satuan !== '' ? $satuan : null,
                'jumlah' => $validated['jumlah'] ?? null,
                'nominal' => (float) ($validated['nominal'] ?? 0),
                'is_rutin' => false,
            ]);

            return true;
        });

        if (! $wasCreated) {
            return $this->redirectToLockedDocument($pengajuanDokumen);
        }

        return redirect()
            ->route('pengajuan.documents.show', array_filter([
                'pengajuanDokumen' => $pengajuanDokumen,
                'minggu' => $this->resolveMinggu($request->input('active_minggu')),
            ]))
            ->with('success', "Item pengajuan {$validated['nama_item']} berhasil ditambahkan.");
    }

    public function update(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'jumlah' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ]);

        $satuan = trim((string) ($validated['satuan'] ?? ''));
        $document = PengajuanDokumen::query()
            ->whereKey($pengajuan->pengajuan_dokumen_id)
            ->firstOrFail();
        $wasUpdated = DB::transaction(function () use ($document, $pengajuan, $validated, $satuan): bool {
            $lockedDocument = PengajuanDokumen::query()
                ->lockForUpdate()
                ->findOrFail($document->id);

            if ($lockedDocument->generated_at !== null) {
                return false;
            }

            $item = $lockedDocument->items()
                ->lockForUpdate()
                ->findOrFail($pengajuan->id);
            $item->update([
                'nominal' => (float) $validated['nominal'],
                'satuan' => $satuan !== '' ? $satuan : null,
                'jumlah' => $validated['jumlah'] ?? null,
            ]);

            return true;
        });

        if (! $wasUpdated) {
            return $this->redirectToLockedDocument($document, $this->resolveMinggu($request->input('active_minggu')));
        }

        return redirect()
            ->route('pengajuan.documents.show', array_filter([
                'pengajuanDokumen' => $document,
                'minggu' => $this->resolveMinggu($request->input('active_minggu')),
            ]))
            ->with('success', "Pengajuan {$pengajuan->nama_item} diperbarui.");
    }

    public function destroy(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $nama = $pengajuan->nama_item;
        $document = PengajuanDokumen::query()
            ->whereKey($pengajuan->pengajuan_dokumen_id)
            ->firstOrFail();
        $wasDeleted = DB::transaction(function () use ($document, $pengajuan): bool {
            $lockedDocument = PengajuanDokumen::query()
                ->lockForUpdate()
                ->findOrFail($document->id);

            if ($lockedDocument->generated_at !== null) {
                return false;
            }

            $lockedDocument->items()
                ->lockForUpdate()
                ->findOrFail($pengajuan->id)
                ->delete();

            return true;
        });

        if (! $wasDeleted) {
            return $this->redirectToLockedDocument($document, $this->resolveMinggu($request->input('active_minggu')));
        }

        return redirect()
            ->route('pengajuan.documents.show', array_filter([
                'pengajuanDokumen' => $document,
                'minggu' => $this->resolveMinggu($request->input('active_minggu')),
            ]))
            ->with('success', "Item {$nama} dihapus.");
    }

    public function previewPdf(Request $request): View
    {
        $data = $this->buildPdfData($request);

        return view('pengajuan.pdf', array_merge($data, ['printMode' => false]));
    }

    public function downloadPdf(Request $request): Response
    {
        $data = $this->buildPdfData($request);
        $calibriFonts = CalibriFontFiles::locate();

        if ($calibriFonts === null) {
            throw new RuntimeException('Calibri font files are required to generate the pengajuan PDF.');
        }

        $fontCacheDirectory = storage_path('framework/cache/dompdf');

        if (! is_dir($fontCacheDirectory)
            && ! mkdir($fontCacheDirectory, 0755, true)
            && ! is_dir($fontCacheDirectory)) {
            throw new RuntimeException('Unable to create the Dompdf font cache directory.');
        }

        if (! is_writable($fontCacheDirectory)) {
            throw new RuntimeException('The Dompdf font cache directory is not writable.');
        }

        $html = view('pengajuan.pdf', array_merge($data, [
            'printMode' => true,
            'calibriFonts' => $calibriFonts,
        ]))->render();

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('chroot', [base_path(), $calibriFonts['directory']]);
        $options->set('fontDir', $fontCacheDirectory);
        $options->set('fontCache', $fontCacheDirectory);
        $options->set('defaultFont', 'Calibri');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape');
        $dompdf->render();

        $suffix = "{$data['periode']}-{$data['nomorPengajuan']}";

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="pengajuan-'.$suffix.'.pdf"',
        ]);
    }

    /**
     * @return array{document: PengajuanDokumen, nomorPengajuan: int, periode: string, periodeLabel: string, minggu: ?int, fromHistory: bool, tanggal: Carbon, items: Collection<int, Pengajuan>, totalNominal: float, terbilang: string}
     */
    private function buildPdfData(Request $request): array
    {
        $validated = $request->validate([
            'dokumen_id' => ['required', 'integer', 'exists:pengajuan_dokumen,id'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $document = PengajuanDokumen::query()->findOrFail((int) $validated['dokumen_id']);
        $periode = $document->periode;
        $minggu = $this->resolveMinggu($request->query('minggu'));
        $tanggal = Carbon::parse($validated['tanggal'] ?? ApplicationDate::today()->toDateString());

        $items = $document->items()
            ->when($minggu !== null, fn ($query) => $query->where('minggu', $minggu))
            ->orderBy('minggu')
            ->orderBy('id')
            ->get();

        $totalNominal = (float) $items->sum('nominal');

        return [
            'document' => $document,
            'nomorPengajuan' => $document->nomor,
            'periode' => $periode,
            'periodeLabel' => DataInvoice::periodeLabel($periode),
            'minggu' => $minggu,
            'fromHistory' => $request->boolean('riwayat'),
            'tanggal' => $tanggal,
            'items' => $items,
            'totalNominal' => $totalNominal,
            'terbilang' => Terbilang::rupiah($totalNominal),
        ];
    }

    private function resolvePeriode(mixed $value): string
    {
        $periode = trim((string) $value);

        return preg_match('/^\d{4}-\d{2}$/', $periode) === 1
            ? $periode
            : ApplicationDate::today()->format('Y-m');
    }

    private function resolveMinggu(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $minggu = (int) $value;

        return ($minggu >= 1 && $minggu <= 4) ? $minggu : null;
    }

    private function findOrCreateDraft(string $periode): PengajuanDokumen
    {
        return DB::transaction(function () use ($periode): PengajuanDokumen {
            $documents = PengajuanDokumen::query()
                ->where('periode', $periode)
                ->orderByDesc('nomor')
                ->lockForUpdate()
                ->get();
            $draft = $documents->first(
                fn (PengajuanDokumen $document): bool => $document->generated_at === null,
            );

            if ($draft !== null) {
                return $draft;
            }

            $number = ($documents->first()?->nomor ?? 0) + 1;

            return PengajuanDokumen::create([
                'periode' => $periode,
                'nomor' => $number,
            ]);
        });
    }

    private function createDocument(string $periode): PengajuanDokumen
    {
        return DB::transaction(function () use ($periode): PengajuanDokumen {
            $latestDocument = PengajuanDokumen::query()
                ->where('periode', $periode)
                ->orderByDesc('nomor')
                ->lockForUpdate()
                ->first();
            $number = ($latestDocument?->nomor ?? 0) + 1;

            return PengajuanDokumen::create([
                'periode' => $periode,
                'nomor' => $number,
            ]);
        });
    }

    private function redirectToLockedDocument(
        PengajuanDokumen $document,
        ?int $minggu = null,
        bool $fromHistory = false,
    ): RedirectResponse {
        return redirect()
            ->route('pengajuan.documents.show', array_filter([
                'pengajuanDokumen' => $document,
                'minggu' => $minggu,
                'riwayat' => $fromHistory ? 1 : null,
            ], fn ($value) => $value !== null))
            ->with('error', "Pengajuan #{$document->nomor} sudah digenerate dan tidak dapat diubah.");
    }
}
