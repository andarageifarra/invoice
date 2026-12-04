<?php

namespace Tests\Feature;

use App\Models\DataLayanan;
use App\Models\DataUser;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndLayananTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get(route('data-user.index'))->assertRedirect(route('login'));
        $this->get(route('data-layanan.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_using_seeded_credentials_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Urban Access');

        $this->post(route('login'), [
            'email' => 'admin@urbanaccess.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'admin@urbanaccess.id',
            'password' => 'password',
        ])->assertRedirect(route('data-user.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_user_can_crud_data_layanan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('data-layanan.index'))->assertOk();
        $this->get(route('data-layanan.create'))->assertOk();

        $this->post(route('data-layanan.store'), [
            'kode_layanan' => 'UA-75',
            'kategori_produk' => 'UrbanMax',
            'nama_layanan' => 'UrbanMax 75 Mbps',
            'harga_total' => 450000,
        ])->assertRedirect(route('data-layanan.index'));

        $expectedDpp = round(450000 / 1.11);
        $expectedPpn = 450000 - $expectedDpp;

        $this->assertDatabaseHas('data_layanan', [
            'kode_layanan' => 'UA-75',
            'kategori_produk' => 'UrbanMax',
            'nama_layanan' => 'UrbanMax 75 Mbps',
            'harga_total' => 450000,
            'dpp' => $expectedDpp,
            'ppn' => $expectedPpn,
        ]);

        $this->get(route('data-layanan.edit', 'UA-75'))
            ->assertOk()
            ->assertSee('UrbanMax 75 Mbps');

        $this->put(route('data-layanan.update', 'UA-75'), [
            'kode_layanan' => 'UA-75',
            'kategori_produk' => 'UrbanMax',
            'nama_layanan' => 'UrbanMax 75 Mbps Promo',
            'harga_total' => 400000,
        ])->assertRedirect(route('data-layanan.index'));

        $this->assertDatabaseHas('data_layanan', [
            'kode_layanan' => 'UA-75',
            'nama_layanan' => 'UrbanMax 75 Mbps Promo',
            'harga_total' => 400000,
        ]);

        $this->delete(route('data-layanan.destroy', 'UA-75'))
            ->assertRedirect(route('data-layanan.index'));

        $this->assertDatabaseMissing('data_layanan', ['kode_layanan' => 'UA-75']);
    }

    public function test_data_layanan_in_use_cannot_be_deleted_or_rekeyed(): void
    {
        $this->actingAs(User::factory()->create());

        $paket = DataLayanan::create([
            'kode_layanan' => 'UL-15',
            'kategori_produk' => 'UrbanLite',
            'nama_layanan' => 'UrbanLite 15 Mbps',
            'harga_total' => 150000,
            'dpp' => 135135,
            'ppn' => 14865,
        ]);

        DataUser::create([
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $paket->kode_layanan,
            'proyeksi_area' => 'Cijambe',
            'nama_pelanggan' => 'Budi Santoso',
            'blok' => 'O-14',
            'alamat' => 'Cijambe',
            'blok_alamat' => 'O-14 / Cijambe',
            'no_kontak' => '081234567890',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
            'status_user' => 'aktif',
        ]);

        $this->put(route('data-layanan.update', $paket->kode_layanan), [
            'kode_layanan' => 'UL-NEW',
            'kategori_produk' => 'UrbanLite',
            'nama_layanan' => 'UrbanLite 15 Mbps',
            'harga_total' => 150000,
        ])->assertSessionHasErrors('kode_layanan');

        $this->delete(route('data-layanan.destroy', $paket->kode_layanan))
            ->assertRedirect(route('data-layanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('data_layanan', ['kode_layanan' => 'UL-15']);
    }
}
