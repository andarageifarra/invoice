@extends('layouts.app')

@section('title', 'Riwayat Pengajuan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
    @endphp

    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Riwayat Pengajuan</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Pilih folder bulan untuk melihat semua dokumen pengajuan pada periode tersebut.
            </p>
        </div>

        <a href="{{ route('pengajuan.index') }}"
           class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
            Kembali ke Pengajuan
        </a>
    </div>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-[#F9FAFB] px-5 py-3.5 text-xs">
        <div>
            <span class="text-slate-500">Periode tersimpan:</span>
            <strong class="ml-1 text-slate-900">{{ number_format($periods->total()) }}</strong>
        </div>
        <div>
            <span class="text-slate-500">Total nominal:</span>
            <strong class="ml-1 text-blue-600">{{ $rupiah($totalNominal) }}</strong>
        </div>
    </div>

    <div class="grid gap-x-4 gap-y-7 md:grid-cols-2 xl:grid-cols-4">
        @forelse ($periods as $period)
            @php
                $periodLabel = \App\Models\DataInvoice::periodeLabel($period->periode);
            @endphp
            <a href="{{ route('pengajuan.index', ['periode' => $period->periode, 'riwayat' => 1]) }}"
                    aria-label="Buka daftar pengajuan {{ $periodLabel }}"
                    class="group relative mt-3 block min-h-[190px] w-full rounded-[20px] text-left transition-transform hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-700 focus-visible:ring-offset-4">
                <span aria-hidden="true"
                      class="absolute left-0 top-0 h-10 w-24 rounded-t-[20px] bg-sky-400"></span>
                <span aria-hidden="true"
                      class="absolute inset-x-0 bottom-0 top-5 rounded-[20px] bg-sky-400 shadow-[0_6px_14px_rgba(14,116,144,0.14)]"></span>
                <span aria-hidden="true"
                      class="absolute inset-x-3 bottom-3 top-8 rounded-t-[16px] bg-white"></span>
                <span aria-hidden="true"
                      class="absolute inset-x-0 bottom-0 top-[54px] rounded-[20px] bg-sky-400 shadow-[inset_0_1px_0_rgba(255,255,255,0.35)]"></span>

                <span class="relative z-10 flex min-h-[190px] flex-col justify-end px-4 pb-4 pt-[66px]">
                    <span class="flex items-start justify-between gap-4">
                        <span>
                            <span class="block text-sm font-semibold tracking-tight text-sky-950">{{ $periodLabel }}</span>
                            <span class="mt-1 block text-[11px] text-sky-950">Dokumen pengajuan</span>
                        </span>
                        <span class="shrink-0 rounded-full bg-white px-2 py-1 text-[10px] font-semibold text-sky-800">
                            {{ number_format($period->total_documents) }} pengajuan
                        </span>
                    </span>

                    <span class="mt-4 flex items-end justify-between border-t border-sky-500/30 pt-2.5">
                        <span class="text-[11px] text-sky-950">Total pengajuan</span>
                        <strong class="text-xs font-semibold text-sky-950">{{ $rupiah($period->total_nominal) }}</strong>
                    </span>
                </span>
            </a>
        @empty
            <div class="col-span-full rounded-xl border border-slate-200 bg-white px-6 py-14 text-center">
                <p class="text-sm font-semibold text-slate-800">Belum ada pengajuan</p>
                <p class="mt-1 text-xs text-slate-500">Periode akan tampil di riwayat setelah pengajuan digenerate.</p>
            </div>
        @endforelse
    </div>

    @if ($periods->hasPages())
        <div class="mt-5">
            {{ $periods->links() }}
        </div>
    @endif
@endsection
