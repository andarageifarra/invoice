<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataLayanan extends Model
{
    protected $table = 'data_layanan';

    protected $primaryKey = 'kode_layanan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_layanan',
        'kategori_produk',
        'nama_layanan',
        'harga_total',
        'dpp',
        'ppn',
    ];

    protected $casts = [
        'harga_total' => 'decimal:2',
        'dpp' => 'decimal:2',
        'ppn' => 'decimal:2',
    ];

    public function pengguna(): HasMany
    {
        return $this->hasMany(DataUser::class, 'kode_layanan', 'kode_layanan');
    }
}
