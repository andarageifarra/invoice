@extends('layouts.app')

@section('title', 'Edit Data Pelanggan')

@section('content')
    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.show', $user->id_user) }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Detail Data
        </a>
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Data Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui data {{ $user->nama_pelanggan }} beserta rincian tagihannya.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Perubahan belum dapat disimpan.</p>
            <p class="mt-0.5">Periksa kembali field yang ditandai di bawah ini.</p>
        </div>
    @endif

    @if ($layanan->isEmpty())
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada data paket layanan. Jalankan <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-xs">php artisan db:seed --class=DataLayananSeeder</code> terlebih dahulu.
        </div>
    @endif

    @include('data-user._form', [
        'user' => $user,
        'formAction' => route('data-user.update', $user->id_user),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
        'cancelRoute' => route('data-user.show', $user->id_user),
        'layanan' => $layanan,
        'suggestedId' => $suggestedId,
        'suggestedNoTagihan' => $suggestedNoTagihan,
        'defaultTglTagihan' => $defaultTglTagihan,
        'defaultJatuhTempo' => $defaultJatuhTempo,
    ])
@endsection
