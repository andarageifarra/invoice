@extends('layouts.app')

@section('title', 'Master Pelanggan')

@section('content')
    @php
        $activeArea = in_array($area, ['Cijambe', 'Retail', 'Celeste'], true) ? $area : '';
        $scopeLabel = $activeArea !== '' ? "Area {$activeArea}" : 'Semua Area';

        $areaTabs = [
            ''        => ['label' => 'Semua Area', 'count' => $areaCounts['all'] ?? $users->total()],
            'Cijambe' => ['label' => 'Cijambe',    'count' => $areaCounts['Cijambe'] ?? 0],
            'Retail'  => ['label' => 'Retail',     'count' => $areaCounts['Retail'] ?? 0],
            'Celeste' => ['label' => 'Celeste',    'count' => $areaCounts['Celeste'] ?? 0],
        ];

        $isFiltered = $q !== '' || $activeArea !== '';
    @endphp

    {{-- Top header bar (seperti Vantix: Judul kiri, Search + Import + Export + Tambah kanan) --}}
    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Master Pelanggan</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Menampilkan {{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pelanggan{{ $activeArea !== '' ? " (Area {$activeArea})" : '' }}
            </p>
            <p class="mt-1 text-xs text-slate-500">
                Tanggal aplikasi:
                <time datetime="{{ $applicationDate->toDateString() }}">{{ $applicationDate->format('d/m/Y') }}</time>
            </p>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('data-user.application-date.update') }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PUT')
                    <label for="application-date" class="text-xs text-slate-500">Atur tanggal acuan</label>
                    <input id="application-date" type="date" name="tanggal" value="{{ $applicationDate->toDateString() }}" required
                           class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                    <button type="submit"
                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                        Simpan
                    </button>
                </form>
                @if ($applicationDateOverridden)
                    <form method="POST" action="{{ route('data-user.application-date.reset') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="rounded-lg px-2 py-1 text-xs font-medium text-blue-700 transition hover:bg-blue-50">
                            Gunakan tanggal lokal
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Pencarian cepat --}}
            <form method="GET" action="{{ route('data-user.index') }}" class="flex items-center gap-2">
                @if ($activeArea !== '')
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                @endif
                @if (($perPage ?? 10) !== 10)
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                @endif

                <div class="relative">
                    <label for="q" class="sr-only">Cari pelanggan</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                        </svg>
                    </span>
                    <input id="q" type="search" name="q" value="{{ $q }}"
                           placeholder="Cari nama, ID, blok..."
                           class="w-48 rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 sm:w-56">
                </div>

                @if ($q !== '')
                    <a href="{{ route('data-user.index', array_filter([
                            'proyeksi_area' => $activeArea !== '' ? $activeArea : null,
                            'per_page' => ($perPage ?? 10) !== 10 ? $perPage : null,
                        ])) }}"
                       class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('data-user.import') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                </svg>
                Import
            </a>

            <form id="export-form" method="GET" action="{{ route('data-user.export') }}" class="inline-flex items-center gap-1.5">
                @if ($activeArea !== '')
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                @endif
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Export
                </button>
            </form>

            <a href="{{ route('data-user.create') }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                <span>+</span>
                Tambah User
            </a>
        </div>
    </div>

    {{-- Summary strip lembut (seperti banner atas di referensi, tanpa kotak berlebihan) --}}
    <div class="mb-5 flex flex-col gap-3 rounded-xl border border-slate-200 bg-[#F9FAFB] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <p class="text-sm font-semibold text-slate-900">{{ $scopeLabel }}</p>
                <span class="text-xs text-slate-400">&middot;</span>
                <span class="text-xs text-slate-500">{{ number_format($users->total()) }} pelanggan</span>
            </div>
            <p class="mt-0.5 text-xs text-slate-500">
                @if ($activeArea !== '')
                    Generate invoice massal tersedia untuk pelanggan aktif pada {{ $scopeLabel }}.
                @else
                    Pilih tab area (Cijambe, Retail, atau Celeste) di bawah untuk generate invoice massal.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($activeArea !== '')
                <form method="POST" action="{{ route('data-user.invoices.bulk-generate') }}"
                      class="inline-flex flex-wrap items-center gap-2"
                      onsubmit="return confirm('Generate invoice untuk seluruh pelanggan aktif Area {{ $activeArea }} periode {{ \App\Models\DataInvoice::periodeLabel($applicationDate->format('Y-m')) }} berdasarkan tanggal acuan {{ $applicationDate->format('d/m/Y') }}?');">
                    @csrf
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                    <span class="text-xs text-slate-500">
                        Periode {{ \App\Models\DataInvoice::periodeLabel($applicationDate->format('Y-m')) }}
                    </span>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-300/80 px-3.5 py-1.5 text-xs font-semibold text-slate-900 transition hover:bg-amber-400">
                        + Generate Invoice {{ $activeArea }}
                    </button>
                </form>
                <form method="POST" action="{{ route('data-user.invoices.bulk-settle') }}"
                      class="inline-flex"
                      onsubmit="return confirm('Tandai semua invoice belum lunas Area {{ $activeArea }} periode {{ \App\Models\DataInvoice::periodeLabel($applicationDate->format('Y-m')) }} sebagai lunas dengan tanggal bayar {{ $applicationDate->format('d/m/Y') }}?');">
                    @csrf
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-300 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                        Lunaskan Semua
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Kartu utama daftar pelanggan (putih bersih, garis tipis) --}}
    <section>
        {{-- Header kartu: Tab area bergaris bawah (tanpa pil) + jumlah per halaman --}}
        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 pt-4 sm:flex-row sm:items-center sm:justify-between">
            <nav aria-label="Filter area" class="-mb-px flex items-center gap-6 overflow-x-auto">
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
                       class="inline-flex shrink-0 items-center gap-1.5 border-b-2 pb-3 text-xs font-semibold transition {{ $isActiveTab ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="text-[11px] font-medium {{ $isActiveTab ? 'text-blue-500' : 'text-slate-400' }}">({{ $tab['count'] }})</span>
                    </a>
                @endforeach
            </nav>

            <div class="flex flex-wrap items-center gap-3 pb-3">
                @if (($availablePeriods ?? collect())->isNotEmpty())
                    <select form="export-form" name="periode" aria-label="Periode Export"
                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                        <option value="">Semua Periode</option>
                        @foreach ($availablePeriods as $periodOption)
                            <option value="{{ $periodOption }}">{{ \App\Models\DataInvoice::periodeLabel($periodOption) }}</option>
                        @endforeach
                    </select>
                @endif

                <form method="GET" action="{{ route('data-user.index') }}" class="flex items-center gap-2">
                    @if ($activeArea !== '')
                        <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                    @endif
                    @if ($q !== '')
                        <input type="hidden" name="q" value="{{ $q }}">
                    @endif
                    <label for="per_page" class="text-xs text-slate-400">Baris</label>
                    <select id="per_page" name="per_page" onchange="this.form.submit()"
                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                        @foreach ([10, 25, 50] as $limit)
                            <option value="{{ $limit }}" @selected(($perPage ?? 10) === $limit)>{{ $limit }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        {{-- Tabel putih bersih --}}
        <div class="overflow-x-auto">
            <table class="min-w-[860px] w-full border-collapse text-sm">
                <thead>
                    <tr class="divide-x divide-slate-100 border-b border-slate-200 text-left text-xs font-medium text-slate-400">
                        <th scope="col" class="px-5 py-3.5 font-medium">Nama</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Layanan</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Alamat</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Blok</th>
                        <th scope="col" class="px-4 py-3.5 font-medium">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        @php
                            $initials = strtoupper(substr($user->nama_pelanggan, 0, 2));
                            $avatarTint = $loop->even
                                ? 'bg-amber-50 text-amber-700 ring-amber-200'
                                : 'bg-blue-50 text-blue-700 ring-blue-200';
                        @endphp
                        <tr class="divide-x divide-slate-100 transition hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold ring-1 ring-inset {{ $avatarTint }}">
                                        {{ $initials }}
                                    </span>
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $user->nama_pelanggan }}</p>
                                        <p class="font-mono text-[11px] text-slate-400">{{ $user->id_user }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3.5">
                                <p class="text-slate-800">{{ $user->nama_layanan_tampil }}</p>
                                <p class="text-xs text-slate-400">{{ $user->kategori_layanan_tampil }}</p>
                            </td>

                            <td class="max-w-xs px-4 py-3.5 text-slate-600">
                                {{ $user->alamat_lengkap ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-700">
                                {{ $user->blok ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-xs font-medium">
                                @if ($user->status_user === 'aktif')
                                    <span class="text-emerald-600">Aktif</span>
                                @else
                                    <span class="text-rose-600">Nonaktif</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('data-user.show', $user->id_user) }}"
                                       title="Info akun {{ $user->nama_pelanggan }}"
                                       class="rounded-lg border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-50">
                                        Info Akun
                                    </a>

                                    <a href="{{ route('data-user.invoices', $user->id_user) }}"
                                       title="Riwayat invoice {{ $user->nama_pelanggan }}"
                                       class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700">
                                        Riwayat Invoice
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $isFiltered ? 'Pelanggan tidak ditemukan' : 'Belum ada data pelanggan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    @if ($isFiltered)
                                        Coba ubah kata kunci atau pilih tab "Semua Area".
                                    @else
                                        Mulai dengan menambahkan pelanggan pertama Anda.
                                    @endif
                                </p>
                                <div class="mt-4">
                                    @if ($isFiltered)
                                        <a href="{{ route('data-user.index') }}"
                                           class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                            Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('data-user.create') }}"
                                           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                                            + Tambah User
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 bg-white px-5 py-3.5">
                {{ $users->links() }}
            </div>
        @endif
    </section>
@endsection
