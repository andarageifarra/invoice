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

    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
    </div>

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-bold text-white shadow-sm shadow-indigo-600/30">
                {{ strtoupper(substr($user->nama_pelanggan, 0, 2)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Riwayat Invoice</h1>
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">
                        {{ $user->nama_pelanggan }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $user->nama_layanan_tampil }}
                    &middot; {{ $user->alamat_lengkap ?: '-' }}
                    @if ($user->blok)
                        &middot; Blok {{ $user->blok }}
                    @endif
                </p>
                <p class="mt-0.5 font-mono text-xs text-slate-400">{{ $user->id_user }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('data-user.show', $user->id_user) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                Info Akun
            </a>
            <a href="{{ route('data-user.edit', $user->id_user) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                </svg>
                Edit Data
            </a>
        </div>
    </div>

    <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-500">Klik salah satu periode untuk melihat detail invoice, status pembayaran, dan aksi pengiriman.</p>
        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Periode aktif berada di paling bawah</p>
    </div>

    @if ($billingRule)
        <div class="mb-4 grid grid-cols-2 gap-3 rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4 text-xs sm:grid-cols-4">
            <div>
                <p class="font-medium uppercase tracking-wide text-indigo-500">Buat Invoice ({{ $user->proyeksi_area }})</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $billingRule['buat_invoice'] }}</p>
            </div>
            <div>
                <p class="font-medium uppercase tracking-wide text-indigo-500">Kirim Invoice</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $billingRule['kirim_invoice'] }}</p>
            </div>
            <div>
                <p class="font-medium uppercase tracking-wide text-indigo-500">Reminder</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $billingRule['reminder'] }}</p>
            </div>
            <div>
                <p class="font-medium uppercase tracking-wide text-indigo-500">Kanal Kirim</p>
                <p class="mt-0.5 font-semibold text-slate-800">{{ $billingRule['kanal'] }}</p>
            </div>
        </div>
    @endif

    @if ($user->status_user !== 'aktif')
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            Pelanggan ini berstatus <span class="font-semibold">Nonaktif</span>. Pembuatan invoice periode baru dinonaktifkan, namun riwayat invoice sebelumnya tetap dapat diakses.
        </div>
    @endif

    <div class="space-y-3">
        @forelse ($entries as $entry)
            @php
                $invoice = $entry['invoice'];
                $draft = $entry['draft'];
                $isPast = $entry['is_past'];
                $isActive = $entry['is_active'];
                $isDraft = $entry['type'] === 'draft';
                $isLunas = $invoice?->is_lunas ?? false;
                $dueDateCarbon = $invoice?->tgl_jatuh_tempo ?? \Illuminate\Support\Carbon::parse($draft['tgl_jatuh_tempo']);
                $daysUntilDue = (int) now()->startOfDay()->diffInDays($dueDateCarbon->copy()->startOfDay(), false);
                $reminderLabel = null;
                if (! $isLunas && $daysUntilDue <= 3) {
                    $reminderLabel = $daysUntilDue > 0
                        ? "Reminder H-{$daysUntilDue}"
                        : ($daysUntilDue === 0 ? 'Jatuh Tempo Hari Ini' : 'Lewat Jatuh Tempo');
                }

                $noTagihan = $invoice?->no_tagihan ?? $draft['no_tagihan'];
                $tglTagihan = $invoice?->tgl_tagihan_formatted ?? \App\Models\DataInvoice::formatTanggal($draft['tgl_tagihan']);
                $tglJatuhTempo = $invoice?->tgl_jatuh_tempo_formatted ?? \App\Models\DataInvoice::formatTanggal($draft['tgl_jatuh_tempo']);
                $deskripsi = $invoice?->deskripsi_layanan ?? $draft['deskripsi_layanan'];
                $nilai = $invoice?->nilai ?? $draft['nilai'];
                $ppn = $invoice?->ppn ?? $draft['ppn'];
                $hargaSat = $invoice?->harga_sat ?? $draft['harga_sat'];
                $terbilang = $invoice?->terbilang ?? $draft['terbilang'];

                $cardClass = $isPast
                    ? 'border-slate-200 bg-slate-50'
                    : ($isActive
                        ? 'border-indigo-200 bg-white shadow-sm shadow-indigo-600/10'
                        : 'border-slate-200 bg-white');

                $iconClass = $isPast
                    ? 'bg-slate-200 text-slate-500'
                    : 'bg-indigo-600 text-white';

                $signedPdfUrl = $invoice?->signedPdfUrl();
                $pdfLine = $signedPdfUrl ? "\nUnduh Invoice PDF: {$signedPdfUrl}" : '';
                $waMessage = rawurlencode("Halo {$user->nama_pelanggan}, berikut invoice Urban Access periode {$entry['label']}.\n\nNo Tagihan: {$noTagihan}\nTotal: {$rupiah($nilai)}{$pdfLine}\n\nTerima kasih.");
                $waReminderMessage = rawurlencode("Halo {$user->nama_pelanggan}, pengingat pembayaran tagihan Urban Access periode {$entry['label']} ({$reminderLabel}).\n\nNo Tagihan: {$noTagihan}\nJatuh Tempo: {$tglJatuhTempo}\nTotal: {$rupiah($nilai)}{$pdfLine}\n\nMohon segera melakukan pembayaran. Terima kasih.");
                $gmailSubject = rawurlencode('Invoice Urban Access '.$entry['label'].' - '.$user->nama_pelanggan);
                $gmailBody = rawurlencode("Halo {$user->nama_pelanggan},\n\nBerikut invoice Urban Access periode {$entry['label']}.\n\nNo Tagihan: {$noTagihan}\nTotal: {$rupiah($nilai)}\n\nTerima kasih.");
            @endphp

            <details class="group rounded-2xl border {{ $cardClass }} {{ $isPast ? 'opacity-80' : '' }}">
                <summary class="flex cursor-pointer list-none flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between [&::-webkit-details-marker]:hidden">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconClass }}">
                            @if ($isPast)
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                            @endif
                        </span>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $entry['label'] }}</span>

                                @if ($isPast)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                        Sudah lewat
                                    </span>
                                @elseif ($isActive)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        Aktif
                                    </span>
                                @endif

                                @if ($isDraft)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-700 ring-1 ring-inset ring-amber-200">
                                        Belum dibuat
                                    </span>
                                @elseif ($isLunas)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-rose-700 ring-1 ring-inset ring-rose-200">
                                        Belum Lunas
                                    </span>
                                    @if ($reminderLabel)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-800 ring-1 ring-inset ring-amber-300">
                                            {{ $reminderLabel }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                            <p class="mt-1 text-xs {{ $isPast ? 'text-slate-400' : 'text-slate-500' }}">
                                Tgl Tagihan: {{ $tglTagihan ?? '-' }} &middot; Jatuh Tempo: {{ $tglJatuhTempo ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:justify-end">
                        <div class="text-left sm:text-right">
                            <p class="text-sm font-bold {{ $isPast ? 'text-slate-500' : 'text-slate-900' }}">{{ $rupiah($nilai) }}</p>
                            <p class="text-[11px] {{ $isPast ? 'text-slate-400' : 'text-slate-500' }}">{{ $noTagihan }}</p>
                        </div>
                        <svg class="h-5 w-5 shrink-0 text-slate-400 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </summary>

                <div class="border-t {{ $isPast ? 'border-slate-200' : 'border-slate-100' }} px-5 py-4">
                    @if ($invoice)
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                            <iframe
                                src="{{ route('data-user.invoices.preview', [$user->id_user, $invoice->periode]) }}"
                                title="Pratinjau invoice {{ $noTagihan }}"
                                class="h-[760px] w-full border-0 bg-white"
                                loading="lazy"
                            ></iframe>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-2 border-t {{ $isPast ? 'border-slate-200' : 'border-slate-100' }} pt-4">
                            <a href="{{ route('data-user.invoices.download', [$user->id_user, $invoice->periode]) }}"
                               class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-white transition hover:bg-slate-950">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                Unduh PDF
                            </a>
                            @if ($waNumber !== '')
                                <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200 transition hover:bg-emerald-600 hover:text-white">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
                                    </svg>
                                    WhatsApp
                                </a>
                                @if (! $isLunas && $reminderLabel)
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waReminderMessage }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800 ring-1 ring-inset ring-amber-200 transition hover:bg-amber-600 hover:text-white">
                                        Kirim Reminder WA ({{ $reminderLabel }})
                                    </a>
                                @endif
                                @if ($gatewayConfigured ?? false)
                                    <form method="POST" action="{{ route('data-user.invoices.send-whatsapp', [$user->id_user, $invoice->periode]) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            Kirim File PDF ke WA
                                        </button>
                                    </form>
                                @endif
                            @endif

                            @if ($user->email)
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ rawurlencode($user->email) }}&su={{ $gmailSubject }}&body={{ $gmailBody }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-lg bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 ring-1 ring-inset ring-rose-200 transition hover:bg-rose-600 hover:text-white">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                    Gmail
                                </a>
                            @endif

                            @if ($waNumber === '' && ! $user->email)
                                <p class="text-xs text-slate-400">Kontak WhatsApp dan email pelanggan belum tersedia.</p>
                            @endif
                        </div>

                        <div class="mt-4 flex flex-col gap-3 rounded-xl border {{ $isLunas ? 'border-emerald-200 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }} p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide {{ $isLunas ? 'text-emerald-700' : 'text-slate-600' }}">
                                    Status Pembayaran: {{ $isLunas ? 'Lunas' : 'Belum Lunas' }}
                                </p>
                                @if ($isLunas)
                                    <p class="mt-0.5 text-xs text-emerald-700">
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
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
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
                                           class="w-52 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                        &#10003; Tandai Lunas
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="mt-4 rounded-xl border border-dashed border-amber-300 bg-amber-50 px-4 py-3">
                            <p class="text-sm font-semibold text-amber-800">Invoice periode {{ $entry['label'] }} belum dibuat.</p>
                            <p class="mt-0.5 text-xs text-amber-700">Buat invoice untuk menyimpan data tagihan periode ini ke riwayat.</p>

                            <form method="POST" action="{{ route('data-user.invoices.store', $user->id_user) }}" class="mt-3">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-amber-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    Buat Invoice Periode Ini
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </details>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-sm text-slate-500">
                Belum ada riwayat invoice untuk pelanggan ini.
            </div>
        @endforelse
    </div>
@endsection
