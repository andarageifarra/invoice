<?php

namespace App\Models;

use App\Support\Terbilang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\URL;

class DataInvoice extends Model
{
    protected $table = 'data_invoice';

    protected $primaryKey = 'id_invoice';

    protected $fillable = [
        'id_user',
        'periode',
        'no_tagihan',
        'tgl_tagihan',
        'tgl_jatuh_tempo',
        'deskripsi_layanan',
        'nilai',
        'ppn',
        'harga_sat',
        'terbilang',
        'status_pembayaran',
        'tgl_bayar',
        'catatan_pembayaran',
    ];

    protected $casts = [
        'tgl_tagihan' => 'date',
        'tgl_jatuh_tempo' => 'date',
        'tgl_bayar' => 'datetime',
        'nilai' => 'decimal:2',
        'ppn' => 'decimal:2',
        'harga_sat' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(DataUser::class, 'id_user', 'id_user');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DataInvoiceItem::class, 'id_invoice', 'id_invoice')->orderBy('sort_order');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function syncItems(array $items): void
    {
        $normalized = DataUser::normalizeServiceItems($items);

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
            return $this->items->map(fn (DataInvoiceItem $item) => [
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
            'kategori_layanan' => null,
            'kecepatan' => null,
            'deskripsi_layanan' => $this->deskripsi_layanan ?: 'Layanan Internet',
            'kuantiti' => 1,
            'harga_satuan' => $hargaSat,
            'total_harga' => $hargaSat,
        ]];
    }

    public function getIsLunasAttribute(): bool
    {
        return $this->status_pembayaran === 'lunas';
    }

    public function signedPdfUrl(): string
    {
        return URL::signedRoute('invoice.signed-pdf', ['invoice' => $this->id_invoice]);
    }

    public function getTglBayarFormattedAttribute(): ?string
    {
        return self::formatTanggal($this->tgl_bayar);
    }

    /**
     * Sinkronkan data tagihan pada DataUser ke tabel data_invoice secara aman.
     */
    public static function syncFromUser(DataUser $user): void
    {
        if (! $user->no_tagihan || ! $user->tgl_tagihan) {
            return;
        }

        $periode = $user->tgl_tagihan->format('Y-m');
        $user->loadMissing('layanan');

        $hargaSat = (float) ($user->harga_sat ?? $user->layanan?->dpp ?? 0);
        $ppn = (float) ($user->ppn ?? $user->layanan?->ppn ?? 0);
        $nilai = (float) ($user->nilai ?? ($hargaSat + $ppn));
        $attributes = [
            'tgl_tagihan' => $user->tgl_tagihan->toDateString(),
            'tgl_jatuh_tempo' => ($user->tgl_jatuh_tempo ?? $user->tgl_tagihan)->toDateString(),
            'deskripsi_layanan' => $user->deskripsi_layanan ?: ($user->layanan?->nama_layanan ?? 'Layanan Internet'),
            'nilai' => $nilai,
            'ppn' => $ppn,
            'harga_sat' => $hargaSat,
            'terbilang' => $user->terbilang ?: Terbilang::rupiah($nilai),
        ];

        $existingByNo = self::query()
            ->where('no_tagihan', $user->no_tagihan)
            ->first();

        if ($existingByNo !== null) {
            if ($existingByNo->id_user !== $user->id_user) {
                return;
            }

            $periodConflict = self::query()
                ->where('id_user', $user->id_user)
                ->where('periode', $periode)
                ->where('id_invoice', '!=', $existingByNo->id_invoice)
                ->exists();

            if (! $periodConflict) {
                $attributes['periode'] = $periode;
            }

            $existingByNo->update($attributes);
            $existingByNo->syncItems($user->resolvedItems());

            return;
        }

        $invoice = self::updateOrCreate(
            [
                'id_user' => $user->id_user,
                'periode' => $periode,
            ],
            array_merge($attributes, [
                'no_tagihan' => $user->no_tagihan,
            ]),
        );

        $invoice->syncItems($user->resolvedItems());
    }

    public function getPeriodeLabelAttribute(): string
    {
        return self::periodeLabel($this->periode);
    }

    public function getTglTagihanFormattedAttribute(): ?string
    {
        return self::formatTanggal($this->tgl_tagihan);
    }

    public function getTglJatuhTempoFormattedAttribute(): ?string
    {
        return self::formatTanggal($this->tgl_jatuh_tempo);
    }

    public function getIsPastAttribute(): bool
    {
        return $this->periode < now()->format('Y-m');
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->periode === now()->format('Y-m');
    }

    public static function periodeLabel(string $periode): string
    {
        [$tahun, $bulan] = array_pad(explode('-', $periode), 2, null);

        return self::namaBulan((int) $bulan).' '.$tahun;
    }

    public static function formatTanggal($tanggal): ?string
    {
        if (! $tanggal) {
            return null;
        }

        return $tanggal->format('j').' '.self::namaBulan((int) $tanggal->format('n')).' '.$tanggal->format('Y');
    }

    private static function namaBulan(int $bulan): string
    {
        return [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ][$bulan] ?? '';
    }
}
