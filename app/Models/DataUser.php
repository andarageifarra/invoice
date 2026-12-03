<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataUser extends Model
{
    protected $table = 'data_user';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'kode_layanan',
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

    public function hargaBerlaku(): float
    {
        if ($this->harga_khusus !== null) {
            return (float) $this->harga_khusus;
        }

        return (float) ($this->layanan->harga_total ?? 0);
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
}
