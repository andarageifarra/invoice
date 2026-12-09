@extends('layouts.app')

@section('title', 'Riwayat Invoice')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $billingRule = \App\Models\DataUser::billingRuleForArea($user->proyeksi_area);
        $waNumber = preg_replace('/\D+/', '', (string) $user->no_kontak);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
    @endphp

    {{-- ================= HEADER ================= --}}
    <header class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-medium text-blue-600">Riwayat Invoice</p>
            <h1 class="mt-0.5 text-xl font-semibold tracking-tight text-slate-900">{{ $user->nama_pelanggan }}</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                {{ $user->nama_layanan_tampil }}
                &middot; {{ $user->alamat_lengkap ?: '-' }}
                @if ($user->blok)
                    &middot; Blok {{ $user->blok }}
                @endif
            </p>
            <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $user->id_user }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('data-user.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Master Pelanggan
            </a>
            @unless ($user->trashed())
                <a href="{{ route('data-user.edit', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    Edit Data
                </a>
                <a href="{{ route('data-user.show', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    Info Akun
                </a>
            @endunless
        </div>
    </header>

    @if ($user->trashed())
        <div role="status" class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Akun pelanggan ini telah diarsipkan. Riwayat invoice tetap tersedia dan invoice baru tidak dapat dibuat.
        </div>
    @endif

    {{-- Ketentuan penagihan --}}
    @if ($billingRule)
        <section class="mb-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
            <div class="border-b border-slate-200 px-5 py-3">
                <h2 class="text-sm font-semibold text-slate-900">Ketentuan Penagihan Area {{ $user->proyeksi_area }}</h2>
            </div>
            <dl class="grid grid-cols-2 sm:grid-cols-4 sm:divide-x sm:divide-slate-200">
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Buat Invoice</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $billingRule['buat_invoice'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kirim Invoice</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $billingRule['kirim_invoice'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Reminder</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $billingRule['reminder'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kanal Kirim</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $billingRule['kanal'] }}</dd>
                </div>
            </dl>
        </section>
    @endif

    {{-- Pelanggan nonaktif --}}
    @if ($user->status_user !== 'aktif')
        <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            Pelanggan ini berstatus <span class="font-semibold">Nonaktif</span>. Pembuatan invoice periode baru dinonaktifkan, namun riwayat invoice sebelumnya tetap dapat diakses.
        </div>
    @endif

    <div class="mb-3 flex flex-col gap-1 px-1 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-500">Klik salah satu periode untuk melihat detail invoice, status pembayaran, dan aksi pengiriman.</p>
        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Periode aktif berada di paling bawah</p>
    </div>

    {{-- ================= DAFTAR INVOICE ================= --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

        {{-- Judul kolom --}}
        <div class="hidden grid-cols-12 gap-4 border-b border-l-4 border-b-slate-200 border-l-transparent px-5 py-3.5 text-xs font-medium text-slate-500 lg:grid">
            <div class="col-span-3">Periode</div>
            <div class="col-span-3">No Tagihan</div>
            <div class="col-span-2">Jatuh Tempo</div>
            <div class="col-span-2">Nilai</div>
            <div class="col-span-2">Status</div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($entries as $entry)
                @php
                    $invoice = $entry['invoice'];
                    $draft = $entry['draft'];
                    $isPast = $entry['is_past'];
                    $isActive = $entry['is_active'];
                    $isDraft = $entry['type'] === 'draft';
                    $isLunas = $invoice?->is_lunas ?? false;
                    $dueDateCarbon = $invoice?->tgl_jatuh_tempo ?? \Illuminate\Support\Carbon::parse($draft['tgl_jatuh_tempo']);
                    $daysUntilDue = (int) $applicationDate->diffInDays($dueDateCarbon->copy()->startOfDay(), false);
                    $reminderLabel = null;
                    if (! $isLunas && $daysUntilDue <= 3) {
                        $reminderLabel = $daysUntilDue > 0
                            ? "Reminder H-{$daysUntilDue}"
                            : ($daysUntilDue === 0 ? 'Jatuh Tempo Hari Ini' : 'Lewat Jatuh Tempo');
                    }

                    $noTagihan = $invoice?->no_tagihan ?? $draft['no_tagihan'];
                    $tglTagihan = $invoice?->tgl_tagihan_formatted ?? \App\Models\DataInvoice::formatTanggal($draft['tgl_tagihan']);
                    $tglJatuhTempo = $invoice?->tgl_jatuh_tempo_formatted ?? \App\Models\DataInvoice::formatTanggal($draft['tgl_jatuh_tempo']);
                    $nilai = $invoice?->nilai ?? $draft['nilai'];

                    $gmailSubject = rawurlencode('Invoice Urban Access '.$entry['label'].' - '.$user->nama_pelanggan);
                    $gmailBody = rawurlencode("Halo {$user->nama_pelanggan},\n\nBerikut invoice Urban Access periode {$entry['label']}.\n\nNo Tagihan: {$noTagihan}\nTotal: {$rupiah($nilai)}\n\nTerima kasih.");
                @endphp

                <details class="group border-l-4 bg-white {{ $isActive ? 'border-l-blue-600' : 'border-l-transparent' }}">
                    <summary class="grid cursor-pointer list-none grid-cols-1 gap-3 px-5 py-4 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-blue-600 lg:grid-cols-12 lg:items-center lg:gap-4 [&::-webkit-details-marker]:hidden">

                        {{-- Periode --}}
                        <div class="lg:col-span-3">
                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 lg:hidden">Periode</p>
                            <p class="font-semibold {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $entry['label'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Tgl Tagihan: {{ $tglTagihan ?? '-' }}
                            </p>
                            @if ($isActive)
                                <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wide text-blue-600">Periode aktif</p>
                            @elseif ($isPast)
                                <p class="mt-0.5 text-[11px] font-medium uppercase tracking-wide text-slate-400">Sudah lewat</p>
                            @endif
                        </div>

                        {{-- No Tagihan --}}
                        <div class="lg:col-span-3">
                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 lg:hidden">No Tagihan</p>
                            <p class="font-mono text-sm {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $noTagihan }}</p>
                        </div>

                        {{-- Jatuh tempo --}}
                        <div class="lg:col-span-2">
                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 lg:hidden">Jatuh Tempo</p>
                            <p class="text-sm {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $tglJatuhTempo ?? '-' }}</p>
                            @if ($reminderLabel)
                                <p class="mt-0.5 text-[11px] font-semibold text-amber-700">{{ $reminderLabel }}</p>
                            @endif
                        </div>

                        {{-- Nilai --}}
                        <div class="lg:col-span-2">
                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 lg:hidden">Nilai</p>
                            <p class="text-sm font-semibold {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $rupiah($nilai) }}</p>
                        </div>

                        {{-- Status + panah --}}
                        <div class="flex items-center justify-between gap-2 lg:col-span-2">
                            <div>
                                <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 lg:hidden">Status</p>
                                @if ($isDraft)
                                    <span class="inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">Belum dibuat</span>
                                @elseif ($isLunas)
                                    <span class="inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">Lunas</span>
                                @else
                                    <span class="inline-block rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">Belum Lunas</span>
                                @endif
                            </div>
                            <svg class="h-5 w-5 shrink-0 text-slate-400 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>

                    {{-- Isi detail --}}
                    <div class="border-t border-slate-100 bg-white px-5 py-5">
                        @if ($invoice)
                            <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                <iframe
                                    src="{{ route('data-user.invoices.preview', [$user->id_user, $invoice->periode]) }}"
                                    title="Pratinjau invoice {{ $noTagihan }}"
                                    class="h-[760px] w-full border-0 bg-white"
                                    loading="lazy"
                                ></iframe>
                            </div>

                            {{-- Aksi pengiriman --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ route('data-user.invoices.download', [$user->id_user, $invoice->periode]) }}"
                                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Unduh PDF
                                </a>

                                @if ($user->email)
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ rawurlencode($user->email) }}&su={{ $gmailSubject }}&body={{ $gmailBody }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        Gmail
                                    </a>
                                @endif
                            </div>

                            {{-- Status pembayaran --}}
                            <div class="mt-4 flex flex-col gap-3 rounded-xl border p-4 sm:flex-row sm:items-center sm:justify-between {{ $isLunas ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-slate-50' }}">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide {{ $isLunas ? 'text-emerald-800' : 'text-slate-700' }}">
                                        Status Pembayaran: {{ $isLunas ? 'Lunas' : 'Belum Lunas' }}
                                    </p>
                                    @if ($isLunas)
                                        <p class="mt-0.5 text-xs text-emerald-800">
                                            Dibayar pada {{ $invoice->tgl_bayar_formatted ?? '-' }}
                                            @if ($invoice->catatan_pembayaran)
                                                &middot; {{ $invoice->catatan_pembayaran }}
                                            @endif
                                        </p>
                                    @else
                                        <p class="mt-0.5 text-xs text-slate-500">Tandai lunas setelah menerima bukti transfer pelanggan.</p>
                                    @endif
                                </div>

                                @if ($isLunas)
                                    <form method="POST" action="{{ route('data-user.invoices.payment', [$user->id_user, $invoice->periode]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pembayaran" value="belum_lunas">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                            Batalkan Lunas
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('data-user.invoices.payment', [$user->id_user, $invoice->periode]) }}"
                                          class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pembayaran" value="lunas">
                                        <input type="text" name="catatan_pembayaran" maxlength="255" placeholder="Catatan transfer (opsional)"
                                               class="w-56 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                                            &#10003; Tandai Lunas
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            {{-- Invoice belum dibuat --}}
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-4">
                                <p class="text-sm font-semibold text-amber-900">Invoice periode {{ $entry['label'] }} belum dibuat.</p>
                                <p class="mt-0.5 text-xs text-amber-800">Buat invoice untuk menyimpan data tagihan periode ini ke riwayat.</p>

                                <form method="POST" action="{{ route('data-user.invoices.store', $user->id_user) }}" class="mt-3">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                        <span>+</span>
                                        Buat Invoice Periode Ini
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </details>
            @empty
                <div class="bg-white px-6 py-12 text-center">
                    <p class="text-base font-semibold text-slate-900">Belum ada riwayat invoice</p>
                    <p class="mt-1 text-sm text-slate-500">Belum ada riwayat invoice untuk pelanggan ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
