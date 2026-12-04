@extends('layouts.app')

@section('title', 'Master Pelanggan')

@section('content')
    @php
        $activeArea = in_array($area, ['Cijambe', 'Retail', 'Celeste'], true) ? $area : '';
        $scopeLabel = $activeArea !== '' ? $activeArea : 'Semua Area';

        $areaTabs = [
            ''        => ['label' => 'Semua Area', 'count' => $areaCounts['all'] ?? $users->total()],
            'Cijambe' => ['label' => 'Cijambe',    'count' => $areaCounts['Cijambe'] ?? 0],
            'Retail'  => ['label' => 'Retail',     'count' => $areaCounts['Retail'] ?? 0],
            'Celeste' => ['label' => 'Celeste',    'count' => $areaCounts['Celeste'] ?? 0],
        ];
    @endphp

    @php
        $totalAll = $areaCounts['all'] ?? $users->total();
        $isFiltered = $q !== '' || $activeArea !== '';
    @endphp

    {{-- ================= HEADER + PENCARIAN (satu kartu) ================= --}}
    <section class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-sm">

        {{-- Bagian atas --}}
        <div class="bg-[#082567] px-5 py-6 text-white sm:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#F8E6A0] text-[#082567]">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#F8E6A0]">Data User</p>
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Master Pelanggan</h1>
                        <p class="mt-0.5 text-sm text-[#D3DEEE]">Daftar seluruh pelanggan Urban Access.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-5">
                    <div class="border-l-2 border-[#F8E6A0] pl-4">
                        <p class="text-3xl font-bold leading-none">{{ number_format($totalAll) }}</p>
                        <p class="mt-1 text-xs text-[#D3DEEE]">Total pelanggan</p>
                        @if ($isFiltered)
                            <p class="mt-0.5 text-[11px] font-semibold text-[#F8E6A0]">{{ number_format($users->total()) }} sesuai filter</p>
                        @endif
                    </div>

                    <a href="{{ route('data-user.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#F8E6A0] px-5 py-3 text-sm font-bold text-[#082567] transition hover:bg-[#EFD67A] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#082567]">
                        <span class="text-lg font-black leading-none">+</span>
                        Tambah User Baru
                    </a>
                </div>
            </div>
        </div>

        {{-- Bagian bawah: pencarian + tab area --}}
        <div class="p-4 sm:p-5">
            <form method="GET" action="{{ route('data-user.index') }}" class="flex flex-col gap-3 lg:flex-row">
                @if ($activeArea !== '')
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                @endif

                <div class="relative flex-1">
                    <label for="q" class="sr-only">Cari pelanggan</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#082567]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                        </svg>
                    </span>
                    <input id="q" type="search" name="q" value="{{ $q }}"
                           placeholder="Cari nama, ID user, blok, atau alamat..."
                           class="w-full rounded-lg border border-slate-300 bg-[#F8F9FA] py-3 pl-12 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#082567] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6082B6]/40">
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <label for="per_page" class="text-xs font-semibold text-slate-500">Tampilkan</label>
                    <select id="per_page" name="per_page"
                            class="rounded-lg border border-slate-300 bg-[#F8F9FA] px-3 py-3 text-sm text-slate-800 focus:border-[#082567] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6082B6]/40">
                        @foreach ([10, 25, 50] as $limit)
                            <option value="{{ $limit }}" @selected(($perPage ?? 10) === $limit)>{{ $limit }} / hal</option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="rounded-lg bg-[#082567] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                        Cari
                    </button>

                    @if ($q !== '')
                        <a href="{{ route('data-user.index', array_filter([
                                'proyeksi_area' => $activeArea !== '' ? $activeArea : null,
                                'per_page' => ($perPage ?? 10) !== 10 ? $perPage : null,
                            ])) }}"
                           class="rounded-lg bg-[#F8E6A0] px-4 py-3 text-sm font-bold text-[#082567] ring-1 ring-inset ring-[#E3CB74] transition hover:bg-[#EFD67A]">
                            &times; Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tab area --}}
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-4">
                <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Area:</span>

                @foreach ($areaTabs as $tabKey => $tab)
                    @php
                        $isActiveTab = $activeArea === $tabKey;
                        $tabParams = array_filter([
                            'proyeksi_area' => $tabKey !== '' ? $tabKey : null,
                            'q' => $q !== '' ? $q : null,
                            'per_page' => ($perPage ?? 10) !== 10 ? $perPage : null,
                        ], fn ($value) => $value !== null);
                    @endphp
                    <a href="{{ route('data-user.index', $tabParams) }}"
                       @if ($isActiveTab) aria-current="page" @endif
                       class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-1
                              {{ $isActiveTab ? 'bg-[#082567] text-white' : 'bg-[#EDF2F9] text-[#082567] hover:bg-[#082567] hover:text-white' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $isActiveTab ? 'bg-[#F8E6A0] text-[#082567]' : 'bg-white text-[#082567]' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= EXPORT/IMPORT & AKSI MASSAL ================= --}}
    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
        {{-- Data Excel --}}
        <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <div class="mb-3 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Data Excel</h2>
                <span class="rounded-full bg-[#EDF2F9] px-2.5 py-0.5 text-[11px] font-semibold text-[#082567]">Export mengikuti: {{ $scopeLabel }}</span>
            </div>

            <div class="flex flex-wrap items-end gap-2">
                <form method="GET" action="{{ route('data-user.export') }}" class="flex flex-wrap items-end gap-2">
                    @if ($activeArea !== '')
                        <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                    @endif

                    @if (($availablePeriods ?? collect())->isNotEmpty())
                        <div>
                            <label for="export-periode" class="mb-1 block text-xs font-semibold text-slate-600">Periode</label>
                            <select id="export-periode" name="periode"
                                    class="rounded-lg border border-slate-200 bg-[#F8F9FA] px-3 py-2.5 text-sm text-slate-800 focus:border-[#082567] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6082B6]/40">
                                <option value="">Semua Periode</option>
                                @foreach ($availablePeriods as $periodOption)
                                    <option value="{{ $periodOption }}">{{ \App\Models\DataInvoice::periodeLabel($periodOption) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#082567] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Export Excel
                    </button>
                </form>

                <a href="{{ route('data-user.import') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-[#EDF2F9] px-4 py-2.5 text-sm font-semibold text-[#082567] transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                    </svg>
                    Import Excel
                </a>
            </div>
        </section>

        {{-- Aksi Massal --}}
        <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <div class="mb-3 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Aksi Massal</h2>
                <span class="rounded-full bg-[#F8E6A0] px-2.5 py-0.5 text-[11px] font-bold text-slate-900">Berlaku untuk: {{ $scopeLabel }}</span>
            </div>

            <div class="flex flex-wrap items-end gap-2">
                <form method="POST" action="{{ route('data-user.invoices.bulk-generate') }}"
                      class="flex flex-wrap items-end gap-2"
                      onsubmit="return confirm('Generate invoice untuk seluruh pelanggan aktif {{ $activeArea !== '' ? 'Area '.$activeArea : 'Semua Area' }} pada periode ini?');">
                    @csrf
                    @if ($activeArea !== '')
                        <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                    @endif

                    <div>
                        <label for="gen-periode" class="mb-1 block text-xs font-semibold text-slate-600">Periode invoice</label>
                        <input id="gen-periode" type="month" name="periode" value="{{ now()->format('Y-m') }}" required
                               class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-[#082567] focus:outline-none focus:ring-2 focus:ring-[#6082B6]/40">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#082567] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Generate Invoice
                    </button>
                </form>

                <a href="{{ route('data-user.whatsapp.bulk', array_filter(['proyeksi_area' => $activeArea !== '' ? $activeArea : null])) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347" />
                    </svg>
                    Kirim WA Massal
                </a>
            </div>
        </section>
    </div>

    {{-- ================= DAFTAR PELANGGAN ================= --}}
    <div class="mt-8">
        <p class="mb-3 px-1 text-sm text-slate-700">
            Menampilkan <strong class="text-slate-900">{{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }}</strong>
            dari <strong class="text-slate-900">{{ $users->total() }}</strong> pelanggan{{ $activeArea !== '' ? " (Area {$activeArea})" : '' }}
        </p>

        <div class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-[900px] w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#082567] text-left text-[11px] font-bold uppercase tracking-wider text-white">
                            <th scope="col" class="w-14 px-4 py-3.5 text-center">No</th>
                            <th scope="col" class="px-4 py-3.5">Pelanggan</th>
                            <th scope="col" class="px-4 py-3.5">Paket Layanan</th>
                            <th scope="col" class="px-4 py-3.5">Alamat</th>
                            <th scope="col" class="px-4 py-3.5">Blok</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        @forelse ($users as $user)
                            <tr class="odd:bg-white even:bg-[#EDF2F9] hover:bg-[#D3DEEE]">
                                <td class="px-4 py-3.5 text-center font-semibold text-slate-600">
                                    {{ ($users->firstItem() ?? 1) + $loop->index }}
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-900">{{ $user->nama_pelanggan }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-600">ID: {{ $user->id_user }}</p>
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $user->nama_layanan_tampil }}</p>
                                    <span class="mt-1 inline-block rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#082567] ring-1 ring-inset ring-[#6082B6]/40">
                                        {{ $user->kategori_layanan_tampil }}
                                    </span>
                                </td>

                                <td class="max-w-xs px-4 py-3.5 text-slate-800">
                                    {{ $user->alamat_lengkap ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-block rounded-md bg-[#F8E6A0] px-2 py-0.5 text-[11px] font-bold text-slate-900 ring-1 ring-inset ring-[#E3CB74]">
                                        {{ $user->blok ?: '-' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('data-user.show', $user->id_user) }}"
                                           title="Lihat info akun {{ $user->nama_pelanggan }}"
                                           class="inline-flex items-center gap-1.5 rounded-md border border-[#082567] bg-white px-3 py-2 text-xs font-bold text-[#082567] transition hover:bg-[#082567] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-1">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                            </svg>
                                            Info Akun
                                        </a>

                                        <a href="{{ route('data-user.invoices', $user->id_user) }}"
                                           title="Lihat riwayat invoice {{ $user->nama_pelanggan }}"
                                           class="inline-flex items-center gap-1.5 rounded-md bg-[#082567] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-1">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                            Riwayat Invoice
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white">
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-lg bg-[#EDF2F9] text-[#082567]">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                                        </svg>
                                    </div>
                                    <p class="mt-4 text-lg font-bold text-slate-900">
                                        {{ ($q !== '' || $activeArea !== '') ? 'Pelanggan tidak ditemukan' : 'Belum ada data pelanggan' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-600">
                                        @if ($q !== '' || $activeArea !== '')
                                            Coba ubah kata kunci atau pilih tab "Semua Area".
                                        @else
                                            Mulai dengan menambahkan pelanggan pertama Anda.
                                        @endif
                                    </p>

                                    @if ($q === '' && $activeArea === '')
                                        <a href="{{ route('data-user.create') }}"
                                           class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#F8E6A0] px-5 py-2.5 text-sm font-bold text-[#082567] ring-1 ring-inset ring-[#E3CB74] transition hover:bg-[#EFD67A]">
                                            + Tambah User Baru
                                        </a>
                                    @else
                                        <a href="{{ route('data-user.index') }}"
                                           class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#082567] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#061C4D]">
                                            Reset pencarian
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-slate-300 bg-[#F8F9FA] px-5 py-3">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

        @if ($users->hasPages())
            <div class="mt-6 rounded-xl bg-[#F8F9FA] px-5 py-3 ring-1 ring-inset ring-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection