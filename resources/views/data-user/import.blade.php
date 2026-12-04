@extends('layouts.app')

@section('title', 'Import Data User')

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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Data User</p>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Import Data User</h1>
                <p class="mt-0.5 text-sm text-[#D3DEEE]">Unggah file Excel dengan format yang sama seperti hasil export.</p>
            </div>
        </div>
    </section>

    {{-- Peringatan: baris tidak diproses --}}
    @if (session('import_errors'))
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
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
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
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
        <section class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center gap-3 border-b border-slate-300 bg-[#EDF2F9] px-5 py-3.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#082567] text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                    </svg>
                </span>
                <h2 class="text-base font-bold text-[#082567]">Unggah File Excel</h2>
            </div>

            <div class="p-5 sm:p-6">
                <p class="text-sm text-slate-700">Format yang didukung: XLSX, XLS, atau CSV. Ukuran maksimal 10 MB.</p>

                <form method="POST" action="{{ route('data-user.import.store') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <label for="file" class="mb-1.5 block text-sm font-semibold text-slate-800">
                            File Excel <span class="text-rose-600">*</span>
                        </label>
                        <div class="rounded-md border-2 border-dashed border-[#6082B6] bg-[#F8F9FA] p-4">
                            <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                                   class="block w-full cursor-pointer text-sm text-slate-700 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#082567] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-[#061C4D]">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-md bg-[#082567] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                            </svg>
                            Proses Import
                        </button>

                        <a href="{{ route('data-user.export') }}"
                           class="inline-flex items-center gap-2 rounded-md border border-[#082567] bg-white px-4 py-2.5 text-sm font-bold text-[#082567] transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Download Data / Template
                        </a>
                    </div>
                </form>

                {{-- Cara import --}}
                <div class="mt-6 rounded-md border border-slate-300 bg-[#F8F9FA] p-4">
                    <p class="text-sm font-bold text-[#082567]">Cara import</p>
                    <ol class="mt-3 space-y-2.5 text-sm text-slate-800">
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#082567] text-xs font-bold text-white">1</span>
                            <span>Klik <span class="font-semibold">Download Data / Template</span> untuk mendapatkan file Excel berisi data saat ini.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#082567] text-xs font-bold text-white">2</span>
                            <span>Isi atau ubah data tanpa mengganti nama kolom.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#082567] text-xs font-bold text-white">3</span>
                            <span>Baris dengan <span class="font-semibold">ID User</span> yang sudah ada akan diperbarui; ID User baru akan ditambahkan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#082567] text-xs font-bold text-white">4</span>
                            <span>No Tagihan harus unik dan tidak boleh dipakai pelanggan lain.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        {{-- ================= DAFTAR KOLOM ================= --}}
        <aside class="self-start overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
            <div class="border-b border-slate-300 bg-[#EDF2F9] px-5 py-3.5">
                <h2 class="text-base font-bold text-[#082567]">Daftar Kolom</h2>
            </div>

            <div class="p-5">
                <p class="text-sm text-slate-700">Nama kolom pada baris pertama harus sama dengan format export.</p>

                <ul class="mt-4 divide-y divide-slate-200 rounded-md border border-slate-300 text-sm text-slate-800">
                    @foreach ($columns as $label)
                        <li class="flex items-start gap-2.5 px-3 py-2 odd:bg-white even:bg-[#EDF2F9]">
                            <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#082567] text-[10px] font-bold text-white">&#10003;</span>
                            {{ $label }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
@endsection