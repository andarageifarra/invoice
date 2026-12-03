<?php

namespace Tests\Feature;

use App\Models\DataInvoice;
use App\Models\DataLayanan;
use App\Models\DataUser;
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

    public function test_create_page_suggests_next_id_and_lists_packages(): void
    {
        $this->get(route('data-user.create'))
            ->assertOk()
            ->assertSee(now()->format('Y').'/DPI/'.now()->format('m').'/0001')
            ->assertSee('UrbanLite 15 Mbps');
    }

    public function test_show_page_displays_customer_detail_and_actions(): void
    {
        $user = $this->createCustomer();

        $this->get(route('data-user.show', $user->id_user))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Detail Tagihan')
            ->assertSee('Harga SET')
            ->assertSee('Edit Data')
            ->assertSee('Hapus Data')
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
            ->assertSee('Aktif')
            ->assertSee('Belum dibuat')
            ->assertSee('Buat Invoice Periode Ini')
            ->assertSee('wa.me/6281234567890')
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
            'no_tagihan' => 'INV/2027/01/0001',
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
            'nilai' => 193693.69,
            'ppn' => 21306.31,
            'harga_sat' => 215000,
            'terbilang' => 'seratus lima puluh ribu rupiah',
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
                'kode_layanan' => 'UL-20',
                'nama_pelanggan' => 'Budi Diimport',
                'blok' => 'O-99',
                'alamat' => 'Retail',
                'no_kontak' => '081200000001',
                'email' => 'budi.import@example.com',
                'no_tagihan' => $existing->no_tagihan,
                'tgl_tagihan' => '2026-12-05',
                'tgl_jatuh_tempo' => '2026-12-19',
                'deskripsi_layanan' => 'UrbanLite 20 Mbps',
                'nilai' => 180180,
                'ppn' => 19820,
                'harga_sat' => 200000,
                'terbilang' => '',
                'harga_khusus' => '',
                'status_user' => 'aktif',
            ],
            [
                'id_user' => '2026/DPI/12/0002',
                'kode_layanan' => 'UL-15',
                'nama_pelanggan' => 'Siti Diimport',
                'blok' => 'A-01',
                'alamat' => 'Celeste',
                'no_kontak' => '081200000002',
                'email' => 'siti.import@example.com',
                'no_tagihan' => 'INV/2026/12/0002',
                'tgl_tagihan' => '2026-12-06',
                'tgl_jatuh_tempo' => '2026-12-20',
                'deskripsi_layanan' => 'UrbanLite 15 Mbps',
                'nilai' => 135135,
                'ppn' => 14865,
                'harga_sat' => 150000,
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
            'kode_layanan' => 'UL-20',
            'nama_pelanggan' => 'Budi Diimport',
            'blok' => 'O-99',
            'alamat' => 'Retail',
            'proyeksi_area' => 'Retail',
            'blok_alamat' => 'O-99 / Retail',
            'terbilang' => 'dua ratus ribu rupiah',
        ]);

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0002',
            'kode_layanan' => 'UL-15',
            'nama_pelanggan' => 'Siti Diimport',
            'blok' => 'A-01',
            'alamat' => 'Celeste',
            'proyeksi_area' => 'Celeste',
            'blok_alamat' => 'A-01 / Celeste',
            'no_tagihan' => 'INV/2026/12/0002',
            'terbilang' => 'seratus lima puluh ribu rupiah',
        ]);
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
            'blok' => 'O-15',
            'alamat' => 'Retail',
            'no_kontak' => '081234567891',
            'email' => 'budi.baru@example.com',
            'no_tagihan' => $user->no_tagihan,
            'tgl_tagihan' => '2026-12-02',
            'tgl_jatuh_tempo' => '2026-12-16',
            'deskripsi_layanan' => 'UrbanLite 20 Mbps',
            'nilai' => 180180,
            'ppn' => 19820,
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
            'blok' => 'O-15',
            'alamat' => 'Retail',
            'proyeksi_area' => 'Retail',
            'blok_alamat' => 'O-15 / Retail',
            'no_tagihan' => 'INV/2026/12/0001',
            'harga_khusus' => null,
            'terbilang' => 'dua ratus ribu rupiah',
            'status_user' => 'nonaktif',
        ]);
    }

    public function test_store_persists_customer_with_standard_price(): void
    {
        $layanan = DataLayanan::where('kode_layanan', 'UL-15')->firstOrFail();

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
            'deskripsi_layanan' => 'UrbanLite 15 Mbps',
            'nilai' => 135135,
            'ppn' => 14865,
            'harga_sat' => 150000,
            'terbilang' => '',
            'harga_khusus' => '',
            'status_user' => 'aktif',
        ]);

        $response->assertRedirect(route('data-user.index'));

        $this->assertDatabaseHas('data_user', [
            'id_user' => '2026/DPI/12/0001',
            'kode_layanan' => 'UL-15',
            'proyeksi_area' => 'Celeste',
            'blok' => 'A-01',
            'alamat' => 'Celeste',
            'blok_alamat' => 'A-01 / Celeste',
            'email' => 'siti@example.com',
            'no_tagihan' => 'INV/2026/12/0001',
            'harga_khusus' => null,
            'terbilang' => 'seratus lima puluh ribu rupiah',
            'status_user' => 'aktif',
        ]);
    }

    public function test_destroy_deletes_customer(): void
    {
        $layanan = DataLayanan::first();

        DataUser::create([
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

        $response = $this->delete(route('data-user.destroy', '2026/DPI/12/0002'));

        $response->assertRedirect(route('data-user.index'));
        $this->assertDatabaseMissing('data_user', ['id_user' => '2026/DPI/12/0002']);
    }

    public function test_store_validation_rejects_invalid_payload(): void
    {
        $response = $this->from(route('data-user.create'))->post(route('data-user.store'), [
            'id_user' => '',
            'kode_layanan' => 'TIDAK-ADA',
            'nama_pelanggan' => '',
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
            'nama_pelanggan',
            'blok',
            'alamat',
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
        $fields = array_keys(DataUserExcel::COLUMNS);

        $sheet->fromArray(array_values(DataUserExcel::COLUMNS), null, 'A1');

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
}
