<?php

namespace App\Http\Requests;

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

        return [
            'id_user' => ['required', 'string', 'max:50', $idUserRule],
            'kode_layanan' => ['required', 'string', 'exists:data_layanan,kode_layanan'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'blok' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'in:Cijambe,Retail,Celeste'],
            'no_kontak' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_tagihan' => ['required', 'string', 'max:50', $noTagihanRule],
            'tgl_tagihan' => ['required', 'date'],
            'tgl_jatuh_tempo' => ['required', 'date', 'after_or_equal:tgl_tagihan'],
            'deskripsi_layanan' => ['required', 'string', 'max:255'],
            'nilai' => ['required', 'numeric', 'min:0'],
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
            'kode_layanan.required' => 'Paket layanan wajib dipilih.',
            'kode_layanan.exists' => 'Paket layanan yang dipilih tidak valid.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 150 karakter.',
            'blok.required' => 'Blok wajib diisi.',
            'blok.max' => 'Blok maksimal 50 karakter.',
            'alamat.required' => 'Alamat wajib dipilih.',
            'alamat.in' => 'Alamat harus salah satu dari Cijambe, Retail, atau Celeste.',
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
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai tidak boleh negatif.',
            'ppn.required' => 'PPN wajib diisi.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN tidak boleh negatif.',
            'harga_sat.required' => 'Harga satuan wajib diisi.',
            'harga_sat.numeric' => 'Harga satuan harus berupa angka.',
            'harga_sat.min' => 'Harga satuan tidak boleh negatif.',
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

        $textFields = ['id_user', 'nama_pelanggan', 'blok', 'alamat', 'no_kontak', 'email', 'no_tagihan', 'deskripsi_layanan', 'terbilang'];

        foreach ($textFields as $field) {
            if ($this->has($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }
    }
}
