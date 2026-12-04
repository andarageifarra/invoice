@extends('layouts.app')

@section('title', 'Kirim WhatsApp Massal')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $validRecipients = $recipients->filter(fn ($item) => $item['wa_url'] !== null)->values();
        $hasMissingInvoices = ($missingInvoiceCount ?? 0) > 0;
        $canSendAll = $validRecipients->isNotEmpty() && ! $hasMissingInvoices;
    @endphp

    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.index', array_filter(['proyeksi_area' => $area !== '' ? $area : null])) }}"
           class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
    </div>

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-600">Broadcast Tagihan</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Kirim WhatsApp Massal</h1>
            <p class="mt-1 text-sm text-slate-500">
                Periode <span class="font-semibold text-slate-700">{{ $periodeLabel }}</span>
                &middot; {{ $area !== '' ? "Area {$area}" : 'Semua Area' }}
            </p>
        </div>

        <form method="GET" action="{{ route('data-user.whatsapp.bulk') }}" class="flex flex-wrap items-center gap-2">
            <select name="proyeksi_area"
                    class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Semua Area</option>
                @foreach (['Cijambe', 'Retail', 'Celeste'] as $option)
                    <option value="{{ $option }}" @selected($area === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <input type="month" name="periode" value="{{ $periode }}"
                   class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                Tampilkan
            </button>
        </form>
    </div>

    <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pelanggan Aktif</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $recipients->count() }}</p>
        </div>
        <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-indigo-700">Sudah Ada Invoice</p>
            <p class="mt-1 text-2xl font-bold text-indigo-900">{{ $recipients->where('has_invoice', true)->count() }}</p>
        </div>
        <div class="rounded-2xl border {{ $hasMissingInvoices ? 'border-amber-300 bg-amber-50' : 'border-slate-200 bg-white' }} p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide {{ $hasMissingInvoices ? 'text-amber-700' : 'text-slate-400' }}">Belum Ada Invoice</p>
            <p class="mt-1 text-2xl font-bold {{ $hasMissingInvoices ? 'text-amber-800' : 'text-slate-700' }}">{{ $missingInvoiceCount ?? 0 }}</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Siap Kirim WhatsApp</p>
            <p class="mt-1 text-2xl font-bold text-emerald-800">{{ $validRecipients->count() }}</p>
        </div>
    </div>

    @if ($hasMissingInvoices)
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-4">
            <div class="text-xs text-amber-900">
                <p class="font-semibold">Belum semua pelanggan memiliki invoice pada periode {{ $periodeLabel }}</p>
                <p class="mt-0.5 text-amber-800">
                    Masih ada <span class="font-bold">{{ $missingInvoiceCount }}</span> pelanggan di {{ $area !== '' ? "Area {$area}" : 'Semua Area' }} yang belum digenerate invoice-nya. Tombol <strong>Kirim Semua via WhatsApp</strong> baru aktif setelah seluruh invoice periode ini dibuat.
                </p>
            </div>
            @if ($area !== '')
                <form method="POST" action="{{ route('data-user.invoices.bulk-generate') }}">
                    @csrf
                    <input type="hidden" name="proyeksi_area" value="{{ $area }}">
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <input type="hidden" name="redirect_to" value="whatsapp">
                    <button type="submit"
                            class="rounded-xl bg-amber-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-700">
                        Generate {{ $missingInvoiceCount }} Invoice Sekarang
                    </button>
                </form>
            @else
                <span class="rounded-xl border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-amber-800">
                    Pilih area (Cijambe / Retail / Celeste) di filter atas untuk generate invoice.
                </span>
            @endif
        </div>
    @endif

    @if (session('wa_errors'))
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
            <p class="font-semibold">Sebagian pengiriman gagal:</p>
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                @foreach (session('wa_errors') as $waError)
                    <li>{{ $waError }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">
        <div class="text-xs text-emerald-900">
            @if ($gatewayConfigured ?? false)
                <p class="font-semibold">Kirim file PDF invoice langsung ke semua pelanggan ({{ strtoupper($gatewayDriver ?? 'fonnte') }})</p>
                <p class="mt-0.5 text-emerald-800">Server akan melampirkan file PDF invoice tiap pelanggan dan mengirimnya otomatis ke seluruh nomor WhatsApp di daftar ini.</p>
            @else
                <p class="font-semibold">Kirim ke seluruh pelanggan sekaligus (Mode Browser `wa.me`)</p>
                <p class="mt-0.5 text-emerald-800">
                    Untuk mengirim <strong>file PDF langsung</strong> secara otomatis ke semua nomor tanpa pop-up browser, isi <code class="rounded bg-white px-1 py-0.5 font-mono">WHATSAPP_TOKEN</code> di file <code class="rounded bg-white px-1 py-0.5 font-mono">.env</code> (Fonnte / Wablas).
                    Jika memakai browser, izinkan pop-up atau gunakan tombol <strong>Kirim Berikutnya</strong> untuk mengirim satu per satu tanpa terblokir.
                </p>
            @endif
            <p id="wa-bulk-status" class="mt-1 hidden font-semibold text-emerald-700"></p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($gatewayConfigured ?? false)
                <form method="POST" action="{{ route('data-user.whatsapp.bulk-send') }}"
                      onsubmit="return confirm('Kirim file PDF invoice langsung ke {{ $validRecipients->count() }} pelanggan via WhatsApp Gateway?');">
                    @csrf
                    @if ($area !== '')
                        <input type="hidden" name="proyeksi_area" value="{{ $area }}">
                    @endif
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <button type="submit"
                            @disabled(! $canSendAll)
                            class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Kirim File PDF ke Semua ({{ $validRecipients->count() }})
                    </button>
                </form>
            @else
                <button type="button" id="copy-all-wa-btn"
                        @disabled(! $canSendAll)
                        class="rounded-xl border border-emerald-300 bg-white px-4 py-2.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-50">
                    Salin Semua Pesan
                </button>
                <button type="button" id="next-wa-btn"
                        @disabled(! $canSendAll)
                        class="rounded-xl border border-emerald-600 bg-white px-4 py-2.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 disabled:cursor-not-allowed disabled:opacity-50">
                    Kirim Berikutnya (0/{{ $validRecipients->count() }})
                </button>
                <button type="button" id="send-all-wa-btn"
                        @disabled(! $canSendAll)
                        class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Buka Semua Chat WA ({{ $validRecipients->count() }})
                </button>
            @endif
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">No Tagihan</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Area / Blok</th>
                        <th class="px-4 py-3.5">No WhatsApp</th>
                        <th class="px-4 py-3.5 text-right">Total Tagihan</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recipients as $item)
                        <tr class="wa-recipient-row transition hover:bg-slate-50/80"
                            data-wa-url="{{ $item['wa_url'] ?? '' }}"
                            data-wa-text="{{ $item['nama_pelanggan'] }} ({{ $item['no_kontak'] }}): {{ $item['message'] }}">
                            <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $item['no_tagihan'] }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item['nama_pelanggan'] }}</p>
                                <p class="font-mono text-[11px] text-slate-400">{{ $item['id_user'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <span class="font-semibold">{{ $item['proyeksi_area'] }}</span> &middot; {{ $item['blok_atau_alamat'] }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-slate-700">{{ $item['no_kontak'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold text-slate-900">{{ $rupiah($item['nilai']) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if ($item['has_invoice'])
                                        <a href="{{ $item['pdf_url'] }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                                            Unduh PDF
                                        </a>
                                        @if ($item['wa_url'])
                                            <a href="{{ $item['wa_url'] }}" target="_blank" rel="noopener"
                                               class="single-wa-btn inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200 transition hover:bg-emerald-600 hover:text-white">
                                                Kirim WA
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">Nomor tidak valid</span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                                            Belum ada invoice
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center text-sm text-slate-500">
                                Belum ada invoice pada periode {{ $periodeLabel }} untuk filter ini. Silakan klik <strong>Generate Invoice</strong> terlebih dahulu di halaman Master Pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sendAllBtn = document.getElementById('send-all-wa-btn');
            const nextWaBtn = document.getElementById('next-wa-btn');
            const copyAllBtn = document.getElementById('copy-all-wa-btn');
            const statusEl = document.getElementById('wa-bulk-status');
            const rows = Array.from(document.querySelectorAll('.wa-recipient-row'));
            const validRows = rows.filter((row) => row.dataset.waUrl !== '');

            function markOpened(row) {
                row.dataset.waOpened = '1';
                const btn = row.querySelector('.single-wa-btn');
                if (btn) {
                    btn.textContent = 'Sudah Dibuka';
                    btn.classList.remove('bg-emerald-50', 'text-emerald-700');
                    btn.classList.add('bg-slate-100', 'text-slate-600');
                }
                updateNextLabel();
            }

            function updateNextLabel() {
                if (!nextWaBtn) {
                    return;
                }
                const openedCount = validRows.filter((row) => row.dataset.waOpened === '1').length;
                nextWaBtn.textContent = openedCount >= validRows.length && validRows.length > 0
                    ? `Semua Sudah Dibuka (${openedCount}/${validRows.length})`
                    : `Kirim Berikutnya (${openedCount}/${validRows.length})`;
            }

            rows.forEach((row) => {
                const btn = row.querySelector('.single-wa-btn');
                if (btn) {
                    btn.addEventListener('click', () => markOpened(row));
                }
            });

            if (nextWaBtn) {
                nextWaBtn.addEventListener('click', function () {
                    const nextRow = validRows.find((row) => row.dataset.waOpened !== '1');
                    if (!nextRow) {
                        if (statusEl) {
                            statusEl.classList.remove('hidden');
                            statusEl.textContent = `Seluruh ${validRows.length} chat WhatsApp sudah dibuka.`;
                        }
                        return;
                    }

                    const win = window.open(nextRow.dataset.waUrl, '_blank', 'noopener');
                    if (win) {
                        markOpened(nextRow);
                        if (statusEl) {
                            const openedCount = validRows.filter((row) => row.dataset.waOpened === '1').length;
                            statusEl.classList.remove('hidden');
                            statusEl.textContent = `Membuka chat ke-${openedCount} dari ${validRows.length}.`;
                        }
                    } else if (statusEl) {
                        statusEl.classList.remove('hidden');
                        statusEl.textContent = 'Pop-up diblokir browser. Izinkan pop-up untuk membuka chat WhatsApp.';
                    }
                });
            }

            if (sendAllBtn) {
                sendAllBtn.addEventListener('click', function () {
                    if (validRows.length === 0) {
                        return;
                    }

                    let opened = 0;
                    let blocked = 0;

                    validRows.forEach((row) => {
                        const win = window.open(row.dataset.waUrl, '_blank', 'noopener');
                        if (win) {
                            markOpened(row);
                            opened++;
                        } else {
                            blocked++;
                        }
                    });

                    if (statusEl) {
                        statusEl.classList.remove('hidden');
                        statusEl.textContent = blocked > 0
                            ? `${opened} chat terbuka, ${blocked} diblokir pop-up browser. Izinkan pop-up atau klik "Kirim Berikutnya" untuk melanjutkan sisa pelanggan.`
                            : `Berhasil membuka seluruh ${opened} chat WhatsApp.`;
                    }
                });
            }

            if (copyAllBtn) {
                copyAllBtn.addEventListener('click', async function () {
                    const texts = validRows.map((row) => row.dataset.waText);

                    if (texts.length === 0) {
                        return;
                    }

                    try {
                        await navigator.clipboard.writeText(texts.join('\n\n---\n\n'));
                        if (statusEl) {
                            statusEl.classList.remove('hidden');
                            statusEl.textContent = `${texts.length} pesan WhatsApp berhasil disalin ke clipboard.`;
                        }
                    } catch (e) {
                        if (statusEl) {
                            statusEl.classList.remove('hidden');
                            statusEl.textContent = 'Gagal menyalin otomatis. Gunakan tombol Kirim WA per baris.';
                        }
                    }
                });
            }
        });
    </script>
@endpush
