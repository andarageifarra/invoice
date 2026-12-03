@extends('layouts.app')

@section('title', 'Tambah User Baru')

@section('content')
    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Tambah User Baru</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data pelanggan, alamat, dan rincian tagihan layanan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Data belum dapat disimpan.</p>
            <p class="mt-0.5">Periksa kembali field yang ditandai di bawah ini.</p>
        </div>
    @endif

    @if ($layanan->isEmpty())
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada data paket layanan. Jalankan <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-xs">php artisan db:seed --class=DataLayananSeeder</code> terlebih dahulu.
        </div>
    @endif

    @include('data-user._form', [
        'user' => null,
        'formAction' => route('data-user.store'),
        'formMethod' => 'POST',
        'submitLabel' => 'Simpan Data User',
        'cancelRoute' => route('data-user.index'),
        'layanan' => $layanan,
        'suggestedId' => $suggestedId,
        'suggestedNoTagihan' => $suggestedNoTagihan,
        'defaultTglTagihan' => $defaultTglTagihan,
        'defaultJatuhTempo' => $defaultJatuhTempo,
    ])
@endsection
