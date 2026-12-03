<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'blok_alamat',
        'no_kontak',
        'harga_khusus',
        'status_user',
    ];

    protected $casts = [
        'harga_khusus' => 'decimal:2',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(DataLayanan::class, 'kode_layanan', 'kode_layanan');
    }

    public function hargaBerlaku(): float
    {
        if ($this->harga_khusus !== null) {
            return (float) $this->harga_khusus;
        }

        return (float) ($this->layanan->harga_total ?? 0);
    }
}
