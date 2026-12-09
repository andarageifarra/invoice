@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $activeArea = $area;
        $areaTabs = [
            '' => 'Semua Area',
            'Cijambe' => 'Cijambe',
            'Retail' => 'Retail',
            'Celeste' => 'Celeste',
        ];
        $nextSchedule = $schedules->sortBy('date')->first();
        $weeklyTotal = (int) $weeklySummary->total;
        $weeklyPaid = (int) $weeklySummary->dibayar;
        $weeklyGenerated = (int) $weeklySummary->digenerate;
        $weeklyDraft = $weeklyTotal - $weeklyPaid - $weeklyGenerated;
    @endphp

    <div class="mb-5 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-xs text-slate-500">
                Tanggal aplikasi:
                <time datetime="{{ $applicationDate->toDateString() }}">{{ $applicationDate->format('d/m/Y') }}</time>
                <span class="mx-1.5 text-slate-300">&middot;</span>
                Ringkasan operasional pelanggan dan tagihan.
            </p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
            @if ($activeArea !== '')
                <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
            @endif
            <label for="periode" class="sr-only">Pilih periode tagihan</label>
            <select id="periode" name="periode" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @foreach ($availablePeriods as $periodOption)
                    <option value="{{ $periodOption }}" @selected($periode === $periodOption)>
                        {{ \App\Models\DataInvoice::periodeLabel($periodOption) }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="mb-5 flex flex-col gap-3 border-b border-slate-200 sm:flex-row sm:items-center sm:justify-between">
        <nav aria-label="Filter area dashboard" class="-mb-px flex items-center gap-6 overflow-x-auto">
            @foreach ($areaTabs as $tabKey => $tabLabel)
                @php
                    $isActiveTab = $activeArea === $tabKey;
                    $tabParams = array_filter([
                        'proyeksi_area' => $tabKey !== '' ? $tabKey : null,
                        'periode' => $periode,
                    ], fn ($value) => $value !== null);
                @endphp
                <a href="{{ route('dashboard', $tabParams) }}"
                   @if ($isActiveTab) aria-current="page" @endif
                   class="inline-flex shrink-0 items-center border-b-2 pb-3 text-xs font-semibold transition {{ $isActiveTab ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </nav>
        <p class="pb-3 text-xs text-slate-500">
            Periode <span class="font-semibold text-slate-700">{{ \App\Models\DataInvoice::periodeLabel($periode) }}</span>
        </p>
    </div>

    <section aria-label="Ringkasan utama" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Pelanggan Aktif</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($activeCustomers) }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-3 text-[11px]">
                @foreach ($areaTabs as $tabKey => $tabLabel)
                    @if ($tabKey !== '')
                        <div>
                            <p class="text-slate-400">{{ $tabLabel }}</p>
                            <p class="mt-0.5 font-semibold text-slate-700">{{ number_format((int) ($customersByArea[$tabKey] ?? 0)) }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Tagihan Periode Ini</p>
                    <p class="mt-2 text-xl font-semibold tracking-tight text-slate-900">{{ $rupiah($invoiceTotals->total_nilai) }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M3.75 5.25h16.5a1.5 1.5 0 0 1 1.5 1.5v10.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6.75a1.5 1.5 0 0 1 1.5-1.5Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-[11px]">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">DPP</span>
                    <span class="font-medium text-slate-700">{{ $rupiah($invoiceTotals->total_dpp) }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">PPN (11%)</span>
                    <span class="font-medium text-slate-700">{{ $rupiah($invoiceTotals->total_ppn) }}</span>
                </div>
            </div>
        </article>

        <article class="rounded-xl border border-amber-200 bg-white p-4 shadow-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Status Pembayaran</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format((int) $invoiceTotals->total) }}</p>
                    <p class="text-[11px] text-slate-400">invoice pada periode ini</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m6.23 2.19A9.75 9.75 0 1 1 11.1 2.32a9.75 9.75 0 0 1 10.13 9.62Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-[11px]">
                <div class="flex justify-between gap-2">
                    <span class="text-emerald-700">Lunas</span>
                    <span class="font-semibold text-emerald-700">{{ number_format($paidInvoices) }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-amber-700">Belum bayar</span>
                    <span class="font-semibold text-amber-700">{{ number_format($unpaidInvoices) }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-amber-700">Jatuh tempo</span>
                    <span class="font-semibold text-amber-700">{{ number_format($overdueInvoices) }}</span>
                </div>
            </div>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Jadwal Penagihan &amp; Reminder</p>
                    @if ($nextSchedule)
                        <p class="mt-2 text-lg font-semibold tracking-tight text-slate-900">{{ $nextSchedule['area'] }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $nextSchedule['date']->format('d/m/Y') }} ·
                            {{ $nextSchedule['area'] === 'Cijambe' ? 'Tagihan akhir bulan, kirim tgl 1' : 'Kirim invoice tgl '.$nextSchedule['date']->day }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-slate-500">Belum ada jadwal tersedia</p>
                    @endif
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5M6 3.75h12A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 border-t border-slate-100 pt-3">
                <p class="text-[11px] font-medium text-slate-600">Pengingat WhatsApp</p>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (['H-3', 'H-2', 'H-1'] as $reminder)
                        <span class="rounded-md border border-amber-200 bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-800">{{ $reminder }}</span>
                    @endforeach
                </div>
            </div>
        </article>
    </section>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-[minmax(0,1.8fr)_minmax(18rem,0.85fr)]">
        <div class="min-w-0 space-y-5">
        <section aria-labelledby="invoice-heading" class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="invoice-heading" class="text-sm font-semibold text-slate-900">Invoice Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ number_format((int) $invoiceTotals->total) }} tagihan · {{ \App\Models\DataInvoice::periodeLabel($periode) }}</p>
                </div>
                <a href="{{ route('invoices.index', array_filter(['proyeksi_area' => $area ?: null, 'periode' => $periode])) }}"
                   class="text-xs font-semibold text-blue-600 transition hover:text-blue-700">
                    Lihat semua invoice <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="hidden md:block">
                <table class="w-full table-fixed border-collapse text-sm">
                    <colgroup>
                        <col class="w-[24%]">
                        <col class="w-[17%]">
                        <col class="w-[12%]">
                        <col class="w-[15%]">
                        <col class="w-[14%]">
                        <col class="w-[18%]">
                    </colgroup>
                    <thead>
                        <tr class="divide-x divide-slate-100 border-b border-slate-200 text-left text-[11px] font-medium text-slate-400">
                            <th scope="col" class="px-3 py-3 font-medium">Pelanggan</th>
                            <th scope="col" class="px-2 py-3 font-medium">Paket Layanan</th>
                            <th scope="col" class="px-2 py-3 font-medium">Periode</th>
                            <th scope="col" class="px-2 py-3 text-right font-medium">Nominal</th>
                            <th scope="col" class="px-2 py-3 font-medium">Status</th>
                            <th scope="col" class="px-2 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($invoices as $invoice)
                            @php
                                $owner = $invoice->user;
                                $ownerName = $owner?->nama_pelanggan ?? 'Pelanggan tidak tersedia';
                                $isOverdue = ! $invoice->is_lunas && $invoice->tgl_jatuh_tempo?->lt($applicationDate);
                                $serviceName = $owner?->layanan?->nama_layanan ?? $invoice->deskripsi_layanan;
                            @endphp
                            <tr class="divide-x divide-slate-100 transition hover:bg-slate-50/70">
                                <td class="px-3 py-3.5">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[10px] font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                                            {{ strtoupper(substr($ownerName, 0, 2)) }}
                                        </span>
                                        <div class="min-w-0">
                                            @if ($owner)
                                                <a href="{{ route($owner->trashed() ? 'data-user.invoices' : 'data-user.show', $owner->id_user) }}"
                                                   class="block truncate text-xs font-semibold text-slate-900 hover:text-blue-600">{{ $ownerName }}</a>
                                                <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $owner->proyeksi_area }}{{ $owner->blok ? ' · Blok '.$owner->blok : '' }}</p>
                                            @else
                                                <p class="text-xs font-semibold text-slate-700">{{ $ownerName }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="truncate px-2 py-3.5 text-xs text-slate-600" title="{{ $serviceName }}">{{ $serviceName }}</td>
                                <td class="px-2 py-3.5 text-[10px] leading-tight text-slate-700">{{ $invoice->periode_label }}</td>
                                <td class="whitespace-nowrap px-2 py-3.5 text-right text-[10px] font-semibold text-slate-900">{{ $rupiah($invoice->nilai) }}</td>
                                <td class="px-2 py-3.5">
                                    @if ($invoice->is_lunas)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-1.5 py-1 text-[9px] font-semibold text-emerald-700">Lunas</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-50 px-1.5 py-1 text-[9px] font-semibold text-amber-800">Belum Bayar</span>
                                        @if ($isOverdue)
                                            <span class="mt-1 block text-[9px] text-amber-700">Jatuh tempo</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-2 py-3.5 text-right">
                                    @if ($owner)
                                        <div class="inline-flex items-center gap-0.5">
                                            <a href="{{ route('data-user.invoices.preview', [$owner->id_user, $invoice->periode]) }}"
                                               target="_blank" rel="noopener"
                                               class="rounded-md border border-slate-200 bg-white px-1.5 py-1 text-[9px] font-medium text-slate-700 transition hover:bg-slate-50">
                                                Preview
                                            </a>
                                            <a href="{{ route('data-user.invoices', $owner->id_user) }}"
                                               class="rounded-md px-1 py-1 text-[9px] font-medium text-blue-600 transition hover:bg-blue-50">
                                                Riwayat
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-800">Belum ada invoice pada periode ini</p>
                                    <p class="mt-1 text-xs text-slate-500">Pilih periode lain atau generate invoice dari Master Pelanggan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @forelse ($invoices as $invoice)
                    @php
                        $owner = $invoice->user;
                        $ownerName = $owner?->nama_pelanggan ?? 'Pelanggan tidak tersedia';
                        $isOverdue = ! $invoice->is_lunas && $invoice->tgl_jatuh_tempo?->lt($applicationDate);
                        $serviceName = $owner?->layanan?->nama_layanan ?? $invoice->deskripsi_layanan;
                    @endphp
                    <article class="space-y-3 px-4 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                @if ($owner)
                                    <a href="{{ route($owner->trashed() ? 'data-user.invoices' : 'data-user.show', $owner->id_user) }}"
                                       class="block truncate text-xs font-semibold text-slate-900 hover:text-blue-600">{{ $ownerName }}</a>
                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $owner->proyeksi_area }}{{ $owner->blok ? ' · Blok '.$owner->blok : '' }}</p>
                                @else
                                    <p class="text-xs font-semibold text-slate-700">{{ $ownerName }}</p>
                                @endif
                            </div>
                            @if ($invoice->is_lunas)
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700">Lunas</span>
                            @else
                                <span class="shrink-0 rounded-full bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-800">{{ $isOverdue ? 'Jatuh tempo' : 'Belum Bayar' }}</span>
                            @endif
                        </div>
                        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 text-[11px]">
                            <div class="min-w-0">
                                <dt class="text-slate-400">Paket Layanan</dt>
                                <dd class="truncate font-medium text-slate-700" title="{{ $serviceName }}">{{ $serviceName }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400">Periode</dt>
                                <dd class="font-medium text-slate-700">{{ $invoice->periode_label }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400">Nominal</dt>
                                <dd class="font-semibold text-slate-900">{{ $rupiah($invoice->nilai) }}</dd>
                            </div>
                            @if ($invoice->tgl_jatuh_tempo)
                                <div>
                                    <dt class="text-slate-400">Jatuh tempo</dt>
                                    <dd class="font-medium text-slate-700">{{ $invoice->tgl_jatuh_tempo_formatted }}</dd>
                                </div>
                            @endif
                        </dl>
                        @if ($owner)
                            <div class="flex items-center gap-3 border-t border-slate-100 pt-2">
                                <a href="{{ route('data-user.invoices.preview', [$owner->id_user, $invoice->periode]) }}"
                                   target="_blank" rel="noopener"
                                   class="text-[11px] font-semibold text-slate-700 hover:text-blue-600">Preview invoice</a>
                                <a href="{{ route('data-user.invoices', $owner->id_user) }}"
                                   class="text-[11px] font-semibold text-blue-600 hover:text-blue-700">Riwayat pelanggan</a>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-slate-500">Belum ada invoice pada periode ini.</p>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="reminder-heading" class="rounded-xl border border-amber-200 bg-white p-4 shadow-xs">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="reminder-heading" class="text-sm font-semibold text-slate-900">Pengingat Jatuh Tempo</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pengingat dijadwalkan sebelum tanggal jatuh tempo sesuai aturan area.</p>
                </div>
                <span class="text-[10px] font-medium text-amber-800">Kanal sesuai area</span>
            </div>
            <div class="mt-3 grid grid-cols-3 gap-2">
                @foreach ([['H-3', '3 hari sebelumnya'], ['H-2', '2 hari sebelumnya'], ['H-1', '1 hari sebelumnya']] as [$reminder, $description])
                    <div class="rounded-lg border border-amber-100 bg-amber-50/70 px-2 py-2 text-center">
                        <p class="text-xs font-semibold text-amber-800">{{ $reminder }}</p>
                        <p class="mt-0.5 text-[10px] leading-tight text-slate-600">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        </div>

        <aside class="space-y-5">
            <section aria-labelledby="schedule-heading" class="rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-200 px-4 py-4">
                    <h2 id="schedule-heading" class="text-sm font-semibold text-slate-900">Jadwal Penagihan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Jadwal rutin per area dan operasional mingguan.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($schedules as $schedule)
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <p class="text-xs font-semibold text-slate-800">{{ $schedule['area'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $schedule['area'] === 'Cijambe' ? 'Akhir bulan · kirim tgl 1' : 'Kirim invoice tgl '.$schedule['date']->day }} · {{ $schedule['channel'] }}</p>
                            </div>
                            <time datetime="{{ $schedule['date']->toDateString() }}" class="max-w-[7rem] shrink-0 rounded-md bg-slate-50 px-2 py-1 text-right text-[10px] font-medium text-slate-600">
                                {{ \App\Models\DataInvoice::formatTanggal($schedule['date']) }}
                            </time>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-slate-200 bg-[#F9FAFB] px-4 py-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-semibold text-slate-800">Checklist Pengajuan Mingguan</h3>
                            <p class="mt-0.5 text-[11px] text-slate-500">Minggu ke-{{ $weekOfMonth }} · {{ \App\Models\DataInvoice::periodeLabel($periode) }}</p>
                        </div>
                        <a href="{{ route('pengajuan.index', ['periode' => $periode]) }}" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700">Buka</a>
                    </div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        @foreach (['draft' => ['Draft', $weeklyDraft], 'digenerate' => ['Digenerate', $weeklyGenerated], 'dibayar' => ['Dibayar', $weeklyPaid]] as [$statusLabel, $statusCount])
                            <div class="rounded-lg border border-slate-200 bg-white px-2 py-2">
                                <p class="text-sm font-semibold text-slate-800">{{ number_format($statusCount) }}</p>
                                <p class="mt-0.5 text-[10px] text-slate-500">{{ $statusLabel }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-[10px] text-slate-500">
                        {{ $weeklyTotal > 0 ? number_format($weeklyTotal).' item pengajuan tercatat.' : 'Belum ada pengajuan untuk minggu ini.' }}
                    </p>
                </div>
            </section>

            <section aria-labelledby="shortcut-heading" class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                <h2 id="shortcut-heading" class="text-sm font-semibold text-slate-900">Akses Cepat</h2>
                <div class="mt-3 grid gap-2">
                    <a href="{{ route('data-user.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700">
                        <span aria-hidden="true" class="text-base leading-none">+</span>
                        Tambah User
                    </a>
                    <a href="{{ route('data-user.index', array_filter(['proyeksi_area' => $area ?: null])) }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        Generate Invoice Massal
                    </a>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('data-user.import') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                            Import
                        </a>
                        <a href="{{ route('data-user.export', array_filter(['proyeksi_area' => $area ?: null, 'periode' => $periode])) }}"
                           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                            Export
                        </a>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection
