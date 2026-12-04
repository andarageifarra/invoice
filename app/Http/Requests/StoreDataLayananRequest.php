<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDataLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $currentKode = $this->route('kode_layanan');

        $kodeRule = Rule::unique('data_layanan', 'kode_layanan');

        if ($currentKode !== null && $currentKode !== '') {
            $kodeRule->ignore($currentKode, 'kode_layanan');
        }

        return [
            'kode_layanan' => ['required', 'string', 'max:50', $kodeRule],
            'kategori_produk' => ['required', 'string', 'max:100'],
            'nama_layanan' => ['required', 'string', 'max:150'],
            'harga_total' => ['required', 'numeric', 'min:0'],
            'dpp' => ['nullable', 'numeric', 'min:0'],
            'ppn' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.max' => 'Kode layanan maksimal 50 karakter.',
            'kode_layanan.unique' => 'Kode layanan sudah digunakan.',
            'kategori_produk.required' => 'Kategori produk wajib diisi.',
            'kategori_produk.max' => 'Kategori produk maksimal 100 karakter.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'nama_layanan.max' => 'Nama layanan maksimal 150 karakter.',
            'harga_total.required' => 'Harga total wajib diisi.',
            'harga_total.numeric' => 'Harga total harus berupa angka.',
            'harga_total.min' => 'Harga total tidak boleh negatif.',
            'dpp.numeric' => 'DPP harus berupa angka.',
            'dpp.min' => 'DPP tidak boleh negatif.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN tidak boleh negatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['harga_total', 'dpp', 'ppn'] as $field) {
            if ($this->filled($field) && is_string($this->input($field))) {
                $value = trim($this->input($field));

                if (str_contains($value, ',')) {
                    $value = str_replace('.', '', $value);
                    $value = str_replace(',', '.', $value);
                }

                $this->merge([$field => $value]);
            }
        }

        foreach (['kode_layanan', 'kategori_produk', 'nama_layanan'] as $field) {
            if ($this->has($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }
    }
}
