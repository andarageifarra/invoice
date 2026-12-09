@extends('layouts.app')

@section('title', 'Detail Data Pelanggan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $kosong = '—';
        $statusClass = $user->status_user === 'aktif'
            ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
            : 'bg-rose-50 text-rose-700 ring-rose-200';
        $terbilang = $user->terbilang ? \Illuminate\Support\Str::ucfirst(mb_strtolower($user->terbilang)) : $kosong;
        $mailSubject = rawurlencode('Informasi Tagihan Urban Access - '.$user->nama_pelanggan);
        $mailBody = rawurlencode("Halo {$user->nama_pelanggan},\n\nBerikut informasi tagihan layanan Urban Access Anda.\n\nTerima kasih.");

        $dibuat = $user->created_at?->translatedFormat('d F Y, H:i');
        $diperbarui = $user->updated_at?->translatedFormat('d F Y, H:i');

        // Gaya kartu formal
        $cardClass = 'overflow-hidden rounded-xl border border-slate-200 bg-white';
        $cardHeader = 'border-b border-slate-200 px-5 py-4';
        $cardTitle = 'text-sm font-semibold text-slate-900';
        $rowClass = 'grid grid-cols-1 gap-1 px-5 py-3 sm:grid-cols-3 sm:gap-4';
        $dtClass = 'text-sm text-slate-500';
        $ddClass = 'text-sm text-slate-900 sm:col-span-2';
    @endphp

    {{-- ================= HEADER PELANGGAN ================= --}}
    <header class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-50 text-lg font-semibold text-blue-700">
                {{ strtoupper(mb_substr($user->nama_pelanggan, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-slate-900">{{ $user->nama_pelanggan }}</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusClass }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $user->status_user === 'aktif' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $user->status_user }}
                    </span>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                        {{ $user->proyeksi_area }}
                    </span>
                </div>
                <p class="mt-1 font-mono text-sm text-slate-500">{{ $user->id_user }}</p>
                <p class="text-sm text-slate-500">{{ $user->no_tagihan ?: 'Belum ada nomor tagihan' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('data-user.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>

            <a href="{{ route('data-user.edit', $user->id_user) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                </svg>
                Edit Data
            </a>

            <a href="{{ route('data-user.invoices', $user->id_user) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Riwayat Invoice
            </a>
        </div>
    </header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- ================= KOLOM UTAMA ================= --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Data pelanggan --}}
            <section class="{{ $cardClass }}">
                <div class="{{ $cardHeader }}">
                    <h2 class="{{ $cardTitle }}">Data Pelanggan</h2>
                </div>

                <dl class="divide-y divide-slate-100">
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Nama</dt>
                        <dd class="{{ $ddClass }}">{{ $user->nama_pelanggan }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">ID Pelanggan</dt>
                        <dd class="{{ $ddClass }} font-mono">{{ $user->id_user }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Area</dt>
                        <dd class="{{ $ddClass }}">{{ $user->proyeksi_area ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Blok</dt>
                        <dd class="{{ $ddClass }}">{{ $user->blok ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Alamat</dt>
                        <dd class="{{ $ddClass }}">{{ $user->alamat_lengkap ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">No. Kontak (WhatsApp)</dt>
                        <dd class="{{ $ddClass }} tabular-nums">{{ $user->no_kontak ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Email</dt>
                        <dd class="{{ $ddClass }}">{{ $user->email ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Status</dt>
                        <dd class="{{ $ddClass }} capitalize">{{ $user->status_user }}</dd>
                    </div>
                </dl>

                @if ($user->email)
                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-200 bg-slate-50 px-5 py-3.5">
                        <span class="mr-1 text-xs font-semibold uppercase tracking-wide text-slate-500">Hubungi:</span>

                        <a href="mailto:{{ $user->email }}?subject={{ $mailSubject }}&body={{ $mailBody }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            Email
                        </a>
                    </div>
                @endif
            </section>

            {{-- Rincian tagihan --}}
            <section class="{{ $cardClass }}">
                <div class="{{ $cardHeader }}">
                    <h2 class="{{ $cardTitle }}">Rincian Tagihan</h2>
                </div>

                <dl class="divide-y divide-slate-100">
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">No. Tagihan</dt>
                        <dd class="{{ $ddClass }} font-mono">{{ $user->no_tagihan ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Layanan</dt>
                        <dd class="{{ $ddClass }}">{{ $user->nama_layanan_tampil ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Deskripsi Layanan</dt>
                        <dd class="{{ $ddClass }}">{{ $user->deskripsi_layanan ?: $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Periode Tagihan</dt>
                        <dd class="{{ $ddClass }}">{{ $user->periode_tagihan ?? $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Tanggal Tagihan</dt>
                        <dd class="{{ $ddClass }}">{{ $user->tgl_tagihan_formatted ?? $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Tanggal Jatuh Tempo</dt>
                        <dd class="{{ $ddClass }}">{{ $user->tgl_jatuh_tempo_formatted ?? $kosong }}</dd>
                    </div>
                    <div class="{{ $rowClass }}">
                        <dt class="{{ $dtClass }}">Terbilang</dt>
                        <dd class="{{ $ddClass }}">{{ $terbilang }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="lg:col-span-1">
            <div class="sticky top-28 space-y-4">

                {{-- Ringkasan tagihan (tabel seperti invoice) --}}
                <section class="{{ $cardClass }}">
                    <div class="{{ $cardHeader }}">
                        <h2 class="{{ $cardTitle }}">Ringkasan Tagihan</h2>
                    </div>

                    <table class="w-full text-sm tabular-nums">
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <th scope="row" class="px-5 py-3 text-left font-normal text-slate-500">Subtotal Layanan</th>
                                <td class="px-5 py-3 text-right text-slate-900">{{ $user->harga_sat !== null ? $rupiah($user->harga_sat) : $kosong }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="px-5 py-3 text-left font-normal text-slate-500">PPN</th>
                                <td class="px-5 py-3 text-right text-slate-900">{{ $user->ppn !== null ? $rupiah($user->ppn) : $kosong }}</td>
                            </tr>
                            @if ($user->harga_khusus !== null)
                                <tr>
                                    <th scope="row" class="px-5 py-3 text-left font-normal text-slate-500">Harga Khusus</th>
                                    <td class="px-5 py-3 text-right text-slate-900">{{ $rupiah($user->harga_khusus) }}</td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-slate-200 bg-slate-50">
                                <th scope="row" class="px-5 py-3.5 text-left font-semibold text-slate-900">Total Tagihan</th>
                                <td class="px-5 py-3.5 text-right text-base font-semibold text-slate-900">{{ $rupiah($user->hargaBerlaku()) }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">
                        {{ $user->harga_khusus !== null ? 'Total mengikuti harga khusus pelanggan.' : 'Total merupakan hasil Subtotal Layanan ditambah PPN.' }}
                    </p>
                </section>

                {{-- Riwayat data --}}
                @if ($dibuat || $diperbarui)
                    <section class="{{ $cardClass }}">
                        <div class="{{ $cardHeader }}">
                            <h2 class="{{ $cardTitle }}">Riwayat Data</h2>
                        </div>
                        <dl class="divide-y divide-slate-100 text-sm">
                            @if ($dibuat)
                                <div class="flex items-center justify-between gap-3 px-5 py-3">
                                    <dt class="text-slate-500">Dibuat</dt>
                                    <dd class="text-right text-slate-900">{{ $dibuat }}</dd>
                                </div>
                            @endif
                            @if ($diperbarui)
                                <div class="flex items-center justify-between gap-3 px-5 py-3">
                                    <dt class="text-slate-500">Terakhir diperbarui</dt>
                                    <dd class="text-right text-slate-900">{{ $diperbarui }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                @endif

                {{-- Hapus data --}}
                <div class="rounded-xl border border-rose-200 bg-white p-5">
                    <h3 class="text-sm font-semibold text-rose-700">Arsipkan Akun Pelanggan</h3>
                    <p class="mt-1 text-xs text-slate-500">Akun tidak lagi tampil di daftar pelanggan. Riwayat invoice tetap tersimpan.</p>

                    <form method="POST" action="{{ route('data-user.destroy', $user->id_user) }}"
                          onsubmit="return confirm('Arsipkan akun pelanggan ini? Riwayat invoice tetap tersimpan.');"
                          class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            Arsipkan Akun
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
@endsection
