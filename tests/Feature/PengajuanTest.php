<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\PengajuanDokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_one_period_can_have_multiple_separately_generated_documents(): void
    {
        $this->assertFalse(Schema::hasColumn('pengajuan', 'status'));
        $this->assertFalse(Schema::hasColumn('pengajuan', 'keterangan'));

        $this->get(route('pengajuan.index', ['periode' => '2026-12']))
            ->assertRedirect(route('pengajuan.documents.show', ['pengajuanDokumen' => 1]));

        $firstDocument = PengajuanDokumen::where('periode', '2026-12')->where('nomor', 1)->firstOrFail();
        $this->get(route('pengajuan.documents.show', $firstDocument))
            ->assertOk()
            ->assertSee('Nama Pengajuan')
            ->assertSee('Pengajuan #1')
            ->assertDontSee('Belum ada dokumen pengajuan');

        $this->get(route('pengajuan.index', ['periode' => '2026-12']))
            ->assertRedirect(route('pengajuan.documents.show', $firstDocument));
        $this->assertDatabaseCount('pengajuan_dokumen', 1);

        $this->post(route('pengajuan.documents.items.store', $firstDocument), [
            'minggu' => 1,
            'nama_item' => 'Pembelian Kabel',
            'nominal' => 250000,
        ])->assertRedirect(route('pengajuan.documents.show', $firstDocument));

        $firstItem = $firstDocument->items()->firstOrFail();

        $this->post(route('pengajuan.documents.store'), ['periode' => '2026-12'])
            ->assertRedirect(route('pengajuan.documents.show', ['pengajuanDokumen' => 2]));

        $secondDocument = PengajuanDokumen::where('periode', '2026-12')->where('nomor', 2)->firstOrFail();
        $this->post(route('pengajuan.documents.items.store', $secondDocument), [
            'minggu' => 3,
            'nama_item' => 'Pembelian Printer',
            'nominal' => 800000,
        ])->assertRedirect(route('pengajuan.documents.show', $secondDocument));

        $secondItem = $secondDocument->items()->firstOrFail();

        $this->get(route('pengajuan.pdf.preview', ['dokumen_id' => $firstDocument->id]))
            ->assertOk()
            ->assertSee('Pembelian Kabel')
            ->assertDontSee('Pembelian Printer')
            ->assertSee('250.000')
            ->assertSee('Pengajuan #1');

        $this->post(route('pengajuan.documents.generate', [
            'pengajuanDokumen' => $firstDocument,
            'minggu' => 1,
        ]))
            ->assertRedirect(route('pengajuan.documents.show', [
                'pengajuanDokumen' => $firstDocument,
                'minggu' => 1,
            ]))
            ->assertSessionHas('success', 'Pengajuan #1 berhasil digenerate dan dikunci.');

        $firstDocument->refresh();
        $this->assertNotNull($firstDocument->generated_at);
        $this->assertNull($secondDocument->fresh()->generated_at);

        $this->get(route('pengajuan.documents.show', [
            'pengajuanDokumen' => $firstDocument,
            'minggu' => 1,
        ]))
            ->assertOk()
            ->assertSee('Pembelian Kabel')
            ->assertSee('Terkunci');

        $this->patch(route('pengajuan.update', $firstItem->id), [
            'nominal' => 300000,
        ])->assertRedirect(route('pengajuan.documents.show', $firstDocument))
            ->assertSessionHas('error');

        $this->post(route('pengajuan.documents.items.store', $firstDocument), [
            'minggu' => 2,
            'nama_item' => 'Biaya terkunci',
            'nominal' => 100000,
        ])->assertRedirect(route('pengajuan.documents.show', $firstDocument))
            ->assertSessionHas('error');

        $this->delete(route('pengajuan.destroy', $firstItem->id))
            ->assertRedirect(route('pengajuan.documents.show', $firstDocument))
            ->assertSessionHas('error');

        $this->patch(route('pengajuan.update', $secondItem->id), [
            'nominal' => 850000,
        ])->assertRedirect(route('pengajuan.documents.show', $secondDocument));

        $this->post(route('pengajuan.documents.generate', $secondDocument))
            ->assertRedirect(route('pengajuan.documents.show', $secondDocument))
            ->assertSessionHas('success', 'Pengajuan #2 berhasil digenerate dan dikunci.');

        $this->assertSame(250000.0, (float) $firstItem->fresh()->nominal);
        $this->assertSame(850000.0, (float) $secondItem->fresh()->nominal);
        $this->assertDatabaseCount('pengajuan_dokumen', 2);
        $this->assertDatabaseCount('pengajuan', 2);

        $this->get(route('pengajuan.index', ['periode' => '2026-12', 'riwayat' => 1]))
            ->assertOk()
            ->assertSee('Pengajuan #1')
            ->assertSee('Pengajuan #2')
            ->assertSee('2 dokumen');

        $this->get(route('pengajuan.history'))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('2 pengajuan')
            ->assertSee('href="'.route('pengajuan.index', ['periode' => '2026-12', 'riwayat' => 1]).'"', false);
    }

    public function test_history_groups_generated_documents_by_period_and_omits_drafts(): void
    {
        $novemberDocument = $this->createDocument('2026-11', 1, true);
        $this->createItem($novemberDocument, [
            'minggu' => 2,
            'nama_item' => 'Biaya Perjalanan November',
            'nominal' => 125000,
        ]);

        $decemberDocument = $this->createDocument('2026-12', 1, true);
        $this->createItem($decemberDocument, [
            'minggu' => 1,
            'nama_item' => 'Biaya Perjalanan Desember',
            'nominal' => 175000,
        ]);

        $draftDocument = $this->createDocument('2026-12', 2);

        $this->get(route('pengajuan.history'))
            ->assertOk()
            ->assertSee('November 2026')
            ->assertSee('Desember 2026')
            ->assertSee('1 pengajuan')
            ->assertDontSee('Oktober 2026')
            ->assertSee('href="'.route('pengajuan.index', ['periode' => '2026-12', 'riwayat' => 1]).'"', false);

        $this->get(route('pengajuan.index', ['periode' => '2026-12']))
            ->assertRedirect(route('pengajuan.documents.show', $draftDocument));
        $this->get(route('pengajuan.documents.show', $draftDocument))
            ->assertOk()
            ->assertSee('Draft');

        $this->get(route('pengajuan.index', ['periode' => '2026-12', 'riwayat' => 1]))
            ->assertOk()
            ->assertSee('Pengajuan #1')
            ->assertDontSee('Pengajuan #2')
            ->assertSee('Kembali ke Riwayat');

        $this->get(route('pengajuan.documents.show', [
            'pengajuanDokumen' => $decemberDocument,
            'riwayat' => 1,
        ]))
            ->assertOk()
            ->assertSee('Biaya Perjalanan Desember')
            ->assertSee('href="'.route('pengajuan.index', ['periode' => '2026-12', 'riwayat' => 1]).'"', false);
    }

    public function test_draft_document_items_can_be_updated_deleted_and_exported_as_pdf(): void
    {
        $document = $this->createDocument('2026-12', 1);

        $this->post(route('pengajuan.documents.items.store', $document), [
            'minggu' => 3,
            'nama_item' => 'Pembelian Kabel',
            'satuan' => 'unit',
            'jumlah' => '2.5',
            'nominal' => 250000,
        ])->assertRedirect(route('pengajuan.documents.show', $document));

        $item = $document->items()->firstOrFail();

        $this->patch(route('pengajuan.update', $item->id), [
            'nominal' => 300000,
            'satuan' => 'pcs',
            'jumlah' => '3.5',
        ])->assertRedirect(route('pengajuan.documents.show', $document));

        $item->refresh();
        $this->assertSame(300000.0, (float) $item->nominal);
        $this->assertSame('pcs', $item->satuan);
        $this->assertSame('3.50', $item->jumlah);

        $this->get(route('pengajuan.documents.show', $document))
            ->assertOk()
            ->assertSee('action="'.route('pengajuan.documents.store').'"', false)
            ->assertSee('Pengajuan Baru')
            ->assertSee('aria-label="Buka periode pengajuan"', false)
            ->assertSee('href="'.route('pengajuan.history').'"', false)
            ->assertSee(route('pengajuan.pdf.preview', ['dokumen_id' => $document->id]), false)
            ->assertDontSee('name="status"', false)
            ->assertSee('name="jumlah"', false)
            ->assertDontSee('name="keterangan"', false)
            ->assertSee('form="pengajuan-update-'.$item->id.'"', false);

        $this->get(route('pengajuan.pdf.preview', ['dokumen_id' => $document->id]))
            ->assertOk()
            ->assertSee('PERMOHONAN DANA / PEMINDAHAN DANA')
            ->assertSee('value="'.now()->toDateString().'"', false)
            ->assertSee('Pengajuan #1')
            ->assertSee('Pembelian Kabel')
            ->assertSee('pcs')
            ->assertSee('3.50')
            ->assertDontSee('Minggu 3 - Pembelian Kabel')
            ->assertSee('Bulan / Tanggal')
            ->assertSee('Keterangan')
            ->assertSee('Satuan')
            ->assertSee('Jumlah')
            ->assertSee('Diketahui Oleh')
            ->assertSee('('.str_repeat('.', 60).')')
            ->assertDontSee('Nama / Tanggal')
            ->assertSee('BCA BISINIS')
            ->assertSee('PT.DISTRIBUTION POINT INTERNATIONAL')
            ->assertSee('Mandiri Dalang')
            ->assertSee('130-00-909-908-08')
            ->assertSee('300.000')
            ->assertSee('Tiga ratus ribu rupiah');

        $customDate = '2026-03-15';
        $this->get(route('pengajuan.pdf.preview', [
            'dokumen_id' => $document->id,
            'tanggal' => $customDate,
        ]))
            ->assertOk()
            ->assertSee('15 Maret 2026')
            ->assertSee('value="'.$customDate.'"', false)
            ->assertSee(route('pengajuan.pdf.download', [
                'dokumen_id' => $document->id,
                'tanggal' => $customDate,
            ]), false);

        $this->get(route('pengajuan.pdf.preview', [
            'dokumen_id' => $document->id,
            'tanggal' => 'not-a-date',
        ]))->assertSessionHasErrors('tanggal');

        $pdfResponse = $this->get(route('pengajuan.pdf.download', ['dokumen_id' => $document->id]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertMatchesRegularExpression(
            '/\/MediaBox\s*\[\s*0(?:\.0+)?\s+0(?:\.0+)?\s+5\d{2}(?:\.\d+)?\s+4\d{2}(?:\.\d+)?\s*\]/',
            $pdfResponse->getContent(),
        );
        $this->assertStringContainsString('Calibri', $pdfResponse->getContent());
        $this->assertSame(1, preg_match_all('~\/Type\s+\/Page\b~', $pdfResponse->getContent()));

        $this->delete(route('pengajuan.destroy', $item->id))
            ->assertRedirect(route('pengajuan.documents.show', $document));

        $this->assertDatabaseMissing('pengajuan', ['id' => $item->id]);
    }

    private function createDocument(string $periode, int $nomor, bool $generated = false): PengajuanDokumen
    {
        $document = PengajuanDokumen::factory()->create([
            'periode' => $periode,
            'nomor' => $nomor,
        ]);

        if ($generated) {
            $document->forceFill(['generated_at' => now()])->save();
        }

        return $document->refresh();
    }

    /**
     * @param  array{minggu: int, nama_item: string, nominal: int, satuan?: string, jumlah?: string}  $attributes
     */
    private function createItem(PengajuanDokumen $document, array $attributes): Pengajuan
    {
        return $document->items()->create(array_merge([
            'periode' => $document->periode,
            'is_rutin' => false,
        ], $attributes));
    }
}
