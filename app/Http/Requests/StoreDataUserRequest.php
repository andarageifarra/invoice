<?php

namespace App\Http\Requests;

use App\Models\DataLayanan;
use App\Models\DataUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDataUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currentId = $this->route('id');

        $idUserRule = Rule::unique('data_user', 'id_user');
        $noTagihanRule = Rule::unique('data_user', 'no_tagihan');

        if ($currentId !== null && $currentId !== '') {
            $idUserRule->ignore($currentId, 'id_user');
            $noTagihanRule->ignore($currentId, 'id_user');
        }

        $proyeksiArea = $this->input('proyeksi_area');
        $serviceOptions = array_values(array_unique(array_merge(
            DataUser::SERVICE_OPTIONS,
            DataLayanan::query()->pluck('kategori_produk')->all(),
        )));

        return [
            'id_user' => ['required', 'string', 'max:50', $idUserRule],
            'kode_layanan' => ['nullable', 'string', 'max:50', 'exists:data_layanan,kode_layanan'],
            'kategori_layanan' => ['required', 'string', 'max:100', Rule::in($serviceOptions)],
            'kecepatan' => ['required', 'string', 'max:50'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'proyeksi_area' => ['required', 'in:Cijambe,Retail,Celeste'],
            'blok' => [Rule::requiredIf(fn () => DataUser::areaRequiresBlok($proyeksiArea)), 'nullable', 'string', 'max:50'],
            'alamat' => [Rule::requiredIf(fn () => $proyeksiArea === 'Retail'), 'nullable', 'string', 'max:255'],
            'no_kontak' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_tagihan' => ['required', 'string', 'max:50', $noTagihanRule],
            'tgl_tagihan' => ['required', 'date'],
            'tgl_jatuh_tempo' => ['required', 'date', 'after_or_equal:tgl_tagihan'],
            'deskripsi_layanan' => ['required', 'string', 'max:255'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.kategori_layanan' => ['required_with:items', 'string', 'max:100', Rule::in($serviceOptions)],
            'items.*.kecepatan' => ['required_with:items', 'string', 'max:50'],
            'items.*.kuantiti' => ['required_with:items', 'integer', 'min:1', 'max:9999'],
            'items.*.harga_satuan' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.deskripsi_layanan' => ['nullable', 'string', 'max:255'],
            'nilai' => ['nullable', 'numeric', 'min:0'],
            'ppn' => ['required', 'numeric', 'min:0'],
            'harga_sat' => ['required', 'numeric', 'min:0'],
            'terbilang' => ['nullable', 'string', 'max:255'],
            'harga_khusus' => ['nullable', 'numeric', 'min:0'],
            'status_user' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_user.required' => 'ID User wajib diisi.',
            'id_user.max' => 'ID User maksimal 50 karakter.',
            'id_user.unique' => 'ID User sudah terdaftar, gunakan nomor urut lain.',
            'kode_layanan.exists' => 'Paket layanan yang dipilih tidak valid.',
            'kategori_layanan.required' => 'Layanan wajib dipilih.',
            'kategori_layanan.in' => 'Layanan yang dipilih tidak valid.',
            'kecepatan.required' => 'Kecepatan wajib diisi.',
            'kecepatan.max' => 'Kecepatan maksimal 50 karakter.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 150 karakter.',
            'proyeksi_area.required' => 'Area wajib dipilih.',
            'proyeksi_area.in' => 'Area harus salah satu dari Cijambe, Retail, atau Celeste.',
            'blok.required' => 'Blok wajib diisi untuk area perumahan (Cijambe / Celeste).',
            'blok.max' => 'Blok maksimal 50 karakter.',
            'alamat.required' => 'Alamat wajib diisi untuk pelanggan Retail.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'no_kontak.required' => 'No kontak wajib diisi.',
            'no_kontak.max' => 'No kontak maksimal 25 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'no_tagihan.required' => 'No tagihan wajib diisi.',
            'no_tagihan.max' => 'No tagihan maksimal 50 karakter.',
            'no_tagihan.unique' => 'No tagihan sudah digunakan.',
            'tgl_tagihan.required' => 'Tanggal tagihan wajib diisi.',
            'tgl_tagihan.date' => 'Tanggal tagihan tidak valid.',
            'tgl_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
            'tgl_jatuh_tempo.date' => 'Tanggal jatuh tempo tidak valid.',
            'tgl_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal tagihan.',
            'deskripsi_layanan.required' => 'Deskripsi layanan wajib diisi.',
            'deskripsi_layanan.max' => 'Deskripsi layanan maksimal 255 karakter.',
            'items.min' => 'Minimal harus ada 1 layanan.',
            'items.*.kategori_layanan.required_with' => 'Layanan pada setiap baris wajib dipilih.',
            'items.*.kategori_layanan.in' => 'Layanan pada salah satu baris tidak valid.',
            'items.*.kecepatan.required_with' => 'Kecepatan pada setiap baris wajib diisi.',
            'items.*.kuantiti.required_with' => 'Kuantiti pada setiap baris wajib diisi.',
            'items.*.kuantiti.integer' => 'Kuantiti harus berupa bilangan bulat.',
            'items.*.kuantiti.min' => 'Kuantiti minimal 1.',
            'items.*.harga_satuan.required_with' => 'Harga satuan pada setiap baris wajib diisi.',
            'items.*.harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'items.*.harga_satuan.min' => 'Harga satuan tidak boleh negatif.',
            'nilai.numeric' => 'Nilai (Harga Final) harus berupa angka.',
            'nilai.min' => 'Nilai (Harga Final) tidak boleh negatif.',
            'ppn.required' => 'PPN wajib diisi.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN tidak boleh negatif.',
            'harga_sat.required' => 'Harga Set wajib diisi.',
            'harga_sat.numeric' => 'Harga Set harus berupa angka.',
            'harga_sat.min' => 'Harga Set tidak boleh negatif.',
            'terbilang.max' => 'Terbilang maksimal 255 karakter.',
            'harga_khusus.numeric' => 'Harga khusus harus berupa angka.',
            'harga_khusus.min' => 'Harga khusus tidak boleh negatif.',
            'status_user.required' => 'Status user wajib dipilih.',
            'status_user.in' => 'Status user tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $numericFields = ['harga_khusus', 'nilai', 'ppn', 'harga_sat'];

        foreach ($numericFields as $field) {
            if ($this->filled($field) && is_string($this->input($field))) {
                $value = trim($this->input($field));

                if (str_contains($value, ',')) {
                    $value = str_replace('.', '', $value);
                    $value = str_replace(',', '.', $value);
                }

                $this->merge([$field => $value]);
            }
        }

        $textFields = ['id_user', 'kode_layanan', 'kategori_layanan', 'kecepatan', 'nama_pelanggan', 'proyeksi_area', 'blok', 'alamat', 'no_kontak', 'email', 'no_tagihan', 'deskripsi_layanan', 'terbilang'];

        foreach ($textFields as $field) {
            if ($this->has($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }

        if ($this->has('items') && is_array($this->input('items'))) {
            $rawItems = array_values($this->input('items'));
            $normalizedItems = [];
            $subtotal = 0.0;

            foreach ($rawItems as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $kategori = trim((string) ($item['kategori_layanan'] ?? ''));
                $kecepatan = DataUser::formatKecepatan((string) ($item['kecepatan'] ?? ''));
                $kuantiti = max(1, (int) ($item['kuantiti'] ?? 1));
                $hargaRaw = trim((string) ($item['harga_satuan'] ?? '0'));

                if (str_contains($hargaRaw, ',')) {
                    $hargaRaw = str_replace('.', '', $hargaRaw);
                    $hargaRaw = str_replace(',', '.', $hargaRaw);
                }

                $hargaSatuan = is_numeric($hargaRaw) ? max(0, (float) $hargaRaw) : 0.0;
                $deskripsi = trim((string) ($item['deskripsi_layanan'] ?? ''));

                if ($deskripsi === '' && $kategori !== '') {
                    $deskripsi = trim($kategori.' '.($kecepatan ?? ''));
                }

                if ($kategori === '' && $kecepatan === null && $deskripsi === '') {
                    continue;
                }

                $subtotal += $kuantiti * $hargaSatuan;

                $normalizedItems[] = [
                    'kategori_layanan' => $kategori,
                    'kecepatan' => $kecepatan ?? '',
                    'kuantiti' => $kuantiti,
                    'harga_satuan' => $hargaSatuan,
                    'deskripsi_layanan' => $deskripsi,
                ];
            }

            if ($normalizedItems !== []) {
                $first = $normalizedItems[0];
                $summaryDeskripsi = count($normalizedItems) > 1
                    ? implode(', ', array_map(
                        fn (array $item) => $item['deskripsi_layanan'].($item['kuantiti'] > 1 ? " ({$item['kuantiti']}x)" : ''),
                        $normalizedItems
                    ))
                    : $first['deskripsi_layanan'];

                $this->merge([
                    'items' => $normalizedItems,
                    'kategori_layanan' => $first['kategori_layanan'],
                    'kecepatan' => $first['kecepatan'],
                    'deskripsi_layanan' => $summaryDeskripsi,
                    'harga_sat' => round($subtotal, 2),
                ]);
            }
        }

        if ($this->filled('kode_layanan') && (! $this->filled('kategori_layanan') || ! $this->filled('kecepatan'))) {
            $paket = DataLayanan::find($this->input('kode_layanan'));

            if ($paket) {
                $updates = [];

                if (! $this->filled('kategori_layanan')) {
                    $updates['kategori_layanan'] = $paket->kategori_produk;
                }

                if (! $this->filled('kecepatan')) {
                    $speed = trim(str_ireplace($paket->kategori_produk, '', $paket->nama_layanan));
                    $updates['kecepatan'] = $speed !== '' ? $speed : $paket->nama_layanan;
                }

                if ($updates !== []) {
                    $this->merge($updates);
                }
            }
        }

        if ($this->filled('kategori_layanan') && $this->filled('kecepatan') && ! $this->filled('deskripsi_layanan')) {
            $speed = DataUser::formatKecepatan($this->input('kecepatan'));
            $this->merge([
                'kecepatan' => $speed,
                'deskripsi_layanan' => trim($this->input('kategori_layanan').' '.($speed ?? '')),
            ]);
        }

        if (! $this->filled('proyeksi_area') && $this->filled('alamat')) {
            $alamatCandidate = ucfirst(strtolower((string) $this->input('alamat')));

            if (in_array($alamatCandidate, ['Cijambe', 'Retail', 'Celeste'], true)) {
                $this->merge(['proyeksi_area' => $alamatCandidate]);
            }
        }
    }
}
