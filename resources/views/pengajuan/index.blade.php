@extends('layouts.app')

@section('title', 'Pengajuan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
    @endphp

    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Pengajuan Operasional</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                {{ $periodeLabel }} · {{ number_format($documents->count()) }} dokumen · Total {{ $rupiah($totalNominal) }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('pengajuan.index') }}" class="inline-flex items-center gap-2">
                <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()"
                       aria-label="Periode pengajuan"
                       class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
            </form>

            <form method="POST" action="{{ route('pengajuan.documents.store') }}">
                @csrf
                <input type="hidden" name="periode" value="{{ $periode }}">
                <button type="submit"
                        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    + Buat Pengajuan Baru
                </button>
            </form>
        </div>
    </div>

    <section aria-label="Dokumen pengajuan">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-slate-900">Dokumen bulan {{ $periodeLabel }}</h2>
            <a href="{{ route('pengajuan.history') }}"
               class="text-xs font-medium text-blue-600 transition hover:text-blue-700">
                Riwayat per bulan
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($documents as $document)
                <a href="{{ route('pengajuan.documents.show', $document) }}"
                   class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white px-4 py-4 transition hover:border-blue-300 hover:bg-blue-50/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sm font-bold text-sky-800">
                            {{ str_pad((string) $document->nomor, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Pengajuan #{{ $document->nomor }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                @if ($document->generated_at)
                                    Digenerate {{ $document->generated_at->format('d/m/Y H:i') }} · Terkunci
                                @else
                                    Draft · Masih dapat diubah
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-6 pl-14 text-xs sm:justify-end sm:pl-0">
                        <span class="text-slate-500">{{ number_format($document->items_count) }} item</span>
                        <strong class="font-semibold text-slate-900">{{ $rupiah($document->items_sum_nominal) }}</strong>
                        <span aria-hidden="true" class="text-lg text-slate-400">›</span>
                    </div>
                </a>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada dokumen pengajuan untuk {{ $periodeLabel }}</p>
                    <p class="mt-1 text-xs text-slate-500">Buat pengajuan baru, lalu tambahkan item yang ingin diajukan.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
