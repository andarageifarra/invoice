@extends('layouts.app')

@section('title', 'Tambah User Baru')

@section('content')
    <div class="mb-6 flex flex-col gap-2">
        <a href="{{ route('data-user.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Master Pelanggan
        </a>
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">Data User</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Tambah User Baru</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data pelanggan dan pilih paket layanan yang digunakan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Data belum dapat disimpan.</p>
            <p class="mt-0.5">Periksa kembali field yang ditandai di bawah ini.</p>
        </div>
    @endif

    @if ($layanan->isEmpty())
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada data paket layanan. Jalankan <code class="rounded bg-amber-100 px-1 py-0.5 font-mono text-xs">php artisan db:seed --class=DataLayananSeeder</code> terlebih dahulu.
        </div>
    @endif

    <form method="POST" action="{{ route('data-user.store') }}" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>
                    <h2 class="text-base font-semibold text-slate-900">Informasi Pelanggan</h2>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="id_user" class="mb-1.5 block text-sm font-medium text-slate-700">
                            ID User <span class="text-slate-400">(ID PLG)</span> <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="id_user" name="id_user" value="{{ old('id_user', $suggestedId) }}" required maxlength="50"
                               placeholder="2026/DPI/12/0001"
                               class="w-full rounded-xl border bg-white px-3.5 py-2.5 font-mono text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('id_user') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                        <p class="mt-1.5 text-xs text-slate-500">
                            Format otomatis: <span class="font-mono">Tahun/DPI/Bulan/Nomor Urut</span>, contoh <span class="font-mono">{{ $suggestedId }}</span>. Tetap dapat diedit manual.
                        </p>
                        @error('id_user')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="nama_pelanggan" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Nama Pelanggan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required maxlength="150"
                               placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('nama_pelanggan') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                        @error('nama_pelanggan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="proyeksi_area" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Proyeksi Area <span class="text-rose-500">*</span>
                        </label>
                        <select id="proyeksi_area" name="proyeksi_area" required
                                class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('proyeksi_area') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                            <option value="" disabled @selected(old('proyeksi_area') === null)>Pilih area...</option>
                            @foreach (['Celeste', 'Cijambe', 'Retail'] as $areaOption)
                                <option value="{{ $areaOption }}" @selected(old('proyeksi_area') === $areaOption)>{{ $areaOption }}</option>
                            @endforeach
                        </select>
                        @error('proyeksi_area')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_kontak" class="mb-1.5 block text-sm font-medium text-slate-700">
                            No Kontak <span class="text-slate-400">(WhatsApp)</span> <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="no_kontak" name="no_kontak" value="{{ old('no_kontak') }}" required maxlength="25"
                               placeholder="0812xxxxxxx"
                               class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('no_kontak') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                        @error('no_kontak')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="blok_alamat" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Blok &amp; Alamat <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="blok_alamat" name="blok_alamat" value="{{ old('blok_alamat') }}" required maxlength="255"
                               placeholder="Contoh: O-14 / Perumahan Cijambe"
                               class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('blok_alamat') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                        @error('blok_alamat')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25A2.25 2.25 0 0 1 6.75 3h7.5l5.25 5.25v10.5A2.25 2.25 0 0 1 17.25 21Z" />
                        </svg>
                    </span>
                    <h2 class="text-base font-semibold text-slate-900">Paket Layanan</h2>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="kode_layanan" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Layanan / Paket <span class="text-rose-500">*</span>
                        </label>
                        <select id="kode_layanan" name="kode_layanan" required
                                class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('kode_layanan') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                            <option value="" disabled @selected(old('kode_layanan') === null)>Pilih paket layanan...</option>
                            @foreach ($layanan->groupBy('kategori_produk') as $kategori => $items)
                                <optgroup label="{{ $kategori }}">
                                    @foreach ($items as $paket)
                                        <option value="{{ $paket->kode_layanan }}"
                                                data-nama="{{ $paket->nama_layanan }}"
                                                data-kategori="{{ $paket->kategori_produk }}"
                                                data-harga-total="{{ (float) $paket->harga_total }}"
                                                data-dpp="{{ (float) $paket->dpp }}"
                                                data-ppn="{{ (float) $paket->ppn }}"
                                                @selected(old('kode_layanan') === $paket->kode_layanan)>
                                            {{ $paket->nama_layanan }} &mdash; Rp {{ number_format((float) $paket->harga_total, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('kode_layanan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <div id="info-harga-card" class="hidden rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-500">Paket Dipilih</p>
                                    <p id="info-nama" class="mt-0.5 text-sm font-semibold text-slate-900"></p>
                                    <p id="info-kategori" class="text-xs text-slate-500"></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-500">Harga Total</p>
                                    <p id="info-harga" class="text-lg font-bold text-indigo-700"></p>
                                </div>
                            </div>
                            <dl class="mt-3 grid grid-cols-2 gap-3 border-t border-indigo-100 pt-3 text-sm">
                                <div>
                                    <dt class="text-xs text-slate-500">DPP</dt>
                                    <dd id="info-dpp" class="font-semibold text-slate-800"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">PPN</dt>
                                    <dd id="info-ppn" class="font-semibold text-slate-800"></dd>
                                </div>
                            </dl>
                        </div>
                        <div id="info-harga-empty" class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-500">
                            Pilih paket layanan untuk melihat rincian harga standar (Harga Total, DPP, dan PPN).
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="harga_khusus" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Harga Khusus (Rp) <span class="text-xs font-normal text-slate-400">(opsional)</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-500">Rp</span>
                            <input type="number" id="harga_khusus" name="harga_khusus" value="{{ old('harga_khusus') }}" min="0" step="1"
                                   placeholder="Biarkan kosong untuk harga standar"
                                   class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('harga_khusus') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">
                            Jika dikosongkan, tagihan akan mengikuti harga standar paket. Isi hanya jika pelanggan mendapat tarif khusus, misalnya <span class="font-medium">100000</span> untuk UrbanLite 15 Mbps.
                        </p>
                        @error('harga_khusus')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="status_user" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Status User <span class="text-rose-500">*</span>
                        </label>
                        <select id="status_user" name="status_user" required
                                class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('status_user') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                            <option value="aktif" @selected(old('status_user', 'aktif') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(old('status_user') === 'nonaktif')>Nonaktif</option>
                        </select>
                        @error('status_user')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-1">
            <div class="sticky top-24 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Ringkasan Tagihan</h3>
                    <p class="mt-1 text-xs text-slate-500">Perkiraan harga yang akan ditagihkan setiap bulan.</p>

                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Harga Berlaku</p>
                        <p id="harga-berlaku" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Rp 0</p>
                        <p id="harga-berlaku-label" class="mt-1 text-xs text-slate-500">Belum ada paket dipilih</p>
                    </div>

                    <div class="mt-4 space-y-2 text-xs text-slate-500">
                        <p class="flex items-start gap-2">
                            <span class="mt-0.5 text-indigo-500">&#8226;</span>
                            ID user disarankan otomatis, namun tetap dapat diubah sesuai kebutuhan.
                        </p>
                        <p class="flex items-start gap-2">
                            <span class="mt-0.5 text-indigo-500">&#8226;</span>
                            Harga khusus akan menggantikan harga standar paket jika diisi.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Simpan Data User
                    </button>
                    <a href="{{ route('data-user.index') }}"
                       class="mt-2 flex w-full items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </a>
                </div>
            </div>
        </aside>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('kode_layanan');
            const hargaInput = document.getElementById('harga_khusus');

            const card = document.getElementById('info-harga-card');
            const empty = document.getElementById('info-harga-empty');
            const fields = {
                nama: document.getElementById('info-nama'),
                kategori: document.getElementById('info-kategori'),
                harga: document.getElementById('info-harga'),
                dpp: document.getElementById('info-dpp'),
                ppn: document.getElementById('info-ppn'),
            };
            const berlaku = document.getElementById('harga-berlaku');
            const berlakuLabel = document.getElementById('harga-berlaku-label');

            const rupiah = (value) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(Number(value) || 0);

            const selectedOption = () => {
                if (!select || !select.value) {
                    return null;
                }

                return select.options[select.selectedIndex] || null;
            };

            function updateEffectivePrice() {
                const option = selectedOption();
                const standard = option ? Number(option.dataset.hargaTotal) : 0;
                const customRaw = hargaInput ? hargaInput.value.trim() : '';
                const hasCustom = customRaw !== '' && !Number.isNaN(Number(customRaw));

                berlaku.textContent = rupiah(hasCustom ? Number(customRaw) : standard);

                if (!option) {
                    berlakuLabel.textContent = 'Belum ada paket dipilih';
                } else if (hasCustom) {
                    berlakuLabel.textContent = 'Menggunakan harga khusus';
                } else {
                    berlakuLabel.textContent = 'Mengikuti harga standar paket';
                }
            }

            function updatePackageInfo() {
                const option = selectedOption();

                if (!option) {
                    card.classList.add('hidden');
                    empty.classList.remove('hidden');
                    updateEffectivePrice();
                    return;
                }

                fields.nama.textContent = option.dataset.nama || '-';
                fields.kategori.textContent = option.dataset.kategori || '-';
                fields.harga.textContent = rupiah(option.dataset.hargaTotal);
                fields.dpp.textContent = rupiah(option.dataset.dpp);
                fields.ppn.textContent = rupiah(option.dataset.ppn);

                card.classList.remove('hidden');
                empty.classList.add('hidden');

                updateEffectivePrice();
            }

            if (select) {
                select.addEventListener('change', updatePackageInfo);
            }

            if (hargaInput) {
                hargaInput.addEventListener('input', updateEffectivePrice);
            }

            updatePackageInfo();
        });
    </script>
@endpush
