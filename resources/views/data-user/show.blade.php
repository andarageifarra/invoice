@extends('layouts.app')

@section('title', 'Detail Data Pelanggan')

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $areaClass = match ($user->proyeksi_area) {
            'Celeste' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'Cijambe' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'Retail' => 'bg-violet-50 text-violet-700 ring-violet-200',
            default => 'bg-slate-100 text-slate-600 ring-slate-200',
        };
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
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $user->nama_pelanggan }}</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusClass }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $user->status_user === 'aktif' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $user->status_user }}
                    </span>
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $areaClass }}">
                        {{ $user->proyeksi_area }}
                    </span>
                </div>
                <p class="mt-1 font-mono text-sm text-slate-500">{{ $user->id_user }}</p>
                <p class="mt-0.5 text-sm text-slate-500">{{ $user->no_tagihan ?: 'Belum ada nomor tagihan' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('data-user.edit', $user->id_user) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                </svg>
                Edit Data
            </a>

            <form method="POST" action="{{ route('data-user.destroy', $user->id_user) }}"
                  onsubmit="return confirm('Hapus data pelanggan ini? Tindakan ini tidak dapat dibatalkan.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Hapus Data
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-semibold text-slate-900">Informasi Pelanggan</h2>

                <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-800">{{ $user->nama_pelanggan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">ID_PLG</dt>
                        <dd class="mt-1 font-mono text-sm text-slate-800">{{ $user->id_user }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Blok</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->blok ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Alamat</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->alamat_lengkap ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">No Kontak (WhatsApp)</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->no_kontak ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Email</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->email ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Proyeksi Area</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->proyeksi_area }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Status User</dt>
                        <dd class="mt-1 text-sm capitalize text-slate-800">{{ $user->status_user }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                    @if ($waNumber !== '')
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200 transition hover:bg-emerald-600 hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
                            </svg>
                            WhatsApp
                        </a>
                    @endif

                    @if ($user->email)
                        <a href="mailto:{{ $user->email }}?subject={{ $mailSubject }}&body={{ $mailBody }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 transition hover:bg-indigo-600 hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            Email
                        </a>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-semibold text-slate-900">Detail Tagihan</h2>

                <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">No Tagihan</dt>
                        <dd class="mt-1 font-mono text-sm text-slate-800">{{ $user->no_tagihan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Paket Layanan</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->layanan?->nama_layanan ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Tgl Tagihan</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->tgl_tagihan_formatted ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Periode Tagihan</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->periode_tagihan ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Tgl Jatuh Tempo</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->tgl_jatuh_tempo_formatted ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Deskripsi Layanan</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->deskripsi_layanan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nilai (DPP)</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->nilai !== null ? $rupiah($user->nilai) : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">PPN</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->ppn !== null ? $rupiah($user->ppn) : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Harga Sat (Total)</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->harga_sat !== null ? $rupiah($user->harga_sat) : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Harga Khusus</dt>
                        <dd class="mt-1 text-sm text-slate-800">{{ $user->harga_khusus !== null ? $rupiah($user->harga_khusus) : 'Tidak ada' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Terbilang</dt>
                        <dd class="mt-1 text-sm capitalize text-slate-800">{{ $user->terbilang ?: '-' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        <aside class="lg:col-span-1">
            <div class="sticky top-24 space-y-4">
                <div class="rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-500">Harga SET</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $rupiah($user->hargaBerlaku()) }}</p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $user->harga_khusus !== null ? 'Menggunakan harga khusus pelanggan.' : 'Mengikuti harga standar paket.' }}
                    </p>

                    <div class="mt-4 space-y-2 border-t border-indigo-100 pt-4 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Harga Standar</span>
                            <span class="font-semibold text-slate-800">{{ $rupiah($user->layanan?->harga_total ?? 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Harga Khusus</span>
                            <span class="font-semibold text-slate-800">{{ $user->harga_khusus !== null ? $rupiah($user->harga_khusus) : '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Aksi Cepat</h3>
                    <div class="mt-3 space-y-2">
                        <a href="{{ route('data-user.edit', $user->id_user) }}"
                           class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                            Edit Data
                        </a>
                        <form method="POST" action="{{ route('data-user.destroy', $user->id_user) }}"
                              onsubmit="return confirm('Hapus data pelanggan ini? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                Hapus Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
