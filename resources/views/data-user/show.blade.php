@extends('layouts.app')

@section('title', 'Detail Data Pelanggan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $statusClass = $user->status_user === 'aktif'
            ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
            : 'bg-rose-50 text-rose-700 ring-rose-200';
        $waNumber = preg_replace('/\D+/', '', (string) $user->no_kontak);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
        $waMessage = rawurlencode("Halo {$user->nama_pelanggan}, kami dari Urban Access ingin menginformasikan tagihan layanan Anda.");
        $mailSubject = rawurlencode('Informasi Tagihan Urban Access - '.$user->nama_pelanggan);
        $mailBody = rawurlencode("Halo {$user->nama_pelanggan},\n\nBerikut informasi tagihan layanan Urban Access Anda.\n\nTerima kasih.");
    @endphp

    {{-- Tombol kembali --}}
    <a href="{{ route('data-user.index') }}"
       class="mb-4 inline-flex w-fit items-center gap-2 rounded-md bg-white px-3.5 py-2 text-sm font-semibold text-[#082567] ring-1 ring-inset ring-slate-300 transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Master Pelanggan
    </a>

    {{-- ================= HEADER PELANGGAN ================= --}}
    <section class="mb-6 rounded-lg bg-[#082567] px-5 py-6 text-white sm:px-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#F8E6A0] text-lg font-bold text-[#082567]">
                    {{ strtoupper(mb_substr($user->nama_pelanggan, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Detail Pelanggan</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $user->nama_pelanggan }}</h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusClass }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $user->status_user === 'aktif' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $user->status_user }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-[#F8E6A0] px-2.5 py-1 text-xs font-bold text-[#082567] ring-1 ring-inset ring-[#E3CB74]">
                            {{ $user->proyeksi_area }}
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-sm text-[#D3DEEE]">{{ $user->id_user }}</p>
                    <p class="text-sm text-[#D3DEEE]">{{ $user->no_tagihan ?: 'Belum ada nomor tagihan' }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('data-user.invoices', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-white/50 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white hover:text-[#082567] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#082567]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Riwayat Invoice
                </a>

                <a href="{{ route('data-user.edit', $user->id_user) }}"
                   class="inline-flex items-center gap-2 rounded-md bg-[#F8E6A0] px-4 py-2.5 text-sm font-bold text-[#082567] transition hover:bg-[#EFD67A] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#082567]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                    </svg>
                    Edit Data
                </a>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- ================= INFORMASI PELANGGAN ================= --}}
            <section class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-300 bg-[#EDF2F9] px-5 py-3.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#082567] text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>
                    <h2 class="text-base font-bold text-[#082567]">Informasi Pelanggan</h2>
                </div>

                <dl class="divide-y divide-slate-200">
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Nama</dt>
                        <dd class="px-5 py-3 text-sm font-semibold text-slate-900 sm:col-span-2">{{ $user->nama_pelanggan }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">ID_PLG</dt>
                        <dd class="px-5 py-3 font-mono text-sm text-slate-900 sm:col-span-2">{{ $user->id_user }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Blok</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->blok ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Alamat</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->alamat_lengkap ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">No Kontak (WhatsApp)</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->no_kontak ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Email</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->email ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Proyeksi Area</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->proyeksi_area }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Status User</dt>
                        <dd class="px-5 py-3 text-sm capitalize text-slate-900 sm:col-span-2">{{ $user->status_user }}</dd>
                    </div>
                </dl>

                @if ($waNumber !== '' || $user->email)
                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-300 bg-[#F8F9FA] px-5 py-3.5">
                        <span class="mr-1 text-xs font-bold uppercase tracking-wide text-slate-600">Hubungi:</span>

                        @if ($waNumber !== '')
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 rounded-md bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
                                </svg>
                                WhatsApp
                            </a>
                        @endif

                        @if ($user->email)
                            <a href="mailto:{{ $user->email }}?subject={{ $mailSubject }}&body={{ $mailBody }}"
                               class="inline-flex items-center gap-2 rounded-md bg-[#082567] px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                Email
                            </a>
                        @endif
                    </div>
                @endif
            </section>

            {{-- ================= DETAIL TAGIHAN ================= --}}
            <section class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-300 bg-[#EDF2F9] px-5 py-3.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#082567] text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25A2.25 2.25 0 0 1 6.75 3h7.5l5.25 5.25v10.5A2.25 2.25 0 0 1 17.25 21Z" />
                        </svg>
                    </span>
                    <h2 class="text-base font-bold text-[#082567]">Detail Tagihan</h2>
                </div>

                <dl class="divide-y divide-slate-200">
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">No Tagihan</dt>
                        <dd class="px-5 py-3 font-mono text-sm text-slate-900 sm:col-span-2">{{ $user->no_tagihan ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Layanan</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->nama_layanan_tampil }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Deskripsi Layanan</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->deskripsi_layanan ?: '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Tgl Tagihan</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->tgl_tagihan_formatted ?? '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Periode Tagihan</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->periode_tagihan ?? '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Tgl Jatuh Tempo</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->tgl_jatuh_tempo_formatted ?? '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Harga Set (Layanan)</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->harga_sat !== null ? $rupiah($user->harga_sat) : '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">PPN</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->ppn !== null ? $rupiah($user->ppn) : '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Nilai (Harga Final)</dt>
                        <dd class="px-5 py-3 text-sm font-bold text-[#082567] sm:col-span-2">{{ $user->nilai !== null ? $rupiah($user->nilai) : '-' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Harga Khusus</dt>
                        <dd class="px-5 py-3 text-sm text-slate-900 sm:col-span-2">{{ $user->harga_khusus !== null ? $rupiah($user->harga_khusus) : 'Tidak ada' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3">
                        <dt class="bg-[#F8F9FA] px-5 py-3 text-xs font-bold uppercase tracking-wide text-[#082567]">Terbilang</dt>
                        <dd class="px-5 py-3 text-sm capitalize text-slate-900 sm:col-span-2">{{ $user->terbilang ?: '-' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="lg:col-span-1">
            <div class="sticky top-28 space-y-4">

                {{-- Ringkasan nilai --}}
                <div class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
                    <div class="border-b border-slate-300 bg-[#EDF2F9] px-5 py-3.5">
                        <h3 class="text-base font-bold text-[#082567]">Ringkasan Tagihan</h3>
                    </div>

                    <div class="p-5">
                        <div class="rounded-md border border-slate-300 border-l-4 border-l-[#082567] bg-[#F8F9FA] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-600">Nilai (Harga Final)</p>
                            <p class="mt-1 text-3xl font-bold tracking-tight text-[#082567]">{{ $rupiah($user->hargaBerlaku()) }}</p>
                            <p class="mt-1 text-xs text-slate-600">
                                {{ $user->harga_khusus !== null ? 'Menggunakan harga khusus pelanggan.' : 'Hasil Harga Set + PPN.' }}
                            </p>
                        </div>

                        <dl class="mt-4 divide-y divide-slate-200 text-sm">
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="text-slate-600">Harga Set</dt>
                                <dd class="font-semibold text-slate-900">{{ $rupiah($user->harga_sat ?? 0) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="text-slate-600">PPN</dt>
                                <dd class="font-semibold text-slate-900">{{ $rupiah($user->ppn ?? 0) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Hapus data --}}
                <div class="rounded-lg border border-rose-300 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-rose-700">Hapus Data Pelanggan</h3>
                    <p class="mt-1 text-xs text-slate-600">Data yang dihapus tidak dapat dikembalikan.</p>

                    <form method="POST" action="{{ route('data-user.destroy', $user->id_user) }}"
                          onsubmit="return confirm('Hapus data pelanggan ini? Tindakan ini tidak dapat dibatalkan.');"
                          class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-md border border-rose-600 bg-white px-4 py-2.5 text-sm font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            Hapus Data
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
@endsection