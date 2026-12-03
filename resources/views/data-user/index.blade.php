@extends('layouts.app')

@section('title', 'Master Pelanggan')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Master Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola data pelanggan Urban Access beserta paket layanan dan harga yang berlaku.</p>
        </div>
        <a href="{{ route('data-user.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
            <span class="text-lg leading-none">+</span>
            Tambah User Baru
        </a>
    </div>

    <form method="GET" action="{{ route('data-user.index') }}"
          class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                </svg>
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama pelanggan, ID user, atau blok alamat..."
                   class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex gap-2">
            <select name="proyeksi_area"
                    class="min-w-40 rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Semua Area</option>
                @foreach (['Celeste', 'Cijambe', 'Retail'] as $option)
                    <option value="{{ $option }}" @selected($area === $option)>{{ $option }}</option>
                @endforeach
            </select>

            <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                Filter
            </button>

            @if ($q !== '' || $area)
                <a href="{{ route('data-user.index') }}"
                   class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">ID User</th>
                        <th scope="col" class="px-5 py-3.5">Pelanggan</th>
                        <th scope="col" class="px-5 py-3.5">Paket Layanan</th>
                        <th scope="col" class="px-5 py-3.5">Proyeksi Area</th>
                        <th scope="col" class="px-5 py-3.5">Blok &amp; Alamat</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Harga Berlaku</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        @php
                            $harga = $user->hargaBerlaku();
                            $areaClass = match ($user->proyeksi_area) {
                                'Celeste' => 'bg-sky-50 text-sky-700 ring-sky-200',
                                'Cijambe' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                'Retail' => 'bg-violet-50 text-violet-700 ring-violet-200',
                                default => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };
                            $statusClass = $user->status_user === 'aktif'
                                ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
                                : 'bg-rose-50 text-rose-700 ring-rose-200';
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-semibold text-slate-700">
                                    {{ $user->id_user }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $user->nama_pelanggan }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $user->no_kontak }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-800">{{ $user->layanan?->nama_layanan ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $user->layanan?->kategori_produk ?? 'Paket tidak ditemukan' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $areaClass }}">
                                    {{ $user->proyeksi_area }}
                                </span>
                            </td>
                            <td class="max-w-56 px-5 py-4 text-slate-600">{{ $user->blok_alamat }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="flex flex-col items-end">
                                    <span class="font-semibold text-slate-900">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                    @if ($user->harga_khusus !== null)
                                        <span class="mt-1 inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-700 ring-1 ring-inset ring-amber-200">
                                            Harga khusus
                                        </span>
                                    @else
                                        <span class="mt-1 text-[10px] uppercase tracking-wide text-slate-400">Harga standar</span>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusClass }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $user->status_user === 'aktif' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ $user->status_user }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada data pelanggan</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($q !== '' || $area)
                                        Tidak ada pelanggan yang cocok dengan filter saat ini.
                                    @else
                                        Mulai dengan menambahkan pelanggan pertama Anda.
                                    @endif
                                </p>
                                @if ($q === '' && ! $area)
                                    <a href="{{ route('data-user.create') }}"
                                       class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                        + Tambah User Baru
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/70 px-5 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <p class="mt-4 text-xs text-slate-500">
        Menampilkan {{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pelanggan.
    </p>
@endsection
