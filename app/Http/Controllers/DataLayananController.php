<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDataLayananRequest;
use App\Models\DataLayanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataLayananController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori_produk', ''));

        $layanan = DataLayanan::query()
            ->withCount('pengguna')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_layanan', 'like', "%{$q}%")
                        ->orWhere('kategori_produk', 'like', "%{$q}%")
                        ->orWhere('nama_layanan', 'like', "%{$q}%");
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori) {
                $query->where('kategori_produk', $kategori);
            })
            ->orderBy('kategori_produk')
            ->orderBy('harga_total')
            ->paginate(10)
            ->withQueryString();

        $categories = DataLayanan::query()
            ->select('kategori_produk')
            ->distinct()
            ->orderBy('kategori_produk')
            ->pluck('kategori_produk');

        return view('data-layanan.index', [
            'layanan' => $layanan,
            'categories' => $categories,
            'q' => $q,
            'kategori' => $kategori,
        ]);
    }

    public function create(): View
    {
        return view('data-layanan.create');
    }

    public function store(StoreDataLayananRequest $request): RedirectResponse
    {
        $data = $this->normalizeForSave($request->validated());

        DataLayanan::create($data);

        return redirect()
            ->route('data-layanan.index')
            ->with('success', "Paket layanan {$data['nama_layanan']} berhasil ditambahkan.");
    }

    public function edit(string $kodeLayanan): View
    {
        $layanan = DataLayanan::withCount('pengguna')->findOrFail($kodeLayanan);

        return view('data-layanan.edit', [
            'layanan' => $layanan,
        ]);
    }

    public function update(StoreDataLayananRequest $request, string $kodeLayanan): RedirectResponse
    {
        $layanan = DataLayanan::findOrFail($kodeLayanan);
        $data = $this->normalizeForSave($request->validated());

        if ($data['kode_layanan'] !== $layanan->kode_layanan && $layanan->pengguna()->exists()) {
            return back()
                ->withInput()
                ->withErrors(['kode_layanan' => 'Kode layanan tidak dapat diubah karena masih digunakan pelanggan.']);
        }

        $layanan->update($data);

        return redirect()
            ->route('data-layanan.index')
            ->with('success', "Paket layanan {$layanan->nama_layanan} berhasil diperbarui.");
    }

    public function destroy(string $kodeLayanan): RedirectResponse
    {
        $layanan = DataLayanan::findOrFail($kodeLayanan);

        if ($layanan->pengguna()->exists()) {
            return redirect()
                ->route('data-layanan.index')
                ->with('error', "Paket {$layanan->nama_layanan} tidak dapat dihapus karena masih digunakan pelanggan.");
        }

        $nama = $layanan->nama_layanan;
        $layanan->delete();

        return redirect()
            ->route('data-layanan.index')
            ->with('success', "Paket layanan {$nama} berhasil dihapus.");
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeForSave(array $data): array
    {
        $hargaTotal = (float) $data['harga_total'];
        $dpp = isset($data['dpp']) && $data['dpp'] !== '' && $data['dpp'] !== null
            ? (float) $data['dpp']
            : round($hargaTotal / 1.11);
        $ppn = isset($data['ppn']) && $data['ppn'] !== '' && $data['ppn'] !== null
            ? (float) $data['ppn']
            : $hargaTotal - $dpp;

        return [
            'kode_layanan' => $data['kode_layanan'],
            'kategori_produk' => $data['kategori_produk'],
            'nama_layanan' => $data['nama_layanan'],
            'harga_total' => $hargaTotal,
            'dpp' => $dpp,
            'ppn' => $ppn,
        ];
    }
}
