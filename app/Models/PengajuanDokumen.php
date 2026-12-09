<?php

namespace App\Models;

use Database\Factories\PengajuanDokumenFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanDokumen extends Model
{
    /** @use HasFactory<PengajuanDokumenFactory> */
    use HasFactory;

    protected $table = 'pengajuan_dokumen';

    protected $fillable = [
        'periode',
        'nomor',
    ];

    protected $casts = [
        'nomor' => 'integer',
        'generated_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Pengajuan::class);
    }
}
