<?php

namespace Tests\Feature;

use App\Models\DataInvoice;
use App\Models\DataLayanan;
use App\Models\DataUser;
use App\Models\User;
use App\Support\ApplicationDate;
use App\Support\DataUserExcel;
use Database\Seeders\DataLayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class DataUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DataLayananSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_index_page_renders_with_customer_data(): void
    {
        $layanan = DataLayanan::first();

        DataUser::create([
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $layanan->kode_layanan,
            'proyeksi_area' => 'Cijambe',
            'nama_pelanggan' => 'Budi Santoso',
            'blok' => 'O-14',
            'alamat' => 'Cijambe',
            'blok_alamat' => 'O-14 / Cijambe',
            'no_kontak' => '081234567890',
            'email' => 'budi@example.com',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
            'harga_khusus' => 100000,
            'status_user' => 'aktif',
        ]);

        $this->get(route('data-user.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('2026/DPI/12/0001')
            ->assertSee('Cijambe')
            ->assertSee($layanan->nama_layanan)
            ->assertSee('Info Akun')
            ->assertSee('Riwayat Invoice');
    }

    public function test_dashboard_shows_area_filtered_invoice_totals_and_billing_status(): void
    {
        ApplicationDate::set('2026-12-09');

        $cijambeCustomer = $this->createCustomer();
        $overdueInvoice = $this->createInvoiceForTest(
            $cijambeCustomer,
            '2026-12',
            'INV/2026/12/0001',
        );
        $overdueInvoice->update(['tgl_jatuh_tempo' => '2026-12-08']);

        $retailCustomer = $this->createCustomer([
            'id_user' => '2026/DPI/12/0002',
            'no_tagihan' => 'INV/2026/12/0002',
            'proyeksi_area' => 'Retail',
            'nama_pelanggan' => 'Pelanggan Retail',
        ]);
        $this->createInvoiceForTest(
            $retailCustomer,
            '2026-12',
            'INV/2026/12/0002',
            'lunas',
        );

        $this->get(route('dashboard', [
            'proyeksi_area' => 'Cijambe',
            'periode' => '2026-12',
        ]))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('datetime="2026-12-09"', false)
            ->assertSee('Budi Santoso')
            ->assertDontSee('Pelanggan Retail')
            ->assertSee('Rp 135.135')
            ->assertSee('Rp 150.000')
            ->assertSee('Rp 14.865')
            ->assertSee('Jatuh tempo')
            ->assertSee('H-3')
            ->assertSee('Jadwal Penagihan');
    }

    public function test_application_date_can_be_changed_and_drives_invoice_periods(): void
    {
        $user = $this->createCustomer();

        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2027-01-09',
        ])
            ->assertRedirect(route('data-user.index'))
            ->assertSessionHas('success', 'Tanggal acuan aplikasi berhasil diperbarui.');

        $this->get(route('data-user.index', ['proyeksi_area' => 'Cijambe']))
            ->assertOk()
            ->assertSee('datetime="2027-01-09"', false)
            ->assertSee('value="2027-01-09"', false)
            ->assertSee('value="2027-01"', false)
            ->assertSee('Gunakan tanggal lokal');

        $this->post(route('data-user.invoices.store', $user->id_user))
            ->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => $user->id_user,
            'periode' => '2027-01',
        ]);

        $this->delete(route('data-user.application-date.reset'))
            ->assertRedirect(route('data-user.index'));

        $this->assertDatabaseMissing('application_settings', [
            'setting_key' => 'application_date',
        ]);
    }

    public function test_application_date_rejects_invalid_calendar_dates(): void
    {
        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2027-02-30',
        ])->assertSessionHasErrors('tanggal');

        $this->assertDatabaseMissing('application_settings', [
            'setting_key' => 'application_date',
        ]);
    }

    public function test_bulk_settle_marks_only_unpaid_invoices_for_the_area_and_application_period(): void
    {
        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2027-01-09',
        ]);

        $cijambeUser = $this->createCustomer();
        $retailUser = $this->createCustomer([
            'id_user' => '2026/DPI/12/0002',
            'no_tagihan' => 'INV/2026/12/0002',
            'proyeksi_area' => 'Retail',
            'nama_pelanggan' => 'Pelanggan Retail',
        ]);

        $this->get(route('data-user.index', ['proyeksi_area' => 'Cijambe']))
            ->assertOk()
            ->assertSee('Lunaskan Semua');
        $this->get(route('data-user.index'))
            ->assertOk()
            ->assertDontSee('Lunaskan Semua');

        $cijambeJanuaryInvoice = $this->createInvoiceForTest(
            $cijambeUser,
            '2027-01',
            'INV/2027/01/0001',
        );
        $cijambeDecemberInvoice = $this->createInvoiceForTest(
            $cijambeUser,
            '2026-12',
            'INV/2026/12/0001',
        );
        $alreadyPaidInvoice = $this->createInvoiceForTest(
            $cijambeUser,
            '2027-01',
            'INV/2027/01/0002',
            'lunas',
        );
        $retailInvoice = $this->createInvoiceForTest(
            $retailUser,
            '2027-01',
            'INV/2027/01/0003',
        );

        $this->post(route('data-user.invoices.bulk-settle'), [
            'proyeksi_area' => 'Cijambe',
        ])
            ->assertRedirect(route('data-user.index', ['proyeksi_area' => 'Cijambe']))
            ->assertSessionHas('success', 'Invoice Area Cijambe periode Januari 2027 berhasil dilunaskan: 1 invoice.');

        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $cijambeJanuaryInvoice->id_invoice,
            'status_pembayaran' => 'lunas',
        ]);
        $this->assertSame(
            '2027-01-09',
            DataInvoice::findOrFail($cijambeJanuaryInvoice->id_invoice)->tgl_bayar?->toDateString(),
        );
        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $cijambeDecemberInvoice->id_invoice,
            'status_pembayaran' => 'belum_lunas',
        ]);
        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $alreadyPaidInvoice->id_invoice,
            'status_pembayaran' => 'lunas',
            'tgl_bayar' => null,
        ]);
        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $retailInvoice->id_invoice,
            'status_pembayaran' => 'belum_lunas',
        ]);
    }

    public function test_index_page_supports_area_tabs_and_paging_per_area(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->createCustomer([
                'id_user' => sprintf('2026/DPI/12/%04d', $i),
                'nama_pelanggan' => sprintf('Pelanggan Cijambe %02d', $i),
                'proyeksi_area' => 'Cijambe',
                'blok' => 'A-'.$i,
                'alamat' => 'Cijambe',
                'no_tagihan' => sprintf('07%02d/INV-NON/DPI-PM/XII/2026', $i),
            ]);
        }

        $this->createCustomer([
            'id_user' => '2026/DPI/12/0090',
            'nama_pelanggan' => 'Pelanggan Retail Satu',
            'proyeksi_area' => 'Retail',
            'blok' => null,
            'alamat' => 'Jl. Asia Afrika No. 1',
            'no_tagihan' => '0790/INV-NON/DPI-PM/XII/2026',
        ]);

        $this->createCustomer([
            'id_user' => '2026/DPI/12/0091',
            'nama_pelanggan' => 'Pelanggan Celeste Satu',
            'proyeksi_area' => 'Celeste',
            'blok' => 'C-01',
            'alamat' => 'Celeste',
            'no_tagihan' => '0791/INV-NON/DPI-PM/XII/2026',
        ]);

        $this->get(route('data-user.index', ['proyeksi_area' => 'Cijambe', 'page' => 2]))
            ->assertOk()
            ->assertSee('Pelanggan Cijambe 11')
            ->assertSee('Pelanggan Cijambe 12')
            ->assertDontSee('Pelanggan Retail Satu')
            ->assertDontSee('Pelanggan Celeste Satu')
            ->assertSee('(Area Cijambe)');

        $this->get(route('data-user.index', ['proyeksi_area' => 'Retail']))
            ->assertOk()
            ->assertSee('Pelanggan Retail Satu')
            ->assertDontSee('Pelanggan Cijambe 01')
            ->assertSee('(Area Retail)');

        $this->get(route('data-user.index', ['proyeksi_area' => 'Celeste']))
            ->assertOk()
            ->assertSee('Pelanggan Celeste Satu')
            ->assertDontSee('Pelanggan Cijambe 01')
            ->assertSee('(Area Celeste)');
    }

    public function test_all_invoices_defaults_to_newest_period_and_can_sort_oldest_first(): void
    {
        $user = $this->createCustomer();

        DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2026-11',
            'no_tagihan' => 'INV/2026/11/0001',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
        ]);
        DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2026-12',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
        ]);

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('Terbaru')
            ->assertSeeInOrder([
                'INV/2026/12/0001',
                'Desember 2026',
                'INV/2026/11/0001',
                'November 2026',
            ]);

        $this->get(route('invoices.index', ['sort' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder([
                'INV/2026/11/0001',
                'November 2026',
                'INV/2026/12/0001',
                'Desember 2026',
            ]);
    }

    public function test_create_page_suggests_next_id_and_lists_packages(): void
    {
        $this->get(route('data-user.create'))
            ->assertOk()
            ->assertSee(now()->format('Y').'/DPI/'.now()->format('m').'/0001')
            ->assertSee('UrbanMax')
            ->assertSee('Celeste-Net')
            ->assertSee('UrbanLite')
            ->assertSee('15 Mbps');
    }

    public function test_show_page_displays_customer_detail_and_actions(): void
    {
        $user = $this->createCustomer();

        $this->get(route('data-user.show', $user->id_user))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Detail Tagihan')
            ->assertSee('Nilai (Harga Final)')
            ->assertSee('Harga Set')
            ->assertSee('Edit Data')
            ->assertSee('Arsipkan Akun')
            ->assertSee('INV/2026/12/0001')
            ->assertSee('1 Desember 2026')
            ->assertSee('15 Desember 2026');
    }

    public function test_invoice_history_marks_past_period_and_shows_active_draft(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $user = $this->createCustomer();

        DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2026-12',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
        ]);

        $this->get(route('data-user.invoices', $user->id_user))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('Sudah lewat')
            ->assertSee('Januari 2027')
            ->assertSee('Periode aktif')
            ->assertSee('Belum dibuat')
            ->assertSee('Buat Invoice Periode Ini')
            ->assertSee('mail.google.com')
            ->assertSee('/invoice/2026-12/preview');
    }

    public function test_store_invoice_creates_invoice_for_current_period(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $user = $this->createCustomer();

        $response = $this->post(route('data-user.invoices.store', $user->id_user));

        $response->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => $user->id_user,
            'periode' => '2027-01',
            'no_tagihan' => '0002/INV-NON/DPI-PM/I/2027',
            'nilai' => 100000,
            'status_pembayaran' => 'belum_lunas',
        ]);
    }

    public function test_store_invoice_avoids_no_tagihan_collision_with_data_user(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $this->createCustomer([
            'id_user' => '2027/DPI/01/0001',
            'no_tagihan' => 'INV/2027/01/0001',
            'tgl_tagihan' => '2027-01-01',
            'tgl_jatuh_tempo' => '2027-01-15',
        ]);

        $secondUser = $this->createCustomer([
            'id_user' => '2026/DPI/12/0002',
            'no_tagihan' => 'INV/2026/12/0002',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'harga_khusus' => null,
        ]);

        $this->post(route('data-user.invoices.store', $secondUser->id_user))
            ->assertRedirect(route('data-user.invoices', $secondUser->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => $secondUser->id_user,
            'periode' => '2027-01',
            'no_tagihan' => '0003/INV-NON/DPI-PM/I/2027',
        ]);
    }

    public function test_client_invoice_numbering_continues_globally_across_months(): void
    {
        $user = $this->createCustomer([
            'id_user' => '2024/DPI/11/0045',
            'no_tagihan' => '0718/INV-NON/DPI-PM/XI/2026',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
        ]);

        Carbon::setTestNow('2026-12-05 10:00:00');
        $this->post(route('data-user.invoices.store', $user->id_user))
            ->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => $user->id_user,
            'periode' => '2026-12',
            'no_tagihan' => '0719/INV-NON/DPI-PM/XII/2026',
        ]);

        Carbon::setTestNow('2027-01-05 10:00:00');
        $this->post(route('data-user.invoices.store', $user->id_user))
            ->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => $user->id_user,
            'periode' => '2027-01',
            'no_tagihan' => '0720/INV-NON/DPI-PM/I/2027',
        ]);
    }

    public function test_invoice_history_shows_area_billing_schedule_and_h_minus_3_reminder(): void
    {
        Carbon::setTestNow('2026-12-12 10:00:00');

        $user = $this->createCustomer();

        DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2026-12',
            'no_tagihan' => '0718/INV-NON/DPI-PM/XII/2026',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 100000,
            'ppn' => 9910,
            'harga_sat' => 90090,
            'terbilang' => 'seratus ribu rupiah',
            'status_pembayaran' => 'belum_lunas',
        ]);

        $this->get(route('data-user.invoices', $user->id_user))
            ->assertOk()
            ->assertSee('Akhir bulan')
            ->assertSee('Tgl 1')
            ->assertSee('H - 3, 2, 1')
            ->assertSee('WhatsApp')
            ->assertSee('Reminder H-3');
    }

    public function test_nonaktif_customer_cannot_view_new_draft_or_store_invoice(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $user = $this->createCustomer([
            'status_user' => 'nonaktif',
        ]);

        $this->get(route('data-user.invoices', $user->id_user))
            ->assertOk()
            ->assertSee('Nonaktif')
            ->assertDontSee('Buat Invoice Periode Ini');

        $this->post(route('data-user.invoices.store', $user->id_user))
            ->assertRedirect(route('data-user.invoices', $user->id_user))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('data_invoice', [
            'id_user' => $user->id_user,
            'periode' => '2027-01',
        ]);
    }

    public function test_invoice_payment_status_can_be_toggled_and_shows_lunas_on_preview(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $user = $this->createCustomer();
        $invoice = DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2027-01',
            'no_tagihan' => 'INV/2027/01/0001',
            'tgl_tagihan' => '2027-01-01',
            'tgl_jatuh_tempo' => '2027-01-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
        ]);

        $this->patch(route('data-user.invoices.payment', [$user->id_user, $invoice->periode]), [
            'status_pembayaran' => 'lunas',
            'catatan_pembayaran' => 'Transfer BCA',
        ])->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $invoice->id_invoice,
            'status_pembayaran' => 'lunas',
            'catatan_pembayaran' => 'Transfer BCA',
        ]);

        $this->get(route('data-user.invoices.preview', [$user->id_user, $invoice->periode]))
            ->assertOk()
            ->assertSee('LUNAS');

        $this->patch(route('data-user.invoices.payment', [$user->id_user, $invoice->periode]), [
            'status_pembayaran' => 'belum_lunas',
        ])->assertRedirect(route('data-user.invoices', $user->id_user));

        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $invoice->id_invoice,
            'status_pembayaran' => 'belum_lunas',
            'tgl_bayar' => null,
            'catatan_pembayaran' => null,
        ]);
    }

    public function test_invoice_document_can_be_previewed_and_downloaded(): void
    {
        Carbon::setTestNow('2027-01-10 10:00:00');

        $user = $this->createCustomer();
        $invoice = DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2027-01',
            'no_tagihan' => 'INV/2027/01/0001',
            'tgl_tagihan' => '2027-01-01',
            'tgl_jatuh_tempo' => '2027-01-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 215000,
            'ppn' => 21306.31,
            'harga_sat' => 193693.69,
            'terbilang' => 'dua ratus lima belas ribu rupiah',
        ]);

        $preview = $this->get(route('data-user.invoices.preview', [$user->id_user, $invoice->periode]));

        $preview
            ->assertOk()
            ->assertSee('INVOICE')
            ->assertSee($invoice->no_tagihan)
            ->assertSee('Urban Access')
            ->assertSee('Dipointer')
            ->assertSee('font-family: Calibri')
            ->assertSee('font-size: 8pt;')
            ->assertSee('font-size: 22pt;')
            ->assertSee('font-size: 11pt;')
            ->assertSee('background: #dae3f3')
            ->assertSee('border-bottom: none;')
            ->assertSee('border-top: 0.5px solid #222;')
            ->assertSee('border-top: 1px solid #404040;')
            ->assertDontSee('dotted')
            ->assertSee('01 January 2027')
            ->assertSee('January 2027')
            ->assertSee('15 January 2027')
            ->assertSee('NET JANUARY 2027')
            ->assertSee('Cijambe')
            ->assertDontSee('Project Area:')
            ->assertSee('SUB TOTAL TAGIHAN')
            ->assertSee('PPN')
            ->assertSee('193.694')
            ->assertSee('21.306')
            ->assertSee('215.000')
            ->assertSee('JATUH TEMPO');

        $this->assertSame(1, substr_count($preview->getContent(), 'UrbanLite 15 Mbps'));

        $download = $this->get(route('data-user.invoices.download', [$user->id_user, $invoice->periode]));

        $download
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');

        $pdfContent = $download->getContent();

        $this->assertStringContainsString('/MediaBox [0.000 0.000 595.280 841.890]', $pdfContent);
        $this->assertSame(1, preg_match_all('~\/Type\s+\/Page\b~', $pdfContent));

        $windowsFonts = getenv('WINDIR').DIRECTORY_SEPARATOR.'Fonts';

        if (is_file($windowsFonts.DIRECTORY_SEPARATOR.'calibri.ttf')) {
            $this->assertStringContainsString('Calibri', $pdfContent);
        }
    }

    public function test_export_excel_downloads_spreadsheet(): void
    {
        $this->createCustomer();

        $response = $this->get(route('data-user.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('content-disposition');
    }

    public function test_export_excel_has_expected_column_order_and_indonesian_dates(): void
    {
        $this->createCustomer([
            'tgl_tagihan' => '2026-12-12',
            'tgl_jatuh_tempo' => '2026-12-26',
        ]);

        $this->createCustomer([
            'id_user' => '2026/DPI/12/0002',
            'kode_layanan' => 'UM-30',
            'proyeksi_area' => 'Retail',
            'nama_pelanggan' => 'Andi Retail',
            'blok' => null,
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
            'blok_alamat' => 'Jl. Merdeka No. 10, Bandung',
            'no_tagihan' => 'INV/2026/12/0002',
            'tgl_tagihan' => '2026-12-12',
            'tgl_jatuh_tempo' => '2026-12-26',
            'deskripsi_layanan' => 'UrbanMax 30 Mbps',
            'nilai' => 225225,
            'ppn' => 24775,
            'harga_sat' => 250000,
            'terbilang' => 'dua ratus lima puluh ribu rupiah',
            'harga_khusus' => null,
        ]);

        $spreadsheet = (new DataUserExcel)->export();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [];
        for ($col = 1; $col <= 15; $col++) {
            $headers[] = $sheet->getCell([$col, 1])->getValue();
        }

        $this->assertSame([
            'Nama',
            'Blok',
            'IDPLG',
            'Area',
            'Blok / Alamat',
            'No_Tagihan',
            'Tgl Tagihan',
            'Periode Tagihan',
            'TGL JT',
            'Deskripsi',
            'Layanan',
            'Nilai',
            'PPN',
            'Harga Set',
            'Terbilang',
        ], $headers);

        // Baris 2: Budi Santoso (urutan No_Tagihan INV/2026/12/0001)
        $this->assertSame('Budi Santoso', $sheet->getCell('A2')->getValue());
        $this->assertSame('O-14', $sheet->getCell('B2')->getValue());
        $this->assertSame('Cijambe', $sheet->getCell('D2')->getValue());
        $this->assertSame('O-14', $sheet->getCell('E2')->getValue());
        $this->assertSame('INV/2026/12/0001', $sheet->getCell('F2')->getValue());
        $this->assertSame('12 Desember 2026', $sheet->getCell('G2')->getValue());
        $this->assertSame('26 Desember 2026', $sheet->getCell('I2')->getValue());

        // Baris 3: Andi Retail (urutan No_Tagihan INV/2026/12/0002)
        $this->assertSame('Andi Retail', $sheet->getCell('A3')->getValue());
        $this->assertSame('-', $sheet->getCell('B3')->getValue());
        $this->assertSame('2026/DPI/12/0002', $sheet->getCell('C3')->getValue());
        $this->assertSame('Retail', $sheet->getCell('D3')->getValue());
        $this->assertSame('Jl. Merdeka No. 10, Bandung', $sheet->getCell('E3')->getValue());
        $this->assertSame('INV/2026/12/0002', $sheet->getCell('F3')->getValue());
        $this->assertSame('12 Desember 2026', $sheet->getCell('G3')->getValue());
        $this->assertSame('Desember 2026', $sheet->getCell('H3')->getValue());
        $this->assertSame('26 Desember 2026', $sheet->getCell('I3')->getValue());
        $this->assertSame('NET DECEMBER 2026', $sheet->getCell('J3')->getValue());
        $this->assertSame('UrbanMax 30 Mbps', $sheet->getCell('K3')->getValue());

        $spreadsheet->disconnectWorksheets();
    }

    public function test_export_excel_lists_invoices_ordered_by_no_tagihan_and_filters_by_period(): void
    {
        $user1 = $this->createCustomer([
            'id_user' => '2024/DPI/11/0001',
            'nama_pelanggan' => 'Zaki',
            'no_tagihan' => '0694/INV-NON/DPI-PM/XI/2026',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
        ]);
        DataInvoice::syncFromUser($user1);

        $user2 = $this->createCustomer([
            'id_user' => '2024/DPI/11/0002',
            'nama_pelanggan' => 'Adhy',
            'no_tagihan' => '0695/INV-NON/DPI-PM/XI/2026',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
        ]);
        DataInvoice::syncFromUser($user2);

        Carbon::setTestNow('2026-12-05 10:00:00');
        $this->post(route('data-user.invoices.store', $user1->id_user))
            ->assertRedirect(route('data-user.invoices', $user1->id_user));

        $allSheet = (new DataUserExcel)->export()->getActiveSheet();
        $this->assertSame('0694/INV-NON/DPI-PM/XI/2026', $allSheet->getCell('F2')->getValue());
        $this->assertSame('0695/INV-NON/DPI-PM/XI/2026', $allSheet->getCell('F3')->getValue());
        $this->assertSame('0696/INV-NON/DPI-PM/XII/2026', $allSheet->getCell('F4')->getValue());

        $decemberSheet = (new DataUserExcel)->export('2026-12')->getActiveSheet();
        $this->assertSame('0696/INV-NON/DPI-PM/XII/2026', $decemberSheet->getCell('F2')->getValue());
        $this->assertSame(2, $decemberSheet->getHighestDataRow());
    }

    public function test_exported_file_can_be_imported_back(): void
    {
        $user = $this->createCustomer();

        $spreadsheet = (new DataUserExcel)->export();
        $path = tempnam(sys_get_temp_dir(), 'data-user-export-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();

        $file = new UploadedFile(
            $path,
            'data-user.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );

        try {
            $response = $this->post(route('data-user.import.store'), [
                'file' => $file,
            ]);
        } finally {
            @unlink($path);
        }

        $response->assertRedirect(route('data-user.import'));
        $response->assertSessionHas('success', fn (string $message) => str_contains($message, '1 data diperbarui') && str_contains($message, '0 baris dilewati'));

        $this->assertDatabaseCount('data_user', 1);
        $this->assertDatabaseHas('data_user', [
            'id_user' => $user->id_user,
            'nama_pelanggan' => 'Budi Santoso',
            'no_tagihan' => 'INV/2026/12/0001',
        ]);
    }

    public function test_import_excel_updates_existing_and_creates_new_customer(): void
    {
        $existing = $this->createCustomer();

        $file = $this->makeExcelUpload([
            [
                'id_user' => $existing->id_user,
                'kode_layanan' => 'UM-30',
                'nama_pelanggan' => 'Budi Diimport',
                'proyeksi_area' => 'Retail',
                'blok' => '',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
                'no_kontak' => '081200000001',
                'email' => 'budi.import@example.com',
                'no_tagihan' => $existing->no_tagihan,
                'tgl_tagihan' => '2026-12-05',
                'tgl_jatuh_tempo' => '2026-12-19',
                'deskripsi_layanan' => 'UrbanMax 30 Mbps',
                'nilai' => 275000,
                'ppn' => 25000,
                'harga_sat' => 250000,
                'terbilang' => '',
                'harga_khusus' => '',
                'status_user' => 'aktif',
            ],
            [
                'id_user' => '2026/DPI/12/0002',
                'kode_layanan' => 'CN-100',
                'nama_pelanggan' => 'Siti Diimport',
                'proyeksi_area' => 'Celeste',
                'blok' => 'A-01',
                'alamat' => 'Celeste',
                'no_kontak' => '081200000002',
                'email' => 'siti.import@example.com',
                'no_tagihan' => 'INV/2026/12/0002',
                'tgl_tagihan' => '2026-12-06',
                'tgl_jatuh_tempo' => '2026-12-20',
                'deskripsi_layanan' => 'Celeste-Net 100 Mbps',
                'nilai' => 550000,
                'ppn' => 50000,
                'harga_sat' => 500000,
                'terbilang' => '',
                'harga_khusus' => '',
                'status_user' => 'aktif',
            ],
        ]);

        try {
            $response = $this->post(route('data-user.import.store'), [
                'file' => $file,
            ]);
        } finally {
            @unlink($file->getRealPath());
        }

        $response->assertRedirect(route('data-user.import'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('data_user', [
            'id_user' => $existing->id_user,
            'kode_layanan' => 'UM-30',
            'nama_pelanggan' => 'Budi Diimport',
            'blok' => null,
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
            'proyeksi_area' => 'Retail',
            'blok_alamat' => 'Jl. Merdeka No. 10, Bandung',
            'terbilang' => 'dua ratus tujuh puluh lima ribu rupiah',
        ]);

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0002',
            'kode_layanan' => 'CN-100',
            'nama_pelanggan' => 'Siti Diimport',
            'blok' => 'A-01',
            'alamat' => 'Celeste',
            'proyeksi_area' => 'Celeste',
            'blok_alamat' => 'A-01 / Celeste',
            'no_tagihan' => 'INV/2026/12/0002',
            'terbilang' => 'lima ratus lima puluh ribu rupiah',
        ]);

        $this->assertDatabaseHas('data_invoice', [
            'id_user' => '2026/DPI/12/0002',
            'periode' => '2026-12',
            'no_tagihan' => 'INV/2026/12/0002',
        ]);
    }

    public function test_import_marks_only_past_invoices_as_paid_and_date_changes_do_not_reopen_them(): void
    {
        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2026-12-09',
        ]);

        $sharedData = [
            'kode_layanan' => 'UL-15',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'A-01',
            'alamat' => 'Cijambe',
            'no_kontak' => '081200000010',
            'email' => '',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => '',
            'harga_khusus' => '',
            'status_user' => 'aktif',
        ];
        $file = $this->makeExcelUpload([
            array_merge($sharedData, [
                'id_user' => '2026/DPI/11/0050',
                'nama_pelanggan' => 'Pelanggan November',
                'no_tagihan' => 'INV/2026/11/0050',
                'tgl_tagihan' => '2026-11-01',
                'tgl_jatuh_tempo' => '2026-11-15',
            ]),
            array_merge($sharedData, [
                'id_user' => '2026/DPI/12/0051',
                'nama_pelanggan' => 'Pelanggan Desember',
                'no_tagihan' => 'INV/2026/12/0051',
                'tgl_tagihan' => '2026-12-01',
                'tgl_jatuh_tempo' => '2026-12-15',
            ]),
        ]);

        try {
            $response = $this->post(route('data-user.import.store'), [
                'file' => $file,
            ]);
        } finally {
            @unlink($file->getRealPath());
        }

        $response->assertRedirect(route('data-user.import'));
        $response->assertSessionHas('success', fn (string $message) => str_contains($message, '1 invoice lampau otomatis dilunaskan'));

        $novemberInvoice = DataInvoice::where('no_tagihan', 'INV/2026/11/0050')->firstOrFail();
        $this->assertSame('lunas', $novemberInvoice->status_pembayaran);
        $this->assertSame('2026-12-09', $novemberInvoice->tgl_bayar?->toDateString());

        $this->assertDatabaseHas('data_invoice', [
            'no_tagihan' => 'INV/2026/12/0051',
            'periode' => '2026-12',
            'status_pembayaran' => 'belum_lunas',
        ]);

        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2026-11-30',
        ]);

        $novemberInvoice->refresh();
        $this->assertSame('lunas', $novemberInvoice->status_pembayaran);
        $this->assertSame('2026-12-09', $novemberInvoice->tgl_bayar?->toDateString());
    }

    public function test_edit_page_is_prefilled_with_customer_data(): void
    {
        $user = $this->createCustomer();

        $this->get(route('data-user.edit', $user->id_user))
            ->assertOk()
            ->assertSee('Edit Data Pelanggan')
            ->assertSee('Budi Santoso')
            ->assertSee('Simpan Perubahan')
            ->assertSee('Cijambe');
    }

    public function test_update_modifies_customer(): void
    {
        $user = $this->createCustomer();

        $response = $this->put(route('data-user.update', $user->id_user), [
            'id_user' => $user->id_user,
            'kode_layanan' => 'UL-20',
            'nama_pelanggan' => 'Budi Santoso Diperbarui',
            'proyeksi_area' => 'Retail',
            'blok' => 'O-15',
            'alamat' => 'Jl. Asia Afrika No. 99',
            'no_kontak' => '081234567891',
            'email' => 'budi.baru@example.com',
            'no_tagihan' => $user->no_tagihan,
            'tgl_tagihan' => '2026-12-02',
            'tgl_jatuh_tempo' => '2026-12-16',
            'deskripsi_layanan' => 'UrbanLite 20 Mbps',
            'nilai' => 220000,
            'ppn' => 20000,
            'harga_sat' => 200000,
            'terbilang' => '',
            'harga_khusus' => '',
            'status_user' => 'nonaktif',
        ]);

        $response->assertRedirect(route('data-user.show', $user->id_user));

        $this->assertDatabaseHas('data_user', [
            'id_user' => $user->id_user,
            'kode_layanan' => 'UL-20',
            'nama_pelanggan' => 'Budi Santoso Diperbarui',
            'blok' => null,
            'alamat' => 'Jl. Asia Afrika No. 99',
            'proyeksi_area' => 'Retail',
            'blok_alamat' => 'Jl. Asia Afrika No. 99',
            'no_tagihan' => 'INV/2026/12/0001',
            'harga_khusus' => null,
            'terbilang' => 'dua ratus dua puluh ribu rupiah',
            'status_user' => 'nonaktif',
        ]);
    }

    public function test_store_persists_customer_with_standard_price(): void
    {
        $layanan = DataLayanan::where('kode_layanan', 'CN-100')->firstOrFail();

        $response = $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $layanan->kode_layanan,
            'nama_pelanggan' => 'Siti Aminah',
            'blok' => 'A-01',
            'alamat' => 'Celeste',
            'no_kontak' => '081298765432',
            'email' => 'siti@example.com',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'Celeste-Net 100 Mbps',
            'nilai' => 550000,
            'ppn' => 50000,
            'harga_sat' => 500000,
            'terbilang' => '',
            'harga_khusus' => '',
            'status_user' => 'aktif',
        ]);

        $response->assertRedirect(route('data-user.show', '2026/DPI/12/0001'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => 'CN-100',
            'proyeksi_area' => 'Celeste',
            'blok' => 'A-01',
            'alamat' => 'Celeste',
            'blok_alamat' => 'A-01 / Celeste',
            'email' => 'siti@example.com',
            'no_tagihan' => 'INV/2026/12/0001',
            'harga_khusus' => null,
            'terbilang' => 'lima ratus lima puluh ribu rupiah',
            'status_user' => 'aktif',
        ]);

        $this->assertDatabaseMissing('data_invoice', [
            'id_user' => '2026/DPI/12/0001',
            'periode' => '2026-12',
        ]);
    }

    public function test_area_rules_enforce_blok_and_allow_flexible_service_selection(): void
    {
        $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0010',
            'kategori_layanan' => 'UrbanLite',
            'kecepatan' => '15 Mbps',
            'nama_pelanggan' => 'Warga Cijambe',
            'proyeksi_area' => 'Cijambe',
            'blok' => '',
            'no_kontak' => '081200001111',
            'no_tagihan' => 'INV/2026/12/0010',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'harga_sat' => 150000,
            'ppn' => 15000,
            'status_user' => 'aktif',
        ])->assertSessionHasErrors('blok');

        $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0011',
            'kategori_layanan' => 'UrbanLite',
            'kecepatan' => '35 Mbps',
            'nama_pelanggan' => 'Warga Celeste Ubah Layanan',
            'proyeksi_area' => 'Celeste',
            'blok' => 'B-09',
            'no_kontak' => '081200002222',
            'no_tagihan' => 'INV/2026/12/0011',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 35 Mbps',
            'harga_sat' => 300000,
            'ppn' => 33000,
            'status_user' => 'aktif',
        ])->assertRedirect(route('data-user.show', '2026/DPI/12/0011'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0011',
            'kode_layanan' => null,
            'kategori_layanan' => 'UrbanLite',
            'kecepatan' => '35 Mbps',
            'proyeksi_area' => 'Celeste',
            'blok' => 'B-09',
            'harga_sat' => 300000,
            'ppn' => 33000,
            'nilai' => 333000,
            'terbilang' => 'tiga ratus tiga puluh tiga ribu rupiah',
        ]);

        $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0012',
            'kategori_layanan' => 'UrbanMax',
            'kecepatan' => '30 Mbps',
            'nama_pelanggan' => 'Rumah Retail Tanpa Alamat',
            'proyeksi_area' => 'Retail',
            'blok' => '',
            'alamat' => '',
            'no_kontak' => '081200003333',
            'no_tagihan' => 'INV/2026/12/0012',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanMax 30 Mbps',
            'harga_sat' => 250000,
            'ppn' => 25000,
            'status_user' => 'aktif',
        ])->assertSessionHasErrors('alamat');

        $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0012',
            'kategori_layanan' => 'UrbanMax',
            'kecepatan' => '75',
            'nama_pelanggan' => 'Rumah Retail',
            'proyeksi_area' => 'Retail',
            'blok' => '',
            'alamat' => 'Jl. Buah Batu No. 45, Bandung',
            'no_kontak' => '081200003333',
            'no_tagihan' => 'INV/2026/12/0012',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'harga_sat' => 400000,
            'ppn' => 44000,
            'status_user' => 'aktif',
        ])->assertRedirect(route('data-user.show', '2026/DPI/12/0012'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0012',
            'kategori_layanan' => 'UrbanMax',
            'kecepatan' => '75 Mbps',
            'deskripsi_layanan' => 'UrbanMax 75 Mbps',
            'alamat' => 'Jl. Buah Batu No. 45, Bandung',
            'proyeksi_area' => 'Retail',
            'blok' => null,
            'blok_alamat' => 'Jl. Buah Batu No. 45, Bandung',
            'harga_sat' => 400000,
            'ppn' => 44000,
            'nilai' => 444000,
            'terbilang' => 'empat ratus empat puluh empat ribu rupiah',
        ]);
    }

    public function test_customer_can_order_multiple_services_and_quantities(): void
    {
        Carbon::setTestNow('2026-12-05 10:00:00');

        $response = $this->post(route('data-user.store'), [
            'id_user' => '2026/DPI/12/0099',
            'nama_pelanggan' => 'PT Multi Layanan',
            'proyeksi_area' => 'Retail',
            'alamat' => 'Jl. Braga No. 10, Bandung',
            'no_kontak' => '081233334444',
            'no_tagihan' => '0750/INV-NON/DPI-PM/XII/2026',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'items' => [
                [
                    'kategori_layanan' => 'UrbanLite',
                    'kecepatan' => '15 Mbps',
                    'kuantiti' => 2,
                    'harga_satuan' => 100000,
                ],
                [
                    'kategori_layanan' => 'UrbanMax',
                    'kecepatan' => '50 Mbps',
                    'kuantiti' => 1,
                    'harga_satuan' => 300000,
                ],
            ],
            'ppn' => 55000,
            'status_user' => 'aktif',
        ]);

        $response->assertRedirect(route('data-user.show', '2026/DPI/12/0099'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0099',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps (2x), UrbanMax 50 Mbps',
            'harga_sat' => 500000,
            'ppn' => 55000,
            'nilai' => 555000,
            'terbilang' => 'lima ratus lima puluh lima ribu rupiah',
        ]);

        $this->assertDatabaseHas('data_user_items', [
            'id_user' => '2026/DPI/12/0099',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'kuantiti' => 2,
            'harga_satuan' => 100000,
            'total_harga' => 200000,
        ]);

        $this->assertDatabaseHas('data_user_items', [
            'id_user' => '2026/DPI/12/0099',
            'deskripsi_layanan' => 'UrbanMax 50 Mbps',
            'kuantiti' => 1,
            'harga_satuan' => 300000,
            'total_harga' => 300000,
        ]);

        $this->post(route('data-user.invoices.store', '2026/DPI/12/0099'))
            ->assertRedirect(route('data-user.invoices', '2026/DPI/12/0099'));

        $preview = $this->get(route('data-user.invoices.preview', ['2026/DPI/12/0099', '2026-12']));

        $preview
            ->assertOk()
            ->assertSee('UrbanLite 15 Mbps')
            ->assertSee('UrbanMax 50 Mbps')
            ->assertSee('200.000')
            ->assertSee('300.000')
            ->assertSee('500.000')
            ->assertSee('555.000');

        Carbon::setTestNow('2027-01-05 10:00:00');
        $this->post(route('data-user.invoices.store', '2026/DPI/12/0099'))
            ->assertRedirect(route('data-user.invoices', '2026/DPI/12/0099'));

        $januaryInvoice = DataInvoice::where('id_user', '2026/DPI/12/0099')
            ->where('periode', '2027-01')
            ->firstOrFail();

        $this->assertDatabaseHas('data_invoice_items', [
            'id_invoice' => $januaryInvoice->id_invoice,
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'kuantiti' => 2,
            'harga_satuan' => 100000,
            'total_harga' => 200000,
        ]);
    }

    public function test_bulk_generate_invoices_for_cijambe_sets_date_1_and_sequential_numbers(): void
    {
        $this->put(route('data-user.application-date.update'), [
            'tanggal' => '2026-12-09',
        ]);

        $cijambe1 = $this->createCustomer([
            'id_user' => '2024/DPI/11/0001',
            'nama_pelanggan' => 'Andi Cijambe',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'A-01',
            'no_kontak' => '081200000001',
            'no_tagihan' => '0717/INV-NON/DPI-PM/XI/2026',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
        ]);

        $cijambe2 = $this->createCustomer([
            'id_user' => '2024/DPI/11/0002',
            'nama_pelanggan' => 'Budi Cijambe',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'A-02',
            'no_kontak' => '081200000002',
            'no_tagihan' => '0718/INV-NON/DPI-PM/XI/2026',
            'tgl_tagihan' => '2026-11-01',
            'tgl_jatuh_tempo' => '2026-11-15',
        ]);

        $cijambeNonaktif = $this->createCustomer([
            'id_user' => '2024/DPI/11/0003',
            'nama_pelanggan' => 'Cici Nonaktif',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'A-03',
            'no_kontak' => '081200000003',
            'no_tagihan' => '0716/INV-NON/DPI-PM/XI/2026',
            'status_user' => 'nonaktif',
        ]);

        $retail = $this->createCustomer([
            'id_user' => '2024/DPI/11/0004',
            'nama_pelanggan' => 'Dedi Retail',
            'proyeksi_area' => 'Retail',
            'blok' => null,
            'alamat' => 'Jl. Merdeka 1',
            'no_kontak' => '081200000004',
            'no_tagihan' => '0715/INV-NON/DPI-PM/XI/2026',
        ]);

        $this->get(route('data-user.index'))
            ->assertOk()
            ->assertDontSee('Generate Invoice Semua');

        $this->get(route('data-user.index', ['proyeksi_area' => 'Cijambe']))
            ->assertOk()
            ->assertSee('Generate Invoice Cijambe')
            ->assertSee('Periode Desember 2026')
            ->assertDontSee('gen-periode');

        $this->post(route('data-user.invoices.bulk-generate'), [
            'periode' => '2026-12',
        ])->assertSessionHasErrors('proyeksi_area');

        $this->post(route('data-user.invoices.bulk-generate'), [
            'proyeksi_area' => 'Cijambe',
            'periode' => '2027-01',
        ])->assertRedirect(route('data-user.index', ['proyeksi_area' => 'Cijambe']));

        $invoice1 = DataInvoice::where('id_user', $cijambe1->id_user)
            ->where('periode', '2026-12')
            ->firstOrFail();
        $this->assertSame('0719/INV-NON/DPI-PM/XII/2026', $invoice1->no_tagihan);
        $this->assertSame('2026-12-01', $invoice1->tgl_tagihan->toDateString());
        $this->assertSame('2026-12-15', $invoice1->tgl_jatuh_tempo->toDateString());

        $invoice2 = DataInvoice::where('id_user', $cijambe2->id_user)
            ->where('periode', '2026-12')
            ->firstOrFail();
        $this->assertSame('0720/INV-NON/DPI-PM/XII/2026', $invoice2->no_tagihan);
        $this->assertSame('2026-12-01', $invoice2->tgl_tagihan->toDateString());
        $this->assertSame('2026-12-15', $invoice2->tgl_jatuh_tempo->toDateString());

        $this->assertDatabaseMissing('data_invoice', [
            'id_user' => $cijambeNonaktif->id_user,
            'periode' => '2026-12',
        ]);

        $this->assertDatabaseMissing('data_invoice', [
            'id_user' => $retail->id_user,
            'periode' => '2026-12',
        ]);

        $this->get(route('data-user.invoices', $cijambe1->id_user))
            ->assertOk()
            ->assertSee('Unduh PDF')
            ->assertDontSee('Kirim File PDF ke WA');

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSeeInOrder([
                '0719/INV-NON/DPI-PM/XII/2026',
                'Andi Cijambe',
                '0720/INV-NON/DPI-PM/XII/2026',
                'Budi Cijambe',
            ]);

        $this->get(route('invoices.index', ['q' => '0720']))
            ->assertOk()
            ->assertSee('0720/INV-NON/DPI-PM/XII/2026')
            ->assertSee('Budi Cijambe')
            ->assertDontSee('0719/INV-NON/DPI-PM/XII/2026');

        $this->get(route('invoices.index', ['sort' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder([
                '0720/INV-NON/DPI-PM/XII/2026',
                '0719/INV-NON/DPI-PM/XII/2026',
            ]);
    }

    public function test_import_excel_rejects_invalid_area_package_or_missing_blok(): void
    {
        $file = $this->makeExcelUpload([
            [
                'id_user' => '2026/DPI/12/0020',
                'kode_layanan' => 'CN-100',
                'nama_pelanggan' => 'Salah Cijambe',
                'blok' => '',
                'alamat' => 'Cijambe',
                'no_kontak' => '081200004444',
                'no_tagihan' => 'INV/2026/12/0020',
                'tgl_tagihan' => '2026-12-01',
                'tgl_jatuh_tempo' => '2026-12-15',
                'deskripsi_layanan' => 'Celeste-Net 100 Mbps',
                'nilai' => 450450,
                'ppn' => 49550,
                'harga_sat' => 500000,
                'status_user' => 'aktif',
            ],
        ]);

        try {
            $response = $this->post(route('data-user.import.store'), [
                'file' => $file,
            ]);
        } finally {
            @unlink($file->getRealPath());
        }

        $response->assertRedirect(route('data-user.import'));
        $response->assertSessionHas('import_errors');
        $this->assertDatabaseMissing('data_user', ['id_user' => '2026/DPI/12/0020']);
    }

    public function test_import_client_legacy_excel_format_with_offset_header_and_blank_amounts(): void
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], null, 'A1');
        $sheet->fromArray([
            'No',
            'Nama',
            'Blok',
            'ID PLG',
            'Alamat',
            'No Tagihan',
            'Tgl Tagihan',
            'Periode Tagihan',
            'Tgl JT',
            'Deskripsi',
            'Layanan',
            'Nilai',
            'PPN',
            'Harga Set',
            'Terbilang',
        ], null, 'A2');
        $sheet->fromArray([
            1,
            'Adhy',
            'O-14',
            '2024/DPI/11/0001',
            'Perumahan Cijambe',
            '0694/INV-NON/DPI-PM/XI/2026',
            '01 November 2026',
            'November 2026',
            '15 November 2026',
            'NET NOVEMBER 2026',
            'UrbanLite 15 Mbps',
            100000,
            '',
            '',
            '',
        ], null, 'A3');
        $sheet->fromArray([
            2,
            'Amanda',
            'R-7',
            '2026/DPI/05/0001',
            'Perumahan Cijambe',
            '0695/INV-NON/DPI-PM/XI/2026',
            '01 November 2026',
            'November 2026',
            '15 November 2026',
            'NET NOVEMBER 2026',
            'UrbanLite 10 Mbps',
            '',
            '',
            '',
            'nol',
        ], null, 'A4');

        $path = tempnam(sys_get_temp_dir(), 'legacy-client-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();

        $file = new UploadedFile(
            $path,
            'legacy-client.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );

        try {
            $response = $this->post(route('data-user.import.store'), [
                'file' => $file,
            ]);
        } finally {
            @unlink($path);
        }

        $response->assertRedirect(route('data-user.import'));
        $response->assertSessionHas('success', fn (string $message) => str_contains($message, '2 data dibuat') && str_contains($message, '0 baris dilewati'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2024/DPI/11/0001',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'O-14',
            'no_tagihan' => '0694/INV-NON/DPI-PM/XI/2026',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 100000,
            'harga_sat' => 90090,
            'ppn' => 9910,
            'terbilang' => 'seratus ribu rupiah',
        ]);

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/05/0001',
            'proyeksi_area' => 'Cijambe',
            'blok' => 'R-7',
            'no_tagihan' => '0695/INV-NON/DPI-PM/XI/2026',
            'deskripsi_layanan' => 'UrbanLite 10 Mbps',
            'nilai' => 0,
            'harga_sat' => 0,
            'ppn' => 0,
        ]);
    }

    public function test_destroy_archives_customer_and_preserves_generated_invoice_history(): void
    {
        $layanan = DataLayanan::first();

        $user = DataUser::create([
            'id_user' => '2026/DPI/12/0002',
            'kode_layanan' => $layanan->kode_layanan,
            'proyeksi_area' => 'Retail',
            'nama_pelanggan' => 'Pelanggan Akan Dihapus',
            'blok' => 'B-02',
            'alamat' => 'Cijambe',
            'blok_alamat' => 'B-02 / Cijambe',
            'no_kontak' => '081211112222',
            'no_tagihan' => 'INV/2026/12/0002',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
            'status_user' => 'aktif',
        ]);

        $invoice = DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => '2026-12',
            'no_tagihan' => 'INV/ARSIP/2026/12/0002',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
        ]);
        $invoice->syncItems($user->resolvedItems());

        $response = $this->delete(route('data-user.destroy', '2026/DPI/12/0002'));

        $response->assertRedirect(route('data-user.index'));
        $this->assertSoftDeleted('data_user', ['id_user' => '2026/DPI/12/0002']);
        $this->assertDatabaseHas('data_invoice', [
            'id_invoice' => $invoice->id_invoice,
            'id_user' => '2026/DPI/12/0002',
            'no_tagihan' => 'INV/ARSIP/2026/12/0002',
        ]);
        $this->assertDatabaseHas('data_invoice_items', ['id_invoice' => $invoice->id_invoice]);

        $this->get(route('data-user.invoices', $user->id_user))
            ->assertOk()
            ->assertSee('Akun pelanggan ini telah diarsipkan')
            ->assertSee('INV/ARSIP/2026/12/0002');

        $this->get(route('data-user.invoices.preview', [$user->id_user, '2026-12']))
            ->assertOk()
            ->assertSee('Pelanggan Akan Dihapus');

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('Pelanggan Akan Dihapus')
            ->assertSee('Diarsipkan');
    }

    public function test_store_validation_rejects_invalid_payload(): void
    {
        $response = $this->from(route('data-user.create'))->post(route('data-user.store'), [
            'id_user' => '',
            'kode_layanan' => 'TIDAK-ADA',
            'kategori_layanan' => 'INVALID',
            'kecepatan' => '',
            'nama_pelanggan' => '',
            'proyeksi_area' => '',
            'blok' => '',
            'alamat' => '',
            'no_kontak' => '',
            'email' => 'bukan-email',
            'no_tagihan' => '',
            'tgl_tagihan' => '',
            'tgl_jatuh_tempo' => 'bukan-tanggal',
            'deskripsi_layanan' => '',
            'nilai' => -1,
            'ppn' => -1,
            'harga_sat' => -1,
            'harga_khusus' => -1,
            'status_user' => 'unknown',
        ]);

        $response->assertRedirect(route('data-user.create'));
        $response->assertSessionHasErrors([
            'id_user',
            'kode_layanan',
            'kategori_layanan',
            'kecepatan',
            'nama_pelanggan',
            'proyeksi_area',
            'no_kontak',
            'email',
            'no_tagihan',
            'tgl_tagihan',
            'tgl_jatuh_tempo',
            'deskripsi_layanan',
            'nilai',
            'ppn',
            'harga_sat',
            'harga_khusus',
            'status_user',
        ]);
    }

    private function makeExcelUpload(array $rows): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $fields = array_keys($rows[0] ?? DataUserExcel::COLUMNS);
        $headers = array_map(fn (string $field) => DataUserExcel::COLUMNS[$field] ?? $field, $fields);

        $sheet->fromArray($headers, null, 'A1');

        $rowNumber = 2;

        foreach ($rows as $row) {
            $values = array_map(fn (string $field) => $row[$field] ?? null, $fields);
            $sheet->fromArray($values, null, 'A'.$rowNumber);
            $rowNumber++;
        }

        $path = tempnam(sys_get_temp_dir(), 'data-user-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();

        return new UploadedFile(
            $path,
            'data-user.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );
    }

    private function createCustomer(array $overrides = []): DataUser
    {
        $layanan = DataLayanan::where('kode_layanan', 'UL-15')->firstOrFail();

        return DataUser::create(array_merge([
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => $layanan->kode_layanan,
            'proyeksi_area' => 'Cijambe',
            'nama_pelanggan' => 'Budi Santoso',
            'blok' => 'O-14',
            'alamat' => 'Cijambe',
            'blok_alamat' => 'O-14 / Cijambe',
            'no_kontak' => '081234567890',
            'email' => 'budi@example.com',
            'no_tagihan' => 'INV/2026/12/0001',
            'tgl_tagihan' => '2026-12-01',
            'tgl_jatuh_tempo' => '2026-12-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
            'harga_khusus' => 100000,
            'status_user' => 'aktif',
        ], $overrides));
    }

    private function createInvoiceForTest(
        DataUser $user,
        string $periode,
        string $noTagihan,
        string $statusPembayaran = 'belum_lunas',
    ): DataInvoice {
        return DataInvoice::create([
            'id_user' => $user->id_user,
            'periode' => $periode,
            'no_tagihan' => $noTagihan,
            'tgl_tagihan' => $periode.'-01',
            'tgl_jatuh_tempo' => $periode.'-15',
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'status_pembayaran' => $statusPembayaran,
        ]);
    }
}
