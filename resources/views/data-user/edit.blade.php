@extends('layouts.app')

@section('title', 'Edit Data Pelanggan')

@section('content')
    {{-- Header halaman (sama polanya dengan Master Pelanggan) --}}
    <header class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Edit Data Pelanggan</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Perbarui data <span class="font-medium text-slate-700">{{ $user->nama_pelanggan }}</span> beserta rincian tagihannya.
            </p>
        </div>

        <a href="{{ route('data-user.show', $user->id_user) }}"
           class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Detail Data
        </a>
    </header>

    {{-- Pesan error --}}
    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">!</span>
            <div>
                <p class="font-semibold">Perubahan belum dapat disimpan.</p>
                <p class="mt-0.5">{{ $errors->count() }} isian perlu diperbaiki. Periksa field yang ditandai di bawah ini.</p>
            </div>
        </div>
    @endif

    {{-- Form --}}
    @include('data-user._form', [
        'user' => $user,
        'formAction' => route('data-user.update', $user->id_user),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
        'cancelRoute' => route('data-user.show', $user->id_user),
        'layanan' => $layanan,
        'serviceOptions' => $serviceOptions,
        'suggestedId' => $suggestedId,
        'suggestedNoTagihan' => $suggestedNoTagihan,
        'defaultTglTagihan' => $defaultTglTagihan,
        'defaultJatuhTempo' => $defaultJatuhTempo,
    ])
@endsection