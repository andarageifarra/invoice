@extends('layouts.app')

@section('title', 'Import Data User')

@section('content')
    {{-- Header halaman (sama polanya dengan Master Pelanggan) --}}
    <header class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Import Data User</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Unggah file Excel dengan format yang sama seperti hasil export.
            </p>
        </div>

        <a href="{{ route('data-user.index') }}"
           class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
    </header>

    {{-- Peringatan: baris tidak diproses --}}
    @if (session('import_errors'))
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-white">!</span>
            <div>
                <p class="font-semibold">Beberapa baris tidak diproses:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach (session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Error validasi --}}
    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">!</span>
            <div>
                <p class="font-semibold">File belum bisa diproses:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- ================= UNGGAH FILE ================= --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white lg:col-span-2">
            <div class="flex items-center gap-3 border-b border-slate-200 px-5 py-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                    </svg>
                </span>
                <h2 class="text-base font-semibold text-slate-900">Unggah File Excel</h2>
            </div>

            <div class="p-5 sm:p-6">
                <p class="text-sm text-slate-500">Format yang didukung: XLSX, XLS, atau CSV. Ukuran maksimal 10 MB.</p>
                <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                    Invoice dengan periode sebelum bulan tanggal aplikasi akan otomatis ditandai lunas. Tanggal pembayaran mengikuti tanggal aplikasi saat import.
                </p>

                <form method="POST" action="{{ route('data-user.import.store') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <label for="file" class="mb-1.5 block text-sm font-medium text-slate-700">
                            File Excel <span class="text-rose-600">*</span>
                        </label>
                        <div class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-4 transition hover:border-blue-600">
                            <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                                   class="block w-full cursor-pointer text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-700">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                            </svg>
                            Proses Import
                        </button>

                        <a href="{{ route('data-user.export') }}"
                           class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Download Data / Template
                        </a>
                    </div>
                </form>

                {{-- Cara import --}}
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-900">Cara import</p>
                    <ol class="mt-3 space-y-2.5 text-sm text-slate-600">
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">1</span>
                            <span>Klik <span class="font-semibold text-slate-800">Download Data / Template</span> untuk mendapatkan file Excel berisi data saat ini.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">2</span>
                            <span>Isi atau ubah data tanpa mengganti nama kolom.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">3</span>
                            <span>Baris dengan <span class="font-semibold text-slate-800">ID User</span> yang sudah ada akan diperbarui; ID User baru akan ditambahkan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">4</span>
                            <span>No Tagihan harus unik dan tidak boleh dipakai pelanggan lain.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        {{-- ================= DAFTAR KOLOM ================= --}}
        <aside class="self-start overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Daftar Kolom</h2>
            </div>

            <div class="p-5">
                <p class="text-sm text-slate-500">Nama kolom pada baris pertama harus sama dengan format export.</p>

                <ul class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 text-sm text-slate-700">
                    @foreach ($columns as $label)
                        <li class="flex items-start gap-2.5 px-3 py-2 odd:bg-white even:bg-slate-50">
                            <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-blue-600 text-[10px] font-bold text-white">&#10003;</span>
                            {{ $label }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
@endsection