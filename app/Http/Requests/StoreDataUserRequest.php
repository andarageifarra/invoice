<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDataUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_user' => ['required', 'string', 'max:50', 'unique:data_user,id_user'],
            'kode_layanan' => ['required', 'string', 'exists:data_layanan,kode_layanan'],
            'proyeksi_area' => ['required', 'in:Celeste,Cijambe,Retail'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'blok_alamat' => ['required', 'string', 'max:255'],
            'no_kontak' => ['required', 'string', 'max:25'],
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
            'proyeksi_area.required' => 'Proyeksi area wajib dipilih.',
            'proyeksi_area.in' => 'Proyeksi area tidak valid.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 150 karakter.',
            'blok_alamat.required' => 'Blok & alamat wajib diisi.',
            'blok_alamat.max' => 'Blok & alamat maksimal 255 karakter.',
            'no_kontak.required' => 'No kontak wajib diisi.',
            'no_kontak.max' => 'No kontak maksimal 25 karakter.',
            'harga_khusus.numeric' => 'Harga khusus harus berupa angka.',
            'harga_khusus.min' => 'Harga khusus tidak boleh negatif.',
            'status_user.required' => 'Status user wajib dipilih.',
            'status_user.in' => 'Status user tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('harga_khusus') && is_string($this->input('harga_khusus'))) {
            $harga = trim($this->input('harga_khusus'));

            if (str_contains($harga, ',')) {
                $harga = str_replace('.', '', $harga);
                $harga = str_replace(',', '.', $harga);
            }

            $this->merge(['harga_khusus' => $harga]);
        }

        if ($this->has('no_kontak')) {
            $this->merge([
                'no_kontak' => trim((string) $this->input('no_kontak')),
            ]);
        }
    }
}
