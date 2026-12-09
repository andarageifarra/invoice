<?php

namespace App\Models;

use App\Support\Terbilang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataUser extends Model
{
    use SoftDeletes;

    public const AREA_DEFAULT_SERVICE = [
        'Cijambe' => 'UrbanLite',
        'Celeste' => 'Celeste-Net',
    ];

    public const SERVICE_OPTIONS = [
        'UrbanMax',
        'Celeste-Net',
        'UrbanLite',
    ];

    public const BILLING_RULES = [
        'Celeste' => [
            'buat_invoice' => '< Tgl 15 Bln Berjalan',
            'kirim_invoice' => 'Tgl 15 Bln Berjalan',
            'reminder' => 'H - 3, 2, 1',
            'kanal' => 'WhatsApp',
            'send_day' => 15,
        ],
        'Cijambe' => [
            'buat_invoice' => 'Akhir bulan',
            'kirim_invoice' => 'Tgl 1',
            'reminder' => 'H - 3, 2, 1',
            'kanal' => 'WhatsApp',
            'send_day' => 1,
        ],
        'Retail' => [
            'buat_invoice' => '< Tgl 25 Bln Berjalan',
            'kirim_invoice' => 'Tgl 25 Bln Berjalan',
            'reminder' => 'H - 3, 2, 1',
            'kanal' => '1. WhatsApp, 2. Email (Sewa Ruangan)',
            'send_day' => 25,
        ],
    ];

    protected $table = 'data_user';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'kode_layanan',
        'kategori_layanan',
        'kecepatan',
        'proyeksi_area',
        'nama_pelanggan',
        'blok',
        'alamat',
        'blok_alamat',
        'no_kontak',
        'email',
        'no_tagihan',
        'tgl_tagihan',
        'tgl_jatuh_tempo',
        'deskripsi_layanan',
        'nilai',
        'ppn',
        'harga_sat',
        'terbilang',
        'harga_khusus',
        'status_user',
    ];

    protected $casts = [
        'harga_khusus' => 'decimal:2',
        'nilai' => 'decimal:2',
        'ppn' => 'decimal:2',
        'harga_sat' => 'decimal:2',
        'tgl_tagihan' => 'date',
        'tgl_jatuh_tempo' => 'date',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(DataLayanan::class, 'kode_layanan', 'kode_layanan');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(DataInvoice::class, 'id_user', 'id_user');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DataUserItem::class, 'id_user', 'id_user')->orderBy('sort_order');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function syncItems(array $items): void
    {
        $normalized = self::normalizeServiceItems($items);

        $this->items()->delete();

        foreach ($normalized as $item) {
            $this->items()->create($item);
        }
    }

    /**
     * @return array<int, array{kategori_layanan: ?string, kecepatan: ?string, deskripsi_layanan: string, kuantiti: int, harga_satuan: float, total_harga: float}>
     */
    public function resolvedItems(): array
    {
        $this->loadMissing('items');

        if ($this->items->isNotEmpty()) {
            return $this->items->map(fn (DataUserItem $item) => [
                'kategori_layanan' => $item->kategori_layanan,
                'kecepatan' => $item->kecepatan,
                'deskripsi_layanan' => $item->deskripsi_layanan,
                'kuantiti' => (int) $item->kuantiti,
                'harga_satuan' => (float) $item->harga_satuan,
                'total_harga' => (float) $item->total_harga,
            ])->all();
        }

        $hargaSat = (float) ($this->harga_sat ?? 0);

        return [[
            'kategori_layanan' => $this->kategori_layanan,
            'kecepatan' => $this->kecepatan,
            'deskripsi_layanan' => $this->nama_layanan_tampil !== '-' ? $this->nama_layanan_tampil : 'Layanan Internet',
            'kuantiti' => 1,
            'harga_satuan' => $hargaSat,
            'total_harga' => $hargaSat,
        ]];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array{kategori_layanan: ?string, kecepatan: ?string, deskripsi_layanan: string, kuantiti: int, harga_satuan: float, total_harga: float, sort_order: int}>
     */
    public static function normalizeServiceItems(array $items): array
    {
        $normalized = [];

        foreach (array_values($items) as $index => $item) {
            $kategori = trim((string) ($item['kategori_layanan'] ?? ''));
            $kecepatan = self::formatKecepatan($item['kecepatan'] ?? null);
            $deskripsi = trim((string) ($item['deskripsi_layanan'] ?? ''));

            if ($deskripsi === '' && $kategori !== '') {
                $deskripsi = trim($kategori.' '.($kecepatan ?? ''));
            }

            if ($deskripsi === '') {
                continue;
            }

            if ($kategori === '') {
                $kategori = self::extractKategoriFromDeskripsi($deskripsi) ?? '';
            }

            if ($kecepatan === null && $kategori !== '') {
                $kecepatan = self::formatKecepatan(trim(str_ireplace($kategori, '', $deskripsi)));
            }

            $kuantiti = max(1, (int) ($item['kuantiti'] ?? 1));
            $hargaSatuan = max(0, (float) ($item['harga_satuan'] ?? 0));
            $totalHarga = round($kuantiti * $hargaSatuan, 2);

            $normalized[] = [
                'kategori_layanan' => $kategori !== '' ? $kategori : null,
                'kecepatan' => $kecepatan,
                'deskripsi_layanan' => $deskripsi,
                'kuantiti' => $kuantiti,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga,
                'sort_order' => $index,
            ];
        }

        return $normalized;
    }

    public function hargaBerlaku(): float
    {
        if ($this->harga_khusus !== null) {
            return (float) $this->harga_khusus;
        }

        if ($this->nilai !== null) {
            return (float) $this->nilai;
        }

        if ($this->harga_sat !== null) {
            return (float) $this->harga_sat;
        }

        return (float) ($this->layanan->harga_total ?? 0);
    }

    public function getNamaLayananTampilAttribute(): string
    {
        $deskripsi = trim((string) ($this->deskripsi_layanan ?? ''));

        if ($deskripsi !== '') {
            return $deskripsi;
        }

        $dariKategori = trim((string) (($this->kategori_layanan ?? '').' '.($this->kecepatan ?? '')));

        if ($dariKategori !== '') {
            return $dariKategori;
        }

        return $this->layanan?->nama_layanan ?? '-';
    }

    public function getKategoriLayananTampilAttribute(): string
    {
        return $this->kategori_layanan ?: ($this->layanan?->kategori_produk ?? '-');
    }

    public function getPeriodeTagihanAttribute(): ?string
    {
        if (! $this->tgl_tagihan) {
            return null;
        }

        return $this->namaBulan((int) $this->tgl_tagihan->format('n')).' '.$this->tgl_tagihan->format('Y');
    }

    public function getTglTagihanFormattedAttribute(): ?string
    {
        return $this->formatTanggal($this->tgl_tagihan);
    }

    public function getTglJatuhTempoFormattedAttribute(): ?string
    {
        return $this->formatTanggal($this->tgl_jatuh_tempo);
    }

    private function formatTanggal($tanggal): ?string
    {
        if (! $tanggal) {
            return null;
        }

        return $tanggal->format('j').' '.$this->namaBulan((int) $tanggal->format('n')).' '.$tanggal->format('Y');
    }

    private function namaBulan(int $bulan): string
    {
        return [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ][$bulan] ?? '';
    }

    public function getAlamatLengkapAttribute(): string
    {
        $alamat = trim((string) ($this->alamat ?? ''));

        if ($alamat !== '') {
            return $alamat;
        }

        return trim((string) ($this->blok_alamat ?? ''));
    }

    public static function areaRequiresBlok(?string $area): bool
    {
        return in_array($area, ['Cijambe', 'Celeste'], true);
    }

    public static function requiredKategoriForArea(?string $area): ?string
    {
        return self::AREA_DEFAULT_SERVICE[$area] ?? null;
    }

    /**
     * @return array{buat_invoice: string, kirim_invoice: string, reminder: string, kanal: string, send_day: int}|null
     */
    public static function billingRuleForArea(?string $area): ?array
    {
        return self::BILLING_RULES[$area] ?? null;
    }

    public static function parseAreaFromText(?string $text): ?string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return null;
        }

        if (stripos($text, 'cijambe') !== false) {
            return 'Cijambe';
        }

        if (stripos($text, 'celeste') !== false) {
            return 'Celeste';
        }

        if (stripos($text, 'retail') !== false) {
            return 'Retail';
        }

        return null;
    }

    public static function formatKecepatan(?string $kecepatan): ?string
    {
        $kecepatan = trim((string) $kecepatan);

        if ($kecepatan === '') {
            return null;
        }

        if (preg_match('/^\d+(?:[.,]\d+)?$/', $kecepatan)) {
            return $kecepatan.' Mbps';
        }

        return $kecepatan;
    }

    public static function extractKategoriFromDeskripsi(?string $deskripsi): ?string
    {
        $deskripsi = trim((string) $deskripsi);

        if ($deskripsi === '') {
            return null;
        }

        $categories = array_unique(array_merge(
            self::SERVICE_OPTIONS,
            DataLayanan::query()->pluck('kategori_produk')->all(),
        ));

        foreach ($categories as $category) {
            if (stripos($deskripsi, $category) === 0) {
                return $category;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeBillingAttributes(array $data): array
    {
        $area = trim((string) ($data['proyeksi_area'] ?? $data['alamat'] ?? ''));
        $data['proyeksi_area'] = $area;

        if (self::areaRequiresBlok($area)) {
            $blok = trim((string) ($data['blok'] ?? ''));
            $data['blok'] = $blok;
            $data['alamat'] = $area;
            $data['blok_alamat'] = $blok.' / '.$area;
        } else {
            $alamatManual = trim((string) ($data['alamat'] ?? ''));
            $data['blok'] = null;
            $data['alamat'] = $alamatManual !== '' ? $alamatManual : $area;
            $data['blok_alamat'] = $data['alamat'];
        }

        $kodeLayanan = trim((string) ($data['kode_layanan'] ?? ''));
        $kategoriLayanan = trim((string) ($data['kategori_layanan'] ?? ''));
        $kecepatan = self::formatKecepatan($data['kecepatan'] ?? null);
        $deskripsi = trim((string) ($data['deskripsi_layanan'] ?? ''));

        if ($kodeLayanan !== '') {
            $paket = DataLayanan::find($kodeLayanan);

            if ($paket) {
                if ($kategoriLayanan === '') {
                    $kategoriLayanan = $paket->kategori_produk;
                }

                if ($kecepatan === null) {
                    $parsedSpeed = trim(str_ireplace($paket->kategori_produk, '', $paket->nama_layanan));
                    $kecepatan = $parsedSpeed !== '' ? $parsedSpeed : null;
                }

                if ($deskripsi === '') {
                    $deskripsi = $paket->nama_layanan;
                }
            }
        }

        if ($kategoriLayanan === '' && $deskripsi !== '') {
            $kategoriLayanan = self::extractKategoriFromDeskripsi($deskripsi) ?? '';
        }

        if ($kecepatan === null && $kategoriLayanan !== '' && $deskripsi !== '') {
            $parsedSpeed = trim(str_ireplace($kategoriLayanan, '', $deskripsi));
            $kecepatan = self::formatKecepatan($parsedSpeed);
        }

        if ($deskripsi === '' && $kategoriLayanan !== '') {
            $deskripsi = trim($kategoriLayanan.' '.($kecepatan ?? ''));
        }

        if ($kodeLayanan === '' && $deskripsi !== '') {
            $kodeLayanan = (string) (DataLayanan::query()
                ->whereRaw('LOWER(nama_layanan) = ?', [strtolower($deskripsi)])
                ->value('kode_layanan') ?? '');
        }

        $items = isset($data['items']) && is_array($data['items'])
            ? self::normalizeServiceItems($data['items'])
            : [];

        if ($items !== []) {
            $data['items'] = $items;
            $first = $items[0];
            $kategoriLayanan = $first['kategori_layanan'] ?? $kategoriLayanan;
            $kecepatan = $first['kecepatan'] ?? $kecepatan;
            $deskripsi = count($items) > 1
                ? implode(', ', array_map(
                    fn (array $item) => $item['deskripsi_layanan'].($item['kuantiti'] > 1 ? " ({$item['kuantiti']}x)" : ''),
                    $items
                ))
                : $first['deskripsi_layanan'];
            $data['harga_sat'] = round(array_sum(array_column($items, 'total_harga')), 2);
        }

        $data['kode_layanan'] = $kodeLayanan !== '' ? $kodeLayanan : null;
        $data['kategori_layanan'] = $kategoriLayanan !== '' ? $kategoriLayanan : null;
        $data['kecepatan'] = $kecepatan;
        $data['deskripsi_layanan'] = $deskripsi;

        if (! isset($data['harga_khusus']) || $data['harga_khusus'] === '' || $data['harga_khusus'] === null) {
            $data['harga_khusus'] = null;
        }

        $hargaSat = $data['harga_sat'] ?? null;
        $ppn = $data['ppn'] ?? null;
        $nilai = $data['nilai'] ?? null;

        if ($nilai !== null && $nilai !== '' && ($hargaSat === null || $hargaSat === '') && ($ppn === null || $ppn === '')) {
            $nilaiFloat = (float) $nilai;
            $hargaSat = round($nilaiFloat / 1.11);
            $ppn = $nilaiFloat - $hargaSat;
        }

        $hargaSatFloat = (float) ($hargaSat ?? 0);
        $ppnFloat = (float) ($ppn ?? 0);
        $data['harga_sat'] = $hargaSatFloat;
        $data['ppn'] = $ppnFloat;

        if ($nilai === null || $nilai === '') {
            $data['nilai'] = $hargaSatFloat + $ppnFloat;
        }

        $nilaiFinal = (float) $data['nilai'];

        if (! isset($data['email']) || $data['email'] === '') {
            $data['email'] = null;
        }

        if (! isset($data['terbilang']) || $data['terbilang'] === '') {
            $data['terbilang'] = Terbilang::rupiah($nilaiFinal);
        }

        return $data;
    }
}
