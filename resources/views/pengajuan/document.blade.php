@extends('layouts.app')

@section('title', 'Pengajuan #'.$document->nomor)

@section('content')
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format((float) $nilai, 0, ',', '.');
        $weekTabs = [
            null => 'Semua Minggu',
            1 => 'Minggu 1',
            2 => 'Minggu 2',
            3 => 'Minggu 3',
            4 => 'Minggu 4',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Pengajuan #{{ $document->nomor }}</h1>
            <p class="mt-0.5 text-xs text-slate-500">
                Periode <span class="font-medium text-slate-700">{{ $periodeLabel }}</span>
                @if ($minggu !== null)
                    &middot; Minggu {{ $minggu }}
                @endif
                &middot; Total {{ $rupiah($totalNominal) }}
                @if ($isGenerated)
                    &middot; Sudah digenerate dan terkunci
                @else
                    &middot; Draft
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($isGenerated)
                <span class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700">
                    Terkunci
                </span>
            @elseif ($periodHasItems)
                <form method="POST" action="{{ route('pengajuan.documents.generate', array_filter(['pengajuanDokumen' => $document, 'minggu' => $minggu, 'riwayat' => $fromHistory ? 1 : null])) }}" class="inline"
                      onsubmit="return confirm('Generate dan kunci Pengajuan #{{ $document->nomor }}? Setelah digenerate, item tidak dapat diubah.');">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-300/80 px-3.5 py-2 text-xs font-semibold text-slate-900 transition hover:bg-amber-400">
                        Generate &amp; Kunci
                    </button>
                </form>
            @else
                <span class="text-xs text-slate-500">Tambahkan item sebelum generate</span>
            @endif

            @if ($items->isNotEmpty())
                <a href="{{ route('pengajuan.pdf.preview', array_filter(['dokumen_id' => $document->id, 'minggu' => $minggu, 'riwayat' => $fromHistory ? 1 : null])) }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                    Preview PDF
                </a>
            @else
                <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-400">
                    Preview PDF tersedia setelah item ditambahkan
                </span>
            @endif

            @if ($fromHistory)
                <a href="{{ route('pengajuan.index', ['periode' => $periode, 'riwayat' => 1]) }}"
                   class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                    Kembali ke bulan
                </a>
            @else
                <form method="GET" action="{{ route('pengajuan.index') }}" class="inline-flex items-center">
                    <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()"
                           aria-label="Buka periode pengajuan"
                           class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                </form>

                <form method="POST" action="{{ route('pengajuan.documents.store') }}">
                    @csrf
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        + Pengajuan Baru
                    </button>
                </form>

                <a href="{{ route('pengajuan.history') }}"
                   class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                    Riwayat
                </a>
            @endif
        </div>
    </div>

    {{-- Strip ringkasan per minggu --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-[#F9FAFB] px-5 py-3.5 text-xs">
        <div class="flex flex-wrap items-center gap-6">
            @foreach ([1, 2, 3, 4] as $w)
                <div>
                    <span class="text-slate-500">Minggu {{ $w }}:</span>
                    <strong class="ml-1 text-slate-900">{{ $rupiah($weeklyTotals[$w] ?? 0) }}</strong>
                </div>
            @endforeach
        </div>
        <div>
            <span class="text-slate-500">Total {{ $minggu !== null ? "Minggu {$minggu}" : 'Pengajuan Ini' }}:</span>
            <strong class="ml-1 text-blue-600">{{ $rupiah($totalNominal) }}</strong>
        </div>
    </div>

    @if (! $isGenerated)
        {{-- Form tambah item pengajuan --}}
        <form method="POST" action="{{ route('pengajuan.documents.items.store', $document) }}"
              class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
            @csrf
            @if ($minggu !== null)
                <input type="hidden" name="active_minggu" value="{{ $minggu }}">
            @endif

            <div>
                <label for="minggu" class="mb-1 block text-xs font-medium text-slate-600">Minggu</label>
                <select id="minggu" name="minggu"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:outline-none">
                    @foreach ([1, 2, 3, 4] as $w)
                        <option value="{{ $w }}" @selected(($minggu ?? 1) === $w)>Minggu {{ $w }}</option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-[200px] flex-1">
                <label for="nama_item" class="mb-1 block text-xs font-medium text-slate-600">Nama Pengajuan</label>
                <input id="nama_item" type="text" name="nama_item" required maxlength="150"
                       placeholder="Contoh: Pembelian Kabel / Biaya Tambahan"
                       class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="w-28">
                <label for="satuan" class="mb-1 block text-xs font-medium text-slate-600">Satuan</label>
                <input id="satuan" type="text" name="satuan" maxlength="50"
                       placeholder="Contoh: unit"
                       class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="w-24">
                <label for="jumlah" class="mb-1 block text-xs font-medium text-slate-600">Jumlah</label>
                <input id="jumlah" type="number" name="jumlah" min="0" step="0.01"
                       class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="w-40">
                <label for="nominal" class="mb-1 block text-xs font-medium text-slate-600">Nominal (Rp)</label>
                <input id="nominal" type="number" name="nominal" min="0" step="1" value="0"
                       class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:outline-none">
            </div>

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                + Tambah Item
            </button>
        </form>
    @endunless

    {{-- Daftar item pengajuan --}}
    <section>
        <div class="border-b border-slate-200 px-5 pt-4">
            <nav aria-label="Filter minggu" class="-mb-px flex items-center gap-6 overflow-x-auto">
                @foreach ($weekTabs as $tabKey => $tabLabel)
                    @php
                        $isActiveTab = $minggu === $tabKey;
                        $tabParams = array_filter([
                            'pengajuanDokumen' => $document,
                            'minggu' => $tabKey,
                            'riwayat' => $fromHistory ? 1 : null,
                        ], fn ($v) => $v !== null);
                    @endphp
                    <a href="{{ route('pengajuan.documents.show', $tabParams) }}"
                       class="inline-flex shrink-0 items-center border-b-2 pb-3 text-xs font-semibold transition {{ $isActiveTab ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[980px] w-full border-collapse text-sm">
                <colgroup>
                    <col style="width: 10%">
                    <col style="width: 26%">
                    <col style="width: 14%">
                    <col style="width: 12%">
                    <col style="width: 20%">
                    <col style="width: 18%">
                </colgroup>
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium text-slate-400">
                        <th class="px-5 py-3.5 font-medium">Minggu</th>
                        <th class="px-4 py-3.5 font-medium">Item Pengajuan</th>
                        <th class="px-4 py-3.5 font-medium">Satuan</th>
                        <th class="px-4 py-3.5 font-medium">Jumlah</th>
                        <th class="px-4 py-3.5 font-medium">Nominal (Rp)</th>
                        <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        @php
                            $updateFormId = 'pengajuan-update-' . $item->id;
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3 text-xs font-semibold text-slate-700">
                                Minggu {{ $item->minggu }}
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $item->nama_item }}</p>
                            </td>
                            <td class="px-4 py-2.5">
                                <input type="text" name="satuan" @unless ($isGenerated) form="{{ $updateFormId }}" @endunless
                                       value="{{ $item->satuan }}" maxlength="50" placeholder="Satuan"
                                       aria-label="Satuan {{ $item->nama_item }}"
                                       @disabled($isGenerated)
                                       class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                            </td>
                            <td class="px-4 py-2.5">
                                <input type="number" name="jumlah" @unless ($isGenerated) form="{{ $updateFormId }}" @endunless
                                       value="{{ $item->jumlah }}" min="0" step="0.01"
                                       aria-label="Jumlah {{ $item->nama_item }}"
                                       @disabled($isGenerated)
                                       class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                            </td>
                            <td class="px-4 py-2.5">
                                <input type="number" name="nominal" @unless ($isGenerated) form="{{ $updateFormId }}" @endunless
                                       value="{{ (float) $item->nominal }}" min="0" step="1"
                                       aria-label="Nominal {{ $item->nama_item }}"
                                       @disabled($isGenerated)
                                       class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-blue-500 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                            </td>
                            <td class="px-3 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    @if (! $isGenerated)
                                        <form id="{{ $updateFormId }}" method="POST" action="{{ route('pengajuan.update', $item->id) }}" class="hidden">
                                            @csrf
                                            @method('PATCH')
                                            @if ($minggu !== null)
                                                <input type="hidden" name="active_minggu" value="{{ $minggu }}">
                                            @endif
                                        </form>
                                        <button type="submit" form="{{ $updateFormId }}"
                                                class="rounded-lg border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-50">
                                            Simpan
                                        </button>
                                        <form method="POST" action="{{ route('pengajuan.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus item {{ $item->nama_item }}?');">
                                            @csrf
                                            @method('DELETE')
                                            @if ($minggu !== null)
                                                <input type="hidden" name="active_minggu" value="{{ $minggu }}">
                                            @endif
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Terkunci</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $minggu !== null ? "Belum ada item untuk Minggu {$minggu}" : 'Belum ada item di pengajuan ini' }}
                                </p>
                                @if (! $isGenerated)
                                    <p class="mt-1 text-xs text-slate-500">Tambahkan item yang ingin diajukan melalui formulir di atas.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
