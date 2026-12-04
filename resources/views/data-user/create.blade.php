@extends('layouts.app')

@section('title', 'Tambah User Baru')

@section('content')
    {{-- Tombol kembali --}}
    <a href="{{ route('data-user.index') }}"
       class="mb-4 inline-flex w-fit items-center gap-2 rounded-md bg-white px-3.5 py-2 text-sm font-semibold text-[#082567] ring-1 ring-inset ring-slate-300 transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Master Pelanggan
    </a>

    {{-- Header halaman --}}
    <section class="mb-6 rounded-lg bg-[#082567] px-5 py-6 text-white sm:px-8">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#F8E6A0] text-[#082567]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Data User</p>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Tambah User Baru</h1>
                <p class="mt-0.5 text-sm text-[#D3DEEE]">Lengkapi data pelanggan, alamat, dan rincian tagihan layanan.</p>
            </div>
        </div>
    </section>

    {{-- Pesan error --}}
    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">!</span>
            <div>
                <p class="font-semibold">Data belum dapat disimpan.</p>
                <p class="mt-0.5">{{ $errors->count() }} isian perlu diperbaiki. Periksa field yang ditandai di bawah ini.</p>
            </div>
        </div>
    @endif

    @include('data-user._form', [
        'user' => null,
        'formAction' => route('data-user.store'),
        'formMethod' => 'POST',
        'submitLabel' => 'Simpan Data User',
        'cancelRoute' => route('data-user.index'),
        'layanan' => $layanan,
        'serviceOptions' => $serviceOptions,
        'suggestedId' => $suggestedId,
        'suggestedNoTagihan' => $suggestedNoTagihan,
        'defaultTglTagihan' => $defaultTglTagihan,
        'defaultJatuhTempo' => $defaultJatuhTempo,
    ])
@endsection