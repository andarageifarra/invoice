<?php

namespace Database\Seeders;

use App\Models\DataLayanan;
use Illuminate\Database\Seeder;

class DataLayananSeeder extends Seeder
{
    public function run(): void
    {
        $paket = [
            ['kode_layanan' => 'UL-15', 'kategori_produk' => 'UrbanLite', 'nama_layanan' => 'UrbanLite 15 Mbps', 'harga_total' => 150000],
            ['kode_layanan' => 'UL-20', 'kategori_produk' => 'UrbanLite', 'nama_layanan' => 'UrbanLite 20 Mbps', 'harga_total' => 200000],
            ['kode_layanan' => 'UM-30', 'kategori_produk' => 'UrbanMax', 'nama_layanan' => 'UrbanMax 30 Mbps', 'harga_total' => 250000],
            ['kode_layanan' => 'UM-50', 'kategori_produk' => 'UrbanMax', 'nama_layanan' => 'UrbanMax 50 Mbps', 'harga_total' => 350000],
            ['kode_layanan' => 'CN-100', 'kategori_produk' => 'Celeste-Net', 'nama_layanan' => 'Celeste-Net 100 Mbps', 'harga_total' => 500000],
            ['kode_layanan' => 'CN-200', 'kategori_produk' => 'Celeste-Net', 'nama_layanan' => 'Celeste-Net 200 Mbps', 'harga_total' => 750000],
        ];

        foreach ($paket as $item) {
            $hargaTotal = (float) $item['harga_total'];
            $dpp = round($hargaTotal / 1.11);

            DataLayanan::updateOrCreate(
                ['kode_layanan' => $item['kode_layanan']],
                [
                    'kategori_produk' => $item['kategori_produk'],
                    'nama_layanan' => $item['nama_layanan'],
                    'harga_total' => $hargaTotal,
                    'dpp' => $dpp,
                    'ppn' => $hargaTotal - $dpp,
                ],
            );
        }
    }
}
