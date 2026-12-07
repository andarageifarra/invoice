@extends('layouts.app')

@section('title', 'Semua Invoice')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $activeArea = in_array($area, ['Cijambe', 'Retail', 'Celeste'], true) ? $area : '';
        $isFiltered = $q !== '' || $activeArea !== '' || $periode !== '' || $status !== '';

        $areaTabs = [
            ''        => 'Semua Area',
            'Cijambe' => 'Cijambe',
            'Retail'  => 'Retail',
            'Celeste' => 'Celeste',
        ];
    @endphp

    {{-- Header & pencarian berdasarkan No Invoice --}}
    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Semua Riwayat Invoice</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Menampilkan {{ $invoices->firstItem() ?? 0 }}&ndash;{{ $invoices->lastItem() ?? 0 }} dari {{ $invoices->total() }} invoice berurutan berdasarkan nomor tagihan.
            </p>
        </div>

        <form method="GET" action="{{ route('invoices.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($activeArea !== '')
                <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
            @endif

            <div class="relative">
                <label for="q" class="sr-only">Cari nomor invoice</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                    </svg>
                </span>
                <input id="q" type="search" name="q" value="{{ $q }}"
                       placeholder="Cari No Invoice, nama, ID..."
                       class="w-56 rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <select name="periode" aria-label="Filter periode"
                    class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                <option value="">Semua Periode</option>
                @foreach ($availablePeriods as $periodOption)
                    <option value="{{ $periodOption }}" @selected($periode === $periodOption)>{{ \App\Models\DataInvoice::periodeLabel($periodOption) }}</option>
                @endforeach
            </select>

            <select name="status_pembayaran" aria-label="Filter status pembayaran"
                    class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                <option value="belum_lunas" @selected($status === 'belum_lunas')>Belum Lunas</option>
            </select>

            <select name="sort" aria-label="Urutan nomor invoice"
                    class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                <option value="asc" @selected($sort === 'asc')>Urut: Terkecil &rarr; Terbesar</option>
                <option value="desc" @selected($sort === 'desc')>Urut: Terbesar &rarr; Terkecil</option>
            </select>

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                Cari
            </button>

            @if ($isFiltered)
                <a href="{{ route('invoices.index') }}"
                   class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Strip ringkasan --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-[#F9FAFB] px-5 py-3.5">
        <div class="flex flex-wrap items-center gap-6 text-xs">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <span class="text-slate-500">Total:</span>
                <strong class="text-slate-900">{{ number_format($totalInvoices) }}</strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span class="text-slate-500">Lunas:</span>
                <strong class="text-emerald-700">{{ number_format($totalLunas) }}</strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                <span class="text-slate-500">Belum Lunas:</span>
                <strong class="text-rose-600">{{ number_format($totalBelumLunas) }}</strong>
            </div>
        </div>

        <a href="{{ route('data-user.export', array_filter(['proyeksi_area' => $activeArea ?: null, 'periode' => $periode ?: null])) }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
            Export Excel
        </a>
    </div>

    {{-- Tabel semua invoice --}}
    <section class="rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 pt-4">
            <nav aria-label="Filter area invoice" class="-mb-px flex items-center gap-6 overflow-x-auto">
                @foreach ($areaTabs as $tabKey => $tabLabel)
                    @php
                        $isActiveTab = $activeArea === $tabKey;
                        $tabParams = array_filter([
                            'proyeksi_area' => $tabKey !== '' ? $tabKey : null,
                            'q' => $q !== '' ? $q : null,
                            'periode' => $periode !== '' ? $periode : null,
                            'status_pembayaran' => $status !== '' ? $status : null,
                            'sort' => $sort !== 'asc' ? $sort : null,
                        ], fn ($value) => $value !== null);
                    @endphp
                    <a href="{{ route('invoices.index', $tabParams) }}"
                       @if ($isActiveTab) aria-current="page" @endif
                       class="inline-flex shrink-0 items-center border-b-2 pb-3 text-xs font-semibold transition {{ $isActiveTab ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[920px] w-full border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium text-slate-400">
                        <th scope="col" class="px-5 py-3.5 font-medium">No Invoice</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Pemilik Invoice</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Periode</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Layanan</th>
                        <th scope="col" class="px-4 py-3.5 text-right font-medium">Total</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($invoices as $invoice)
                        @php
                            $owner = $invoice->user;
                            $ownerName = $owner?->nama_pelanggan ?? 'Pelanggan Dihapus';
                            $initials = strtoupper(substr($ownerName, 0, 2));
                            $avatarTint = $loop->even
                                ? 'bg-amber-50 text-amber-700 ring-amber-200'
                                : 'bg-blue-50 text-blue-700 ring-blue-200';
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-slate-900">
                                {{ $invoice->no_tagihan }}
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold ring-1 ring-inset {{ $avatarTint }}">
                                        {{ $initials }}
                                    </span>
                                    <div>
                                        @if ($owner)
                                            <a href="{{ route('data-user.show', $owner->id_user) }}" class="font-medium text-slate-900 hover:text-blue-600">
                                                {{ $ownerName }}
                                            </a>
                                            <p class="text-[11px] text-slate-400">
                                                {{ $owner->proyeksi_area }}{{ $owner->blok ? " &middot; Blok {$owner->blok}" : '' }} &middot; <span class="font-mono">{{ $owner->id_user }}</span>
                                            </p>
                                        @else
                                            <p class="font-medium text-slate-500">{{ $ownerName }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5">
                                <p class="text-slate-800">{{ $invoice->periode_label }}</p>
                                <p class="text-[11px] text-slate-400">JT: {{ $invoice->tgl_jatuh_tempo_formatted ?? '-' }}</p>
                            </td>

                            <td class="max-w-xs px-4 py-3.5 text-slate-600">
                                {{ $invoice->deskripsi_layanan }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold text-slate-900">
                                {{ $rupiah($invoice->nilai) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-xs font-medium">
                                @if ($invoice->is_lunas)
                                    <span class="text-emerald-600">Lunas</span>
                                @else
                                    <span class="text-rose-600">Belum Lunas</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                @if ($owner)
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('data-user.invoices.preview', [$owner->id_user, $invoice->periode]) }}"
                                           target="_blank" rel="noopener"
                                           class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                            Preview
                                        </a>
                                        <a href="{{ route('data-user.invoices.download', [$owner->id_user, $invoice->periode]) }}"
                                           class="rounded-lg border border-blue-200 bg-white px-2.5 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-50">
                                            PDF
                                        </a>
                                        <a href="{{ route('data-user.invoices', $owner->id_user) }}"
                                           class="rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700">
                                            Detail
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $isFiltered ? 'Invoice tidak ditemukan' : 'Belum ada riwayat invoice' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $isFiltered ? 'Coba ubah nomor invoice atau filter yang dipilih.' : 'Generate invoice dari halaman Master Pelanggan untuk mulai mencatat tagihan.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invoices->hasPages())
            <div class="border-t border-slate-200 bg-white px-5 py-3.5">
                {{ $invoices->links() }}
            </div>
        @endif
    </section>
@endsection
