@extends('layouts.app')

@section('title', 'Paket Layanan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Master Data</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Paket Layanan</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola daftar paket internet, DPP, PPN, dan harga total standar.</p>
        </div>
        <a href="{{ route('data-layanan.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
            <span class="text-lg leading-none">+</span>
            Tambah Paket Layanan
        </a>
    </div>

    <form method="GET" action="{{ route('data-layanan.index') }}"
          class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                </svg>
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari kode layanan, kategori, atau nama paket..."
                   class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex gap-2">
            <select name="kategori_produk"
                    class="min-w-40 rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($kategori === $category)>{{ $category }}</option>
                @endforeach
            </select>

            <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                Filter
            </button>

            @if ($q !== '' || $kategori !== '')
                <a href="{{ route('data-layanan.index') }}"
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
                        <th scope="col" class="px-4 py-3.5">Kode</th>
                        <th scope="col" class="px-4 py-3.5">Paket &amp; Kategori</th>
                        <th scope="col" class="px-4 py-3.5 text-right">DPP</th>
                        <th scope="col" class="px-4 py-3.5 text-right">PPN</th>
                        <th scope="col" class="px-4 py-3.5 text-right">Harga Total</th>
                        <th scope="col" class="px-4 py-3.5 text-center">Pelanggan</th>
                        <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($layanan as $paket)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-4 py-4 font-mono text-xs font-semibold text-slate-700">
                                {{ $paket->kode_layanan }}
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $paket->nama_layanan }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $paket->kategori_produk }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right text-slate-600">{{ $rupiah($paket->dpp) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-right text-slate-600">{{ $rupiah($paket->ppn) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-right font-semibold text-slate-900">{{ $rupiah($paket->harga_total) }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $paket->pengguna_count }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('data-layanan.edit', $paket->kode_layanan) }}"
                                       class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('data-layanan.destroy', $paket->kode_layanan) }}"
                                          onsubmit="return confirm('Hapus paket layanan {{ $paket->nama_layanan }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center text-sm text-slate-500">
                                Belum ada paket layanan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($layanan->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/70 px-5 py-3">
                {{ $layanan->links() }}
            </div>
        @endif
    </div>
@endsection
