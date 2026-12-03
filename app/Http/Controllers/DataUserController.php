<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDataUserRequest;
use App\Models\DataLayanan;
use App\Models\DataUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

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
        ]);
    }

    public function store(StoreDataUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! isset($data['harga_khusus']) || $data['harga_khusus'] === '' || $data['harga_khusus'] === null) {
            $data['harga_khusus'] = null;
        }

        DB::transaction(function () use ($data) {
            DataUser::create($data);
        });

        return redirect()
            ->route('data-user.index')
            ->with('success', "Data pelanggan {$data['nama_pelanggan']} berhasil disimpan.");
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
}
