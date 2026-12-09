<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = [
        'pengajuan_dokumen_id',
        'periode',
        'minggu',
        'nama_item',
        'satuan',
        'jumlah',
        'nominal',
        'tgl_jatuh_tempo',
        'tgl_bayar',
        'is_rutin',
    ];

    protected $casts = [
        'minggu' => 'integer',
        'jumlah' => 'decimal:2',
        'nominal' => 'decimal:2',
        'tgl_jatuh_tempo' => 'date',
        'tgl_bayar' => 'date',
        'is_rutin' => 'boolean',
        'generated_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(PengajuanDokumen::class, 'pengajuan_dokumen_id');
    }
}
