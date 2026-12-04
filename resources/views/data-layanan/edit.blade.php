@extends('layouts.app')

@section('title', 'Edit Paket Layanan')

@section('content')
    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-layanan.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Paket Layanan
        </a>
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Master Data</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Paket Layanan</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui rincian paket {{ $layanan->nama_layanan }}.</p>
        </div>
    </div>

    @include('data-layanan._form', [
        'layanan' => $layanan,
        'inUse' => $layanan->pengguna_count > 0,
        'formAction' => route('data-layanan.update', $layanan->kode_layanan),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
