@extends('layouts.app')

@section('title', 'Master Pelanggan')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Master Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar pelanggan Urban Access. Kelola info akun dan riwayat invoice dari kolom aksi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('data-user.export') }}" class="inline-flex items-center gap-1.5">
                @if (in_array($area, ['Cijambe', 'Retail', 'Celeste'], true))
                    <input type="hidden" name="proyeksi_area" value="{{ $area }}">
                @endif
                @if (($availablePeriods ?? collect())->isNotEmpty())
                    <select name="periode"
                            aria-label="Periode Export Excel"
                            class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        <option value="">Semua Periode</option>
                        @foreach ($availablePeriods as $periodOption)
                            <option value="{{ $periodOption }}">{{ \App\Models\DataInvoice::periodeLabel($periodOption) }}</option>
                        @endforeach
                    </select>
                @endif
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Export Excel
                </button>
            </form>

            <a href="{{ route('data-user.import') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                </svg>
                Import Excel
            </a>

            <a href="{{ route('data-user.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <span class="text-lg leading-none">+</span>
                Tambah User Baru
            </a>
        </div>
    </div>

    @php
        $areaTabs = [
            '' => ['label' => 'Semua Area', 'count' => $areaCounts['all'] ?? $users->total()],
            'Cijambe' => ['label' => 'Cijambe', 'count' => $areaCounts['Cijambe'] ?? 0],
            'Retail' => ['label' => 'Retail', 'count' => $areaCounts['Retail'] ?? 0],
            'Celeste' => ['label' => 'Celeste', 'count' => $areaCounts['Celeste'] ?? 0],
        ];
        $activeArea = in_array($area, ['Cijambe', 'Retail', 'Celeste'], true) ? $area : '';
    @endphp

    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-2">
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
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $isActiveTab ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'border border-slate-200 bg-white text-slate-600 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $isActiveTab ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('data-user.invoices.bulk-generate') }}"
                  class="inline-flex flex-wrap items-center gap-1.5"
                  onsubmit="return confirm('Generate invoice untuk seluruh pelanggan aktif {{ $activeArea !== '' ? 'Area '.$activeArea : 'Semua Area' }} pada periode ini?');">
                @csrf
                @if ($activeArea !== '')
                    <input type="hidden" name="proyeksi_area" value="{{ $activeArea }}">
                @endif
                <input type="month" name="periode" value="{{ now()->format('Y-m') }}" required
                       aria-label="Periode Generate Invoice"
                       class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Generate Invoice {{ $activeArea !== '' ? $activeArea : 'Semua' }}
                </button>
            </form>

            <a href="{{ route('data-user.whatsapp.bulk', array_filter(['proyeksi_area' => $activeArea !== '' ? $activeArea : null])) }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.05-.52-.099-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347" />
                </svg>
                Kirim WA Massal
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('data-user.index') }}"
          class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                </svg>
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, ID user, blok, atau alamat..."
                   class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="flex flex-wrap gap-2">
            <select name="proyeksi_area"
                    class="min-w-36 rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Semua Area</option>
                @foreach (['Cijambe', 'Retail', 'Celeste'] as $option)
                    <option value="{{ $option }}" @selected($area === $option)>{{ $option }}</option>
                @endforeach
            </select>

            <select name="per_page"
                    class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @foreach ([10, 25, 50] as $limit)
                    <option value="{{ $limit }}" @selected(($perPage ?? 10) === $limit)>{{ $limit }} / hal</option>
                @endforeach
            </select>

            <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                Filter
            </button>

            @if ($q !== '' || $area)
                <a href="{{ route('data-user.index') }}"
                   class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-4 py-3.5">Nama</th>
                        <th scope="col" class="px-4 py-3.5">Paket Layanan</th>
                        <th scope="col" class="px-4 py-3.5">Alamat</th>
                        <th scope="col" class="px-4 py-3.5">Blok</th>
                        <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $user->nama_pelanggan }}</p>
                                <p class="mt-0.5 font-mono text-[11px] text-slate-400">{{ $user->id_user }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-medium text-slate-800">{{ $user->nama_layanan_tampil }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $user->kategori_layanan_tampil }}</p>
                            </td>
                            <td class="max-w-52 px-4 py-4 text-slate-600">{{ $user->alamat_lengkap ?: '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $user->blok ?: '-' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('data-user.show', $user->id_user) }}"
                                       title="Info akun {{ $user->nama_pelanggan }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-900 hover:text-white">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                        Info Akun
                                    </a>

                                    <a href="{{ route('data-user.invoices', $user->id_user) }}"
                                       title="Riwayat invoice {{ $user->nama_pelanggan }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 transition hover:bg-indigo-600 hover:text-white">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>
                                        Riwayat Invoice
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada data pelanggan</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($q !== '' || $area)
                                        Tidak ada pelanggan yang cocok dengan filter saat ini.
                                    @else
                                        Mulai dengan menambahkan pelanggan pertama Anda.
                                    @endif
                                </p>
                                @if ($q === '' && ! $area)
                                    <a href="{{ route('data-user.create') }}"
                                       class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                        + Tambah User Baru
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/70 px-5 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <p class="mt-4 text-xs text-slate-500">
        Menampilkan {{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pelanggan{{ $activeArea !== '' ? " (Area {$activeArea})" : '' }}.
    </p>
@endsection
