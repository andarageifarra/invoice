@extends('layouts.app')

@section('title', 'Edit Data Pelanggan')

@section('content')
    {{-- Tombol kembali --}}
    <a href="{{ route('data-user.show', $user->id_user) }}"
       class="mb-4 inline-flex w-fit items-center gap-2 rounded-md bg-white px-3.5 py-2 text-sm font-semibold text-[#082567] ring-1 ring-inset ring-slate-300 transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Detail Data
    </a>

    {{-- Header halaman --}}
    <section class="mb-6 rounded-lg bg-[#082567] px-5 py-6 text-white sm:px-8">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#F8E6A0] text-[#082567]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Data User</p>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Edit Data Pelanggan</h1>
                <p class="mt-0.5 text-sm text-[#D3DEEE]">
                    Perbarui data <span class="font-semibold text-white">{{ $user->nama_pelanggan }}</span> beserta rincian tagihannya.
                </p>
            </div>
        </div>
    </section>

    {{-- Pesan error --}}
    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">!</span>
            <div>
                <p class="font-semibold">Perubahan belum dapat disimpan.</p>
                <p class="mt-0.5">{{ $errors->count() }} isian perlu diperbaiki. Periksa field yang ditandai di bawah ini.</p>
            </div>
        </div>
    @endif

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