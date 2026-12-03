<?php

namespace Tests\Feature;

use App\Models\DataLayanan;
use App\Models\DataUser;
use Database\Seeders\DataLayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DataLayananSeeder::class);
    }

    public function test_index_page_renders_with_customer_data(): void
    {
        $layanan = DataLayanan::first();

        DataUser::create([
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $layanan->kode_layanan,
            'proyeksi_area' => 'Cijambe',
            'nama_pelanggan' => 'Budi Santoso',
            'blok_alamat' => 'O-14 / Perumahan Cijambe',
            'no_kontak' => '081234567890',
            'harga_khusus' => 100000,
            'status_user' => 'aktif',
        ]);

        $this->get(route('data-user.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('2026/DPI/12/0001')
            ->assertSee('Harga khusus');
    }

    public function test_create_page_suggests_next_id_and_lists_packages(): void
    {
        $this->get(route('data-user.create'))
            ->assertOk()
            ->assertSee(now()->format('Y').'/DPI/'.now()->format('m').'/0001')
            ->assertSee('UrbanLite 15 Mbps');
    }

    public function test_store_persists_customer_with_standard_price(): void
    {
        $layanan = DataLayanan::where('kode_layanan', 'UL-15')->firstOrFail();

        $response = $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $layanan->kode_layanan,
            'proyeksi_area' => 'Celeste',
            'nama_pelanggan' => 'Siti Aminah',
            'blok_alamat' => 'A-01 / Perumahan Celeste',
            'no_kontak' => '081298765432',
            'harga_khusus' => '',
            'status_user' => 'aktif',
        ]);

        $response->assertRedirect(route('data-user.index'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => 'UL-15',
            'harga_khusus' => null,
            'status_user' => 'aktif',
        ]);
    }

    public function test_store_validation_rejects_invalid_payload(): void
    {
        $response = $this->from(route('data-user.create'))->post(route('data-user.store'), [
            'id_user' => '',
            'kode_layanan' => 'TIDAK-ADA',
            'proyeksi_area' => 'Bandung',
            'nama_pelanggan' => '',
            'blok_alamat' => '',
            'no_kontak' => '',
            'harga_khusus' => -1,
            'status_user' => 'unknown',
        ]);

        $response->assertRedirect(route('data-user.create'));
        $response->assertSessionHasErrors([
            'id_user',
            'kode_layanan',
            'proyeksi_area',
            'nama_pelanggan',
            'blok_alamat',
            'no_kontak',
            'harga_khusus',
            'status_user',
        ]);
    }
}
