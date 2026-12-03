<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    ];

    protected $casts = [
        'tgl_tagihan' => 'date',
        'tgl_jatuh_tempo' => 'date',
        'nilai' => 'decimal:2',
        'ppn' => 'decimal:2',
        'harga_sat' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(DataUser::class, 'id_user', 'id_user');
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
