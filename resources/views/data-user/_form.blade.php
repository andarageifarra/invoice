@php
    $wizard = $wizard ?? false;
    // Kelas bersama supaya seluruh input konsisten.
    $inputBase = 'w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputOk = 'border-slate-200 hover:border-slate-300 focus:border-blue-600 focus:ring-blue-600/20';
    $inputErr = 'border-rose-400 focus:border-rose-500 focus:ring-rose-200';
    $field = fn (string $name) => $inputBase.' '.($errors->has($name) ? $inputErr : $inputOk);
    $labelClass = 'mb-1.5 block text-sm font-medium text-slate-700';
    $itemLabel = 'mb-1 block text-xs font-medium text-slate-600';
    $itemInput = 'w-full rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20';
    $cardClass = 'overflow-hidden rounded-xl border border-slate-200 bg-white';
    $cardHeader = 'flex items-center gap-3 border-b border-slate-200 px-5 py-4';
    $cardIcon = 'flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600';
@endphp

<form id="data-user-form" method="POST" action="{{ $formAction }}" @if ($wizard) novalidate @endif class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    @if ($wizard)
        <div class="lg:col-span-3">
            <ol class="flex flex-wrap items-center gap-3 text-sm">
                <li data-step-indicator="1" class="flex items-center gap-2">
                    <span class="step-badge flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">1</span>
                    <span class="step-label font-medium text-slate-900">Informasi Pelanggan</span>
                </li>
                <li aria-hidden="true" class="h-px w-6 bg-slate-200"></li>
                <li data-step-indicator="2" class="flex items-center gap-2">
                    <span class="step-badge flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-500">2</span>
                    <span class="step-label font-medium text-slate-400">Paket Layanan</span>
                </li>
            </ol>
        </div>
    @endif

    <div class="space-y-6 lg:col-span-2">

        <p class="text-sm text-slate-500">
            Tanda <span class="font-semibold text-rose-600">*</span> berarti wajib diisi.
        </p>

        {{-- ================= INFORMASI PELANGGAN ================= --}}
        <section class="{{ $cardClass }}" @if ($wizard) data-wizard-step="1" @endif>
            <div class="{{ $cardHeader }}">
                <span class="{{ $cardIcon }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
                <h2 class="text-base font-semibold text-slate-900">Informasi Pelanggan</h2>
            </div>

            @php
                $areaTerpilih = old('proyeksi_area', $user?->proyeksi_area ?? (in_array($user?->alamat, ['Celeste', 'Cijambe', 'Retail'], true) ? $user->alamat : null));
                $butuhBlok = in_array($areaTerpilih, ['Cijambe', 'Celeste'], true);
                $isRetail = $areaTerpilih === 'Retail';
                $alamatRetailValue = old('alamat', $isRetail ? ($user?->alamat === 'Retail' ? '' : $user?->alamat) : '');
            @endphp

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <label for="nama_pelanggan" class="{{ $labelClass }}">
                        Nama <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', $user?->nama_pelanggan) }}" required maxlength="150"
                           placeholder="Contoh: Budi Santoso"
                           class="{{ $field('nama_pelanggan') }}">
                    @error('nama_pelanggan')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="proyeksi_area" class="{{ $labelClass }}">
                        Area <span class="text-rose-600">*</span>
                    </label>
                    <select id="proyeksi_area" name="proyeksi_area" required
                            class="{{ $field('proyeksi_area') }}">
                        <option value="" disabled @selected($areaTerpilih === null || $areaTerpilih === '')>Pilih area...</option>
                        @foreach (['Cijambe', 'Retail', 'Celeste'] as $areaOption)
                            <option value="{{ $areaOption }}" @selected($areaTerpilih === $areaOption)>{{ $areaOption }}</option>
                        @endforeach
                    </select>
                    @error('proyeksi_area')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="alamat-manual-wrapper" class="sm:col-span-2 {{ $isRetail ? '' : 'hidden' }}">
                    <label for="alamat" class="{{ $labelClass }}">
                        Alamat Lengkap <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="alamat" name="alamat" rows="2" maxlength="255"
                              @if ($isRetail) required @else disabled @endif
                              placeholder="Contoh: Jl. Soekarno Hatta No. 123, Kel. Cisaranten, Bandung"
                              class="{{ $field('alamat') }}">{{ $alamatRetailValue }}</textarea>
                    @error('alamat')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="blok-field-wrapper" class="{{ $isRetail ? 'hidden' : '' }}">
                    <label for="blok" class="{{ $labelClass }}">
                        Blok <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="blok" name="blok" value="{{ old('blok', $user?->blok) }}" @if ($butuhBlok) required @endif @if ($isRetail) disabled @endif maxlength="50"
                           placeholder="Contoh: O-14"
                           class="{{ $field('blok') }}">
                    @error('blok')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="id_user" class="{{ $labelClass }}">
                        ID_PLG <span class="font-normal text-slate-500">(ID User)</span> <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="id_user" name="id_user" value="{{ old('id_user', $user?->id_user ?? $suggestedId) }}" required maxlength="50"
                           placeholder="2026/DPI/12/0001"
                           class="{{ $field('id_user') }} font-mono">
                    <p class="mt-1.5 text-xs text-slate-500">
                        Format: <span class="font-mono">Tahun/DPI/Bulan/Nomor Urut</span>, contoh <span class="font-mono">{{ $suggestedId }}</span>.
                    </p>
                    @error('id_user')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_kontak" class="{{ $labelClass }}">
                        No Kontak <span class="font-normal text-slate-500">(WhatsApp)</span> <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="no_kontak" name="no_kontak" value="{{ old('no_kontak', $user?->no_kontak) }}" required maxlength="25"
                           placeholder="0812xxxxxxx"
                           class="{{ $field('no_kontak') }}">
                    @error('no_kontak')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="{{ $labelClass }}">
                        Email <span class="font-normal text-slate-500">(opsional)</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" maxlength="150"
                           placeholder="nama@email.com"
                           class="{{ $field('email') }}">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status_user" class="{{ $labelClass }}">
                        Status User <span class="text-rose-600">*</span>
                    </label>
                    <select id="status_user" name="status_user" required
                            class="{{ $field('status_user') }}">
                        <option value="aktif" @selected(old('status_user', $user?->status_user ?? 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status_user', $user?->status_user) === 'nonaktif')>Nonaktif</option>
                    </select>
                    @error('status_user')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- ================= PAKET LAYANAN & TAGIHAN ================= --}}
        <section class="{{ $cardClass }}{{ $wizard ? ' hidden' : '' }}" @if ($wizard) data-wizard-step="2" @endif>
            <div class="{{ $cardHeader }}">
                <span class="{{ $cardIcon }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25A2.25 2.25 0 0 1 6.75 3h7.5l5.25 5.25v10.5A2.25 2.25 0 0 1 17.25 21Z" />
                    </svg>
                </span>
                <h2 class="text-base font-semibold text-slate-900">Paket Layanan &amp; Tagihan</h2>
            </div>

            @php
                $layananTerpilih = old('kategori_layanan', $user?->kategori_layanan ?? $user?->layanan?->kategori_produk);
                $kecepatanTerpilih = old('kecepatan', $user?->kecepatan ?? ($user?->layanan ? trim(str_ireplace($user->layanan->kategori_produk, '', $user->layanan->nama_layanan)) : ''));
                $speedSuggestions = collect(['10 Mbps', '15 Mbps', '20 Mbps', '30 Mbps', '50 Mbps', '100 Mbps', '200 Mbps'])
                    ->merge($layanan->map(fn ($p) => trim(str_ireplace($p->kategori_produk, '', $p->nama_layanan))))
                    ->filter()
                    ->unique()
                    ->values();

                $initialItems = old('items');
                if (! is_array($initialItems) || $initialItems === []) {
                    if ($user) {
                        $initialItems = $user->resolvedItems();
                    } else {
                        $initialItems = [[
                            'kategori_layanan' => $layananTerpilih ?? '',
                            'kecepatan' => $kecepatanTerpilih ?? '',
                            'kuantiti' => 1,
                            'harga_satuan' => '',
                        ]];
                    }
                }
            @endphp

            <datalist id="kecepatan-suggestions">
                @foreach ($speedSuggestions as $speed)
                    <option value="{{ $speed }}"></option>
                @endforeach
            </datalist>

            <div class="p-5 sm:p-6">
                {{-- Daftar layanan --}}
                <div class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Daftar Layanan &amp; Kuantiti</h3>
                            <p class="text-xs text-slate-500">Pelanggan dapat memesan lebih dari 1 layanan atau kuantiti lebih dari 1.</p>
                        </div>
                        <button type="button" id="add-service-item-btn"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            <span>+</span> Tambah Layanan
                        </button>
                    </div>

                    <div id="service-items-container" class="space-y-3">
                        @foreach ($initialItems as $index => $item)
                            @php
                                $itemKategori = $item['kategori_layanan'] ?? '';
                                $itemKecepatan = $item['kecepatan'] ?? '';
                                $itemKuantiti = (int) ($item['kuantiti'] ?? 1);
                                $itemHargaSatuan = $item['harga_satuan'] ?? '';
                                $itemSubtotal = is_numeric($itemHargaSatuan) ? $itemKuantiti * (float) $itemHargaSatuan : 0;
                            @endphp
                            <div class="service-item-row rounded-xl border border-slate-200 bg-white p-3.5" data-item-index="{{ $index }}">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                                    <div class="sm:col-span-3">
                                        <label class="{{ $itemLabel }}">Layanan <span class="text-rose-600">*</span></label>
                                        <select name="items[{{ $index }}][kategori_layanan]" required
                                                class="item-kategori {{ $itemInput }}">
                                            <option value="" disabled @selected($itemKategori === '')>Pilih...</option>
                                            @foreach ($serviceOptions as $serviceOption)
                                                <option value="{{ $serviceOption }}" @selected($itemKategori === $serviceOption)>{{ $serviceOption }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="{{ $itemLabel }}">Kecepatan <span class="text-rose-600">*</span></label>
                                        <input type="text" name="items[{{ $index }}][kecepatan]" list="kecepatan-suggestions"
                                               value="{{ $itemKecepatan }}" required maxlength="50" placeholder="15 Mbps"
                                               class="item-kecepatan {{ $itemInput }}">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="{{ $itemLabel }}">Kuantiti <span class="text-rose-600">*</span></label>
                                        <input type="number" name="items[{{ $index }}][kuantiti]"
                                               value="{{ $itemKuantiti }}" required min="1" step="1"
                                               class="item-kuantiti {{ $itemInput }}">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="{{ $itemLabel }}">Harga Satuan <span class="text-rose-600">*</span></label>
                                        <input type="number" name="items[{{ $index }}][harga_satuan]"
                                               value="{{ $itemHargaSatuan !== '' ? (float) $itemHargaSatuan : '' }}" required min="0" step="0.01" placeholder="200000"
                                               class="item-harga {{ $itemInput }}">
                                    </div>
                                    <div class="flex items-end justify-between sm:col-span-1 sm:justify-end">
                                        <button type="button" class="remove-service-item-btn rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-sm font-semibold leading-none text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" title="Hapus baris">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                                <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-xs text-slate-500">
                                    <span class="item-summary-label">{{ trim($itemKategori.' '.$itemKecepatan) ?: 'Layanan baru' }}</span>
                                    <span class="item-subtotal font-semibold text-slate-900">Rp {{ number_format((float) $itemSubtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @error('items')
                        <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                    @error('items.*')
                        <p class="mt-2 text-xs font-medium text-rose-600">Periksa kembali input layanan, kecepatan, kuantiti, atau harga satuan.</p>
                    @enderror
                </div>

                {{-- Rincian tagihan --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="harga_sat" class="{{ $labelClass }}">
                            Harga Set <span class="font-normal text-slate-500">(Sub Total Layanan)</span> <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-medium text-slate-500">Rp</span>
                            <input type="number" id="harga_sat" name="harga_sat" value="{{ old('harga_sat', $user?->harga_sat !== null ? (float) $user->harga_sat : '') }}" required min="0" step="0.01" readonly
                                   placeholder="Otomatis dari total daftar layanan"
                                   class="{{ $field('harga_sat') }} !bg-slate-50 pl-10">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Otomatis dari total daftar layanan.</p>
                        @error('harga_sat')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ppn" class="{{ $labelClass }}">
                            PPN <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-medium text-slate-500">Rp</span>
                            <input type="number" id="ppn" name="ppn" value="{{ old('ppn', $user?->ppn !== null ? (float) $user->ppn : '') }}" required min="0" step="0.01"
                                   placeholder="Contoh: 22000"
                                   class="{{ $field('ppn') }} pl-10">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Isi manual.</p>
                        @error('ppn')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nilai" class="{{ $labelClass }}">
                            Nilai <span class="font-normal text-slate-500">(Harga Final = Harga Set + PPN)</span> <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-medium text-slate-500">Rp</span>
                            <input type="number" id="nilai" name="nilai" value="{{ old('nilai', $user?->nilai !== null ? (float) $user->nilai : '') }}" required min="0" step="0.01"
                                   placeholder="Otomatis dari Harga Set + PPN"
                                   class="{{ $field('nilai') }} !bg-blue-50 pl-10 font-semibold text-blue-700 focus:!bg-white">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Otomatis dari Harga Set + PPN dan membentuk Terbilang.</p>
                        @error('nilai')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_tagihan" class="{{ $labelClass }}">
                            No Tagihan <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="no_tagihan" name="no_tagihan" value="{{ old('no_tagihan', $user?->no_tagihan ?? $suggestedNoTagihan) }}" required maxlength="50"
                               placeholder="INV/2026/12/0001"
                               class="{{ $field('no_tagihan') }} font-mono">
                        @error('no_tagihan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tgl_tagihan" class="{{ $labelClass }}">
                            Tgl Tagihan <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" id="tgl_tagihan" name="tgl_tagihan" value="{{ old('tgl_tagihan', $user?->tgl_tagihan?->format('Y-m-d') ?? $defaultTglTagihan) }}" required
                               class="{{ $field('tgl_tagihan') }}">
                        @error('tgl_tagihan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tgl_jatuh_tempo" class="{{ $labelClass }}">
                            Tgl Jatuh Tempo <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" id="tgl_jatuh_tempo" name="tgl_jatuh_tempo" value="{{ old('tgl_jatuh_tempo', $user?->tgl_jatuh_tempo?->format('Y-m-d') ?? $defaultJatuhTempo) }}" required
                               class="{{ $field('tgl_jatuh_tempo') }}">
                        @error('tgl_jatuh_tempo')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="deskripsi_layanan" class="{{ $labelClass }}">
                            Deskripsi Layanan <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="deskripsi_layanan" name="deskripsi_layanan" value="{{ old('deskripsi_layanan', $user?->deskripsi_layanan) }}" required maxlength="255"
                               placeholder="Terisi otomatis dari Layanan + Kecepatan"
                               class="{{ $field('deskripsi_layanan') }}">
                        @error('deskripsi_layanan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="terbilang" class="{{ $labelClass }}">
                            Terbilang
                        </label>
                        <input type="text" id="terbilang" name="terbilang" value="{{ old('terbilang', $user?->terbilang) }}" maxlength="255"
                               placeholder="Terisi otomatis dari Nilai (Harga Final)"
                               class="{{ $field('terbilang') }} !bg-slate-50 focus:!bg-white">
                        <p class="mt-1.5 text-xs text-slate-500">Dibuat otomatis dari Nilai (Harga Final) dan tetap dapat disesuaikan.</p>
                        @error('terbilang')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </section>

        @if ($wizard)
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <button type="button" id="wizard-prev"
                        class="hidden rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali
                    </span>
                </button>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ $cancelRoute }}"
                       class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900">
                        Batal
                    </a>
                    <button type="button" id="wizard-next"
                            class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        <span class="inline-flex items-center gap-2">
                            Lanjut
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </button>
                    <button type="submit" id="wizard-submit"
                            class="hidden rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $submitLabel }}
                        </span>
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- ================= SIDEBAR ================= --}}
    <aside class="lg:col-span-1">
        <div class="sticky top-28 space-y-4">
            <div class="{{ $cardClass }}">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-slate-900">Ringkasan Tagihan</h3>
                </div>

                <div class="p-5">
                    <p class="text-xs text-slate-500">Perkiraan harga yang akan ditagihkan setiap bulan.</p>

                    <div class="mt-4 rounded-xl border border-slate-200 border-l-4 border-l-blue-600 bg-slate-50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nilai (Harga Final)</p>
                        <p id="harga-berlaku" class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Rp 0</p>
                        <p id="harga-berlaku-label" class="mt-1 text-xs text-slate-500">Belum ada layanan dipilih</p>
                    </div>

                    <div class="mt-4 space-y-2 text-xs text-slate-600">
                        <p class="flex items-start gap-2">
                            <span class="mt-0.5 text-blue-600">&#8226;</span>
                            Pilih layanan dan ketik kecepatan secara manual.
                        </p>
                        <p class="flex items-start gap-2">
                            <span class="mt-0.5 text-blue-600">&#8226;</span>
                            Masukkan Harga Set dan PPN secara manual; Nilai (Harga Final) dan Terbilang dihitung otomatis.
                        </p>
                    </div>
                </div>
            </div>

            @if (! $wizard)
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        {{ $submitLabel }}
                    </button>
                    <a href="{{ $cancelRoute }}"
                       class="mt-2 flex w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        Batal
                    </a>
                </div>
            @endif
        </div>
    </aside>
</form>

@push('scripts')
    <template id="service-item-template">
        <div class="service-item-row rounded-xl border border-slate-200 bg-white p-3.5" data-item-index="__INDEX__">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-3">
                    <label class="{{ $itemLabel }}">Layanan <span class="text-rose-600">*</span></label>
                    <select name="items[__INDEX__][kategori_layanan]" required
                            class="item-kategori {{ $itemInput }}">
                        <option value="" disabled selected>Pilih...</option>
                        @foreach ($serviceOptions as $serviceOption)
                            <option value="{{ $serviceOption }}">{{ $serviceOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="{{ $itemLabel }}">Kecepatan <span class="text-rose-600">*</span></label>
                    <input type="text" name="items[__INDEX__][kecepatan]" list="kecepatan-suggestions"
                           required maxlength="50" placeholder="15 Mbps"
                           class="item-kecepatan {{ $itemInput }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $itemLabel }}">Kuantiti <span class="text-rose-600">*</span></label>
                    <input type="number" name="items[__INDEX__][kuantiti]" value="1" required min="1" step="1"
                           class="item-kuantiti {{ $itemInput }}">
                </div>
                <div class="sm:col-span-3">
                    <label class="{{ $itemLabel }}">Harga Satuan <span class="text-rose-600">*</span></label>
                    <input type="number" name="items[__INDEX__][harga_satuan]" required min="0" step="0.01" placeholder="200000"
                           class="item-harga {{ $itemInput }}">
                </div>
                <div class="flex items-end justify-between sm:col-span-1 sm:justify-end">
                    <button type="button" class="remove-service-item-btn rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-sm font-semibold leading-none text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" title="Hapus baris">
                        &times;
                    </button>
                </div>
            </div>
            <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-xs text-slate-500">
                <span class="item-summary-label">Layanan baru</span>
                <span class="item-subtotal font-semibold text-slate-900">Rp 0</span>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const areaSelect = document.getElementById('proyeksi_area');
            const alamatManualWrapper = document.getElementById('alamat-manual-wrapper');
            const alamatInput = document.getElementById('alamat');
            const blokWrapper = document.getElementById('blok-field-wrapper');
            const blokInput = document.getElementById('blok');
            const itemsContainer = document.getElementById('service-items-container');
            const addItemBtn = document.getElementById('add-service-item-btn');
            const itemTemplate = document.getElementById('service-item-template');
            const deskripsiInput = document.getElementById('deskripsi_layanan');
            const nilaiInput = document.getElementById('nilai');
            const ppnInput = document.getElementById('ppn');
            const hargaSatInput = document.getElementById('harga_sat');
            const terbilangInput = document.getElementById('terbilang');

            const berlaku = document.getElementById('harga-berlaku');
            const berlakuLabel = document.getElementById('harga-berlaku-label');

            let nextItemIndex = itemsContainer ? itemsContainer.querySelectorAll('.service-item-row').length : 0;

            const rupiah = (value) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(Number(value) || 0);

            function angkaKeKata(nilai) {
                let angka = Math.floor(Math.abs(Number(nilai) || 0));

                if (angka === 0) {
                    return 'nol rupiah';
                }

                const satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

                function convert(n) {
                    if (n < 12) return satuan[n];
                    if (n < 20) return convert(n - 10) + ' belas';
                    if (n < 100) return convert(Math.floor(n / 10)) + ' puluh ' + convert(n % 10);
                    if (n < 200) return 'seratus ' + convert(n - 100);
                    if (n < 1000) return convert(Math.floor(n / 100)) + ' ratus ' + convert(n % 100);
                    if (n < 2000) return 'seribu ' + convert(n - 1000);
                    if (n < 1000000) return convert(Math.floor(n / 1000)) + ' ribu ' + convert(n % 1000);
                    if (n < 1000000000) return convert(Math.floor(n / 1000000)) + ' juta ' + convert(n % 1000000);
                    if (n < 1000000000000) return convert(Math.floor(n / 1000000000)) + ' miliar ' + convert(n % 1000000000);

                    return convert(Math.floor(n / 1000000000000)) + ' triliun ' + convert(n % 1000000000000);
                }

                return convert(angka).replace(/\s+/g, ' ').trim() + ' rupiah';
            }

            function updateTerbilang() {
                if (!terbilangInput || !nilaiInput) {
                    return;
                }

                const nilai = Number(nilaiInput.value || 0);
                terbilangInput.value = angkaKeKata(nilai);
            }

            function formatKecepatan(raw) {
                const trimmed = (raw || '').trim();
                if (trimmed === '') {
                    return '';
                }
                if (/^\d+(?:[.,]\d+)?$/.test(trimmed)) {
                    return trimmed + ' Mbps';
                }
                return trimmed;
            }

            function syncItemsAndTotals() {
                if (!itemsContainer) {
                    return;
                }

                const rows = Array.from(itemsContainer.querySelectorAll('.service-item-row'));
                let subtotal = 0;
                let hasAnyHarga = false;
                const labels = [];

                rows.forEach((row) => {
                    const kategoriEl = row.querySelector('.item-kategori');
                    const speedEl = row.querySelector('.item-kecepatan');
                    const qtyEl = row.querySelector('.item-kuantiti');
                    const hargaEl = row.querySelector('.item-harga');
                    const summaryEl = row.querySelector('.item-summary-label');
                    const subtotalEl = row.querySelector('.item-subtotal');
                    const removeBtn = row.querySelector('.remove-service-item-btn');

                    if (removeBtn) {
                        removeBtn.disabled = rows.length <= 1;
                        removeBtn.classList.toggle('opacity-40', rows.length <= 1);
                        removeBtn.classList.toggle('cursor-not-allowed', rows.length <= 1);
                    }

                    const kategori = kategoriEl ? kategoriEl.value : '';
                    const speed = formatKecepatan(speedEl ? speedEl.value : '');
                    const qty = Math.max(1, parseInt(qtyEl ? qtyEl.value : '1', 10) || 1);
                    const hargaRaw = hargaEl ? hargaEl.value.trim() : '';
                    const harga = hargaRaw !== '' && !Number.isNaN(Number(hargaRaw)) ? Math.max(0, Number(hargaRaw)) : 0;

                    if (hargaRaw !== '') {
                        hasAnyHarga = true;
                    }

                    const rowTotal = Math.round(qty * harga * 100) / 100;
                    subtotal += rowTotal;

                    const baseLabel = [kategori, speed].filter(Boolean).join(' ');
                    const displayLabel = baseLabel !== ''
                        ? (qty > 1 ? `${baseLabel} (${qty}x)` : baseLabel)
                        : 'Layanan baru';

                    if (baseLabel !== '') {
                        labels.push(displayLabel);
                    }

                    if (summaryEl) {
                        summaryEl.textContent = displayLabel;
                    }
                    if (subtotalEl) {
                        subtotalEl.textContent = rupiah(rowTotal);
                    }
                });

                const summaryText = labels.join(', ');

                if (deskripsiInput && summaryText !== '') {
                    deskripsiInput.value = summaryText;
                }

                if (hargaSatInput) {
                    hargaSatInput.value = hasAnyHarga ? Math.round(subtotal * 100) / 100 : '';
                }

                syncNilaiDariHargaSetDanPpn(summaryText);
            }

            function syncNilaiDariHargaSetDanPpn(customLabel) {
                if (!hargaSatInput || !ppnInput || !nilaiInput) {
                    return;
                }

                const hargaRaw = hargaSatInput.value.trim();
                const ppnRaw = ppnInput.value.trim();

                if (hargaRaw === '' && ppnRaw === '') {
                    nilaiInput.value = '';
                    if (terbilangInput) terbilangInput.value = '';
                } else {
                    const hargaSet = Number(hargaRaw || 0);
                    const ppn = Number(ppnRaw || 0);

                    if (!Number.isNaN(hargaSet) && !Number.isNaN(ppn)) {
                        nilaiInput.value = Math.round((hargaSet + ppn) * 100) / 100;
                        updateTerbilang();
                    }
                }

                const totalRaw = nilaiInput.value.trim();
                const total = totalRaw !== '' && !Number.isNaN(Number(totalRaw)) ? Number(totalRaw) : 0;

                if (berlaku) {
                    berlaku.textContent = rupiah(total);
                }

                if (berlakuLabel) {
                    const labelText = typeof customLabel === 'string' && customLabel !== ''
                        ? customLabel
                        : (deskripsiInput && deskripsiInput.value.trim() !== '' ? deskripsiInput.value.trim() : 'Belum ada layanan dipilih');
                    berlakuLabel.textContent = labelText;
                }
            }

            const areaDefaultService = {
                Cijambe: 'UrbanLite',
                Celeste: 'Celeste-Net',
            };

            function applyAreaRules(isUserChange) {
                if (!areaSelect) {
                    return;
                }

                const area = areaSelect.value;
                const isRetail = area === 'Retail';
                const requiresBlok = area === 'Cijambe' || area === 'Celeste';

                if (blokWrapper && blokInput) {
                    blokWrapper.classList.toggle('hidden', isRetail);
                    blokInput.required = requiresBlok;
                    blokInput.disabled = isRetail;
                }

                if (alamatManualWrapper && alamatInput) {
                    alamatManualWrapper.classList.toggle('hidden', !isRetail);
                    alamatInput.required = isRetail;
                    alamatInput.disabled = !isRetail;
                }

                const defaultService = areaDefaultService[area] || null;
                const firstKategori = itemsContainer ? itemsContainer.querySelector('.service-item-row .item-kategori') : null;
                if (firstKategori && defaultService && (isUserChange || firstKategori.value === '')) {
                    firstKategori.value = defaultService;
                }

                syncItemsAndTotals();
            }

            if (addItemBtn && itemsContainer && itemTemplate) {
                addItemBtn.addEventListener('click', function () {
                    const html = itemTemplate.innerHTML.replace(/__INDEX__/g, String(nextItemIndex++));
                    itemsContainer.insertAdjacentHTML('beforeend', html);
                    syncItemsAndTotals();
                });

                itemsContainer.addEventListener('click', function (event) {
                    const removeBtn = event.target.closest('.remove-service-item-btn');
                    if (!removeBtn) {
                        return;
                    }

                    const rows = itemsContainer.querySelectorAll('.service-item-row');
                    if (rows.length <= 1) {
                        return;
                    }

                    removeBtn.closest('.service-item-row')?.remove();
                    syncItemsAndTotals();
                });

                itemsContainer.addEventListener('input', syncItemsAndTotals);
                itemsContainer.addEventListener('change', syncItemsAndTotals);
            }

            if (areaSelect) {
                areaSelect.addEventListener('change', function () {
                    applyAreaRules(true);
                });
            }

            if (ppnInput) {
                ppnInput.addEventListener('input', function () {
                    syncNilaiDariHargaSetDanPpn();
                });
            }

            if (nilaiInput) {
                nilaiInput.addEventListener('input', function () {
                    updateTerbilang();
                    const totalRaw = nilaiInput.value.trim();
                    const total = totalRaw !== '' && !Number.isNaN(Number(totalRaw)) ? Number(totalRaw) : 0;
                    if (berlaku) {
                        berlaku.textContent = rupiah(total);
                    }
                });
            }

            applyAreaRules(false);

            if (terbilangInput && terbilangInput.value.trim() === '' && nilaiInput && nilaiInput.value !== '') {
                updateTerbilang();
            }
        });
    </script>

    @if ($wizard)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('data-user-form');
                if (!form) {
                    return;
                }

                const steps = Array.from(form.querySelectorAll('[data-wizard-step]'));
                if (steps.length === 0) {
                    return;
                }

                const indicators = Array.from(form.querySelectorAll('[data-step-indicator]'));
                const prevBtn = document.getElementById('wizard-prev');
                const nextBtn = document.getElementById('wizard-next');
                const submitBtn = document.getElementById('wizard-submit');
                const total = steps.length;
                let current = 1;

                const stepEl = (n) => steps.find((el) => Number(el.dataset.wizardStep) === n);

                const firstInvalid = (container) => {
                    if (!container) {
                        return null;
                    }

                    const fields = container.querySelectorAll('input, select, textarea');
                    for (const field of fields) {
                        if (field.disabled || field.type === 'hidden') {
                            continue;
                        }
                        if (!field.checkValidity()) {
                            return field;
                        }
                    }

                    return null;
                };

                const paint = () => {
                    steps.forEach((el) => {
                        el.classList.toggle('hidden', Number(el.dataset.wizardStep) !== current);
                    });

                    indicators.forEach((el) => {
                        const n = Number(el.dataset.stepIndicator);
                        const badge = el.querySelector('.step-badge');
                        const label = el.querySelector('.step-label');
                        const active = n === current;
                        const done = n < current;

                        if (badge) {
                            badge.classList.toggle('bg-blue-600', active || done);
                            badge.classList.toggle('text-white', active || done);
                            badge.classList.toggle('bg-slate-100', !(active || done));
                            badge.classList.toggle('text-slate-500', !(active || done));
                        }
                        if (label) {
                            label.classList.toggle('text-slate-900', active);
                            label.classList.toggle('text-slate-400', !active);
                        }
                    });

                    prevBtn.classList.toggle('hidden', current === 1);
                    nextBtn.classList.toggle('hidden', current === total);
                    submitBtn.classList.toggle('hidden', current !== total);
                };

                nextBtn.addEventListener('click', function () {
                    const invalid = firstInvalid(stepEl(current));
                    if (invalid) {
                        invalid.reportValidity();
                        invalid.focus();
                        return;
                    }

                    if (current < total) {
                        current += 1;
                        paint();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });

                prevBtn.addEventListener('click', function () {
                    if (current > 1) {
                        current -= 1;
                        paint();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });

                form.addEventListener('submit', function (event) {
                    for (let i = 1; i <= total; i++) {
                        const invalid = firstInvalid(stepEl(i));
                        if (invalid) {
                            event.preventDefault();
                            current = i;
                            paint();
                            requestAnimationFrame(function () {
                                invalid.reportValidity();
                                invalid.focus();
                            });
                            return;
                        }
                    }
                });

                paint();
            });
        </script>
    @endif
@endpush