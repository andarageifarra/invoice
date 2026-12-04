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

    {{-- Tombol kembali --}}
    <a href="{{ route('data-user.index') }}"
       class="mb-4 inline-flex w-fit items-center gap-2 rounded-md bg-white px-3.5 py-2 text-sm font-semibold text-[#082567] ring-1 ring-inset ring-slate-300 transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Master Pelanggan
    </a>

    {{-- ================= HEADER ================= --}}
    <section class="mb-6 rounded-lg bg-[#082567] px-5 py-6 text-white sm:px-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Riwayat Invoice</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">{{ $user->nama_pelanggan }}</h1>
                <p class="mt-1 text-sm text-[#D3DEEE]">
                    {{ $user->nama_layanan_tampil }}
                    &middot; {{ $user->alamat_lengkap ?: '-' }}
                    @if ($user->blok)
                        &middot; Blok {{ $user->blok }}
                    @endif
                </p>
                <p class="mt-0.5 font-mono text-xs text-[#D3DEEE]">{{ $user->id_user }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('data-user.show', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-white/50 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white hover:text-[#082567] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#082567]">
                    Info Akun
                </a>
                <a href="{{ route('data-user.edit', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-md bg-[#F8E6A0] px-4 py-2.5 text-sm font-bold text-[#082567] transition hover:bg-[#EFD67A] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#082567]">
                    Edit Data
                </a>
            </div>
        </div>
    </section>

    {{-- Ketentuan penagihan --}}
    @if ($billingRule)
        <section class="mb-4 overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
            <div class="border-b border-slate-300 bg-[#EDF2F9] px-5 py-2.5">
                <h2 class="text-sm font-bold text-[#082567]">Ketentuan Penagihan Area {{ $user->proyeksi_area }}</h2>
            </div>
            <dl class="grid grid-cols-2 sm:grid-cols-4 sm:divide-x sm:divide-slate-200">
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-600">Buat Invoice</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $billingRule['buat_invoice'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-600">Kirim Invoice</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $billingRule['kirim_invoice'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-600">Reminder</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $billingRule['reminder'] }}</dd>
                </div>
                <div class="px-5 py-3">
                    <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-600">Kanal Kirim</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $billingRule['kanal'] }}</dd>
                </div>
            </dl>
        </section>
    @endif

    {{-- Pelanggan nonaktif --}}
    @if ($user->status_user !== 'aktif')
        <div role="alert" class="mb-4 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            Pelanggan ini berstatus <span class="font-bold">Nonaktif</span>. Pembuatan invoice periode baru dinonaktifkan, namun riwayat invoice sebelumnya tetap dapat diakses.
        </div>
    @endif

    <div class="mb-3 flex flex-col gap-1 px-1 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-700">Klik salah satu periode untuk melihat detail invoice, status pembayaran, dan aksi pengiriman.</p>
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Periode aktif berada di paling bawah</p>
    </div>

    {{-- ================= DAFTAR INVOICE ================= --}}
    <div class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">

        {{-- Judul kolom --}}
        <div class="hidden grid-cols-12 gap-4 border-l-4 border-l-[#082567] bg-[#082567] px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-white lg:grid">
            <div class="col-span-3">Periode</div>
            <div class="col-span-3">No Tagihan</div>
            <div class="col-span-2">Jatuh Tempo</div>
            <div class="col-span-2">Nilai</div>
            <div class="col-span-2">Status</div>
        </div>

        <div class="divide-y divide-slate-300">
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
                    $nilai = $invoice?->nilai ?? $draft['nilai'];

                    $signedPdfUrl = $invoice?->signedPdfUrl();
                    $pdfLine = $signedPdfUrl ? "\nUnduh Invoice PDF: {$signedPdfUrl}" : '';
                    $waMessage = rawurlencode("Halo {$user->nama_pelanggan}, berikut invoice Urban Access periode {$entry['label']}.\n\nNo Tagihan: {$noTagihan}\nTotal: {$rupiah($nilai)}{$pdfLine}\n\nTerima kasih.");
                    $waReminderMessage = rawurlencode("Halo {$user->nama_pelanggan}, pengingat pembayaran tagihan Urban Access periode {$entry['label']} ({$reminderLabel}).\n\nNo Tagihan: {$noTagihan}\nJatuh Tempo: {$tglJatuhTempo}\nTotal: {$rupiah($nilai)}{$pdfLine}\n\nMohon segera melakukan pembayaran. Terima kasih.");
                    $gmailSubject = rawurlencode('Invoice Urban Access '.$entry['label'].' - '.$user->nama_pelanggan);
                    $gmailBody = rawurlencode("Halo {$user->nama_pelanggan},\n\nBerikut invoice Urban Access periode {$entry['label']}.\n\nNo Tagihan: {$noTagihan}\nTotal: {$rupiah($nilai)}\n\nTerima kasih.");
                @endphp

                <details class="group border-l-4 odd:bg-white even:bg-[#EDF2F9] {{ $isActive ? 'border-l-[#082567]' : 'border-l-transparent' }}">
                    <summary class="grid cursor-pointer list-none grid-cols-1 gap-3 px-5 py-4 transition hover:bg-[#D3DEEE] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#082567] lg:grid-cols-12 lg:items-center lg:gap-4 [&::-webkit-details-marker]:hidden">

                        {{-- Periode --}}
                        <div class="lg:col-span-3">
                            <p class="mb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 lg:hidden">Periode</p>
                            <p class="font-bold {{ $isPast ? 'text-slate-600' : 'text-slate-900' }}">{{ $entry['label'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-600">
                                Tgl Tagihan: {{ $tglTagihan ?? '-' }}
                            </p>
                            @if ($isActive)
                                <p class="mt-0.5 text-[11px] font-bold uppercase tracking-wide text-[#082567]">Periode aktif</p>
                            @elseif ($isPast)
                                <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Sudah lewat</p>
                            @endif
                        </div>

                        {{-- No Tagihan --}}
                        <div class="lg:col-span-3">
                            <p class="mb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 lg:hidden">No Tagihan</p>
                            <p class="font-mono text-sm {{ $isPast ? 'text-slate-600' : 'text-slate-900' }}">{{ $noTagihan }}</p>
                        </div>

                        {{-- Jatuh tempo --}}
                        <div class="lg:col-span-2">
                            <p class="mb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 lg:hidden">Jatuh Tempo</p>
                            <p class="text-sm {{ $isPast ? 'text-slate-600' : 'text-slate-900' }}">{{ $tglJatuhTempo ?? '-' }}</p>
                            @if ($reminderLabel)
                                <p class="mt-0.5 text-[11px] font-bold text-amber-800">{{ $reminderLabel }}</p>
                            @endif
                        </div>

                        {{-- Nilai --}}
                        <div class="lg:col-span-2">
                            <p class="mb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 lg:hidden">Nilai</p>
                            <p class="text-sm font-bold {{ $isPast ? 'text-slate-600' : 'text-[#082567]' }}">{{ $rupiah($nilai) }}</p>
                        </div>

                        {{-- Status + panah --}}
                        <div class="flex items-center justify-between gap-2 lg:col-span-2">
                            <div>
                                <p class="mb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-600 lg:hidden">Status</p>
                                @if ($isDraft)
                                    <span class="inline-block rounded bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-900 ring-1 ring-inset ring-amber-300">Belum dibuat</span>
                                @elseif ($isLunas)
                                    <span class="inline-block rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-bold text-emerald-800 ring-1 ring-inset ring-emerald-300">Lunas</span>
                                @else
                                    <span class="inline-block rounded bg-rose-100 px-2 py-0.5 text-[11px] font-bold text-rose-800 ring-1 ring-inset ring-rose-300">Belum Lunas</span>
                                @endif
                            </div>
                            <svg class="h-5 w-5 shrink-0 text-slate-600 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>

                    {{-- Isi detail --}}
                    <div class="border-t border-slate-300 bg-white px-5 py-5">
                        @if ($invoice)
                            <div class="overflow-hidden rounded-md border border-slate-300 bg-slate-100">
                                <iframe
                                    src="{{ route('data-user.invoices.preview', [$user->id_user, $invoice->periode]) }}"
                                    title="Pratinjau invoice {{ $noTagihan }}"
                                    class="h-[760px] w-full border-0 bg-white"
                                    loading="lazy"
                                ></iframe>
                            </div>

                            {{-- Aksi pengiriman --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-4">
                                <a href="{{ route('data-user.invoices.download', [$user->id_user, $invoice->periode]) }}"
                                   class="inline-flex items-center gap-2 rounded-md bg-[#082567] px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Unduh PDF
                                </a>

                                @if ($waNumber !== '')
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-md bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
                                        </svg>
                                        WhatsApp
                                    </a>

                                    @if (! $isLunas && $reminderLabel)
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waReminderMessage }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-2 rounded-md border border-amber-500 bg-amber-50 px-3.5 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-500 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2">
                                            Kirim Reminder WA ({{ $reminderLabel }})
                                        </a>
                                    @endif

                                    @if ($gatewayConfigured ?? false)
                                        <form method="POST" action="{{ route('data-user.invoices.send-whatsapp', [$user->id_user, $invoice->periode]) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-md border border-emerald-600 bg-white px-3.5 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                                                Kirim File PDF ke WA
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                @if ($user->email)
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ rawurlencode($user->email) }}&su={{ $gmailSubject }}&body={{ $gmailBody }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-md border border-[#082567] bg-white px-3.5 py-2 text-sm font-semibold text-[#082567] transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        Gmail
                                    </a>
                                @endif

                                @if ($waNumber === '' && ! $user->email)
                                    <p class="text-xs text-slate-600">Kontak WhatsApp dan email pelanggan belum tersedia.</p>
                                @endif
                            </div>

                            {{-- Status pembayaran --}}
                            <div class="mt-4 flex flex-col gap-3 rounded-md border p-4 sm:flex-row sm:items-center sm:justify-between {{ $isLunas ? 'border-emerald-300 bg-emerald-50' : 'border-slate-300 bg-[#F8F9FA]' }}">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide {{ $isLunas ? 'text-emerald-800' : 'text-slate-800' }}">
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
                                        <p class="mt-0.5 text-xs text-slate-600">Tandai lunas setelah menerima bukti transfer pelanggan.</p>
                                    @endif
                                </div>

                                @if ($isLunas)
                                    <form method="POST" action="{{ route('data-user.invoices.payment', [$user->id_user, $invoice->periode]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pembayaran" value="belum_lunas">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-md border border-slate-400 bg-white px-3.5 py-2 text-xs font-bold text-slate-800 transition hover:bg-slate-800 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-600 focus-visible:ring-offset-2">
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
                                               class="w-56 rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 hover:border-[#6082B6] focus:border-[#082567] focus:outline-none focus:ring-2 focus:ring-[#6082B6]/40">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-md bg-emerald-600 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                                            &#10003; Tandai Lunas
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            {{-- Invoice belum dibuat --}}
                            <div class="rounded-md border border-amber-300 bg-amber-50 px-4 py-4">
                                <p class="text-sm font-bold text-amber-900">Invoice periode {{ $entry['label'] }} belum dibuat.</p>
                                <p class="mt-0.5 text-xs text-amber-900">Buat invoice untuk menyimpan data tagihan periode ini ke riwayat.</p>

                                <form method="POST" action="{{ route('data-user.invoices.store', $user->id_user) }}" class="mt-3">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-md bg-[#082567] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                                        <span class="text-base font-black leading-none">+</span>
                                        Buat Invoice Periode Ini
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </details>
            @empty
                <div class="bg-white px-6 py-12 text-center">
                    <p class="text-base font-bold text-slate-900">Belum ada riwayat invoice</p>
                    <p class="mt-1 text-sm text-slate-600">Belum ada riwayat invoice untuk pelanggan ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection