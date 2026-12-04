<form method="POST" action="{{ $formAction }}" class="max-w-3xl space-y-6">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="kode_layanan" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Kode Layanan <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="kode_layanan" name="kode_layanan"
                       value="{{ old('kode_layanan', $layanan?->kode_layanan) }}"
                       required maxlength="50"
                       @if ($inUse) readonly @endif
                       placeholder="Contoh: UL-30"
                       class="w-full rounded-xl border px-3.5 py-2.5 font-mono text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $inUse ? 'bg-slate-100 text-slate-500' : 'bg-white' }} @error('kode_layanan') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                @if ($inUse)
                    <p class="mt-1.5 text-xs text-amber-600">Kode layanan dikunci karena sudah dipakai pelanggan.</p>
                @endif
                @error('kode_layanan')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori_produk" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Kategori Produk <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="kategori_produk" name="kategori_produk"
                       value="{{ old('kategori_produk', $layanan?->kategori_produk) }}"
                       required maxlength="100"
                       placeholder="Contoh: UrbanLite"
                       class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('kategori_produk') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                @error('kategori_produk')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="nama_layanan" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Nama Layanan <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_layanan" name="nama_layanan"
                       value="{{ old('nama_layanan', $layanan?->nama_layanan) }}"
                       required maxlength="150"
                       placeholder="Contoh: UrbanLite 30 Mbps"
                       class="w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('nama_layanan') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                @error('nama_layanan')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="harga_total" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Harga Total (Rp) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-500">Rp</span>
                    <input type="number" id="harga_total" name="harga_total"
                           value="{{ old('harga_total', $layanan ? (float) $layanan->harga_total : '') }}"
                           required min="0" step="1"
                           placeholder="Contoh: 250000"
                           class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('harga_total') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                </div>
                <p class="mt-1.5 text-xs text-slate-500">DPP dan PPN (11%) akan dihitung otomatis saat Harga Total diisi.</p>
                @error('harga_total')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="dpp" class="mb-1.5 block text-sm font-medium text-slate-700">DPP (Rp)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-500">Rp</span>
                    <input type="number" id="dpp" name="dpp"
                           value="{{ old('dpp', $layanan ? (float) $layanan->dpp : '') }}"
                           min="0" step="0.01"
                           class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('dpp') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                </div>
                @error('dpp')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ppn" class="mb-1.5 block text-sm font-medium text-slate-700">PPN (Rp)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-500">Rp</span>
                    <input type="number" id="ppn" name="ppn"
                           value="{{ old('ppn', $layanan ? (float) $layanan->ppn : '') }}"
                           min="0" step="0.01"
                           class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-800 focus:outline-none focus:ring-2 @error('ppn') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-200 @enderror">
                </div>
                @error('ppn')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-5">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                {{ $submitLabel }}
            </button>
            <a href="{{ route('data-layanan.index') }}"
               class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </section>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const totalInput = document.getElementById('harga_total');
            const dppInput = document.getElementById('dpp');
            const ppnInput = document.getElementById('ppn');

            if (totalInput && dppInput && ppnInput) {
                totalInput.addEventListener('input', function () {
                    const raw = totalInput.value.trim();
                    if (raw === '' || Number.isNaN(Number(raw))) {
                        return;
                    }
                    const total = Math.round(Number(raw));
                    const dpp = Math.round(total / 1.11);
                    dppInput.value = dpp;
                    ppnInput.value = total - dpp;
                });
            }
        });
    </script>
@endpush
