@extends('layouts.app')

@section('title', 'Import Data User')

@section('content')
    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
    </div>

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Import Data User</h1>
        <p class="mt-1 text-sm text-slate-500">Unggah file Excel dengan format yang sama seperti hasil export.</p>
    </div>

    @if (session('import_errors'))
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-semibold">Beberapa baris tidak diproses:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach (session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <p class="font-semibold">File belum bisa diproses:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
            <h2 class="text-base font-semibold text-slate-900">Unggah File Excel</h2>
            <p class="mt-1 text-sm text-slate-500">Format yang didukung: XLSX, XLS, atau CSV. Ukuran maksimal 10 MB.</p>

            <form method="POST" action="{{ route('data-user.import.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="file" class="block text-sm font-medium text-slate-700">File Excel</label>
                    <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                           class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                        </svg>
                        Proses Import
                    </button>

                    <a href="{{ route('data-user.export') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Download Data / Template
                    </a>
                </div>
            </form>

            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-800">Cara import:</p>
                <ol class="mt-2 list-decimal space-y-1 pl-5">
                    <li>Klik <span class="font-semibold">Download Data / Template</span> untuk mendapatkan file Excel berisi data saat ini.</li>
                    <li>Isi atau ubah data tanpa mengganti nama kolom.</li>
                    <li>Baris dengan <span class="font-semibold">ID User</span> yang sudah ada akan diperbarui; ID User baru akan ditambahkan.</li>
                    <li>No Tagihan harus unik dan tidak boleh dipakai pelanggan lain.</li>
                </ol>
            </div>
        </section>

        <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-semibold text-slate-900">Daftar Kolom</h2>
            <p class="mt-1 text-sm text-slate-500">Nama kolom pada baris pertama harus sama dengan format export.</p>

            <ul class="mt-4 space-y-1.5 text-sm text-slate-700">
                @foreach ($columns as $label)
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[10px] font-bold text-indigo-600">&#10003;</span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
@endsection
