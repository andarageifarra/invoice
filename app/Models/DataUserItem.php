<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataUserItem extends Model
{
    protected $table = 'data_user_items';

    protected $fillable = [
        'id_user',
        'kategori_layanan',
        'kecepatan',
        'deskripsi_layanan',
        'kuantiti',
        'harga_satuan',
        'total_harga',
        'sort_order',
    ];

    protected $casts = [
        'kuantiti' => 'integer',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(DataUser::class, 'id_user', 'id_user');
    }
}
