<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataInvoiceItem extends Model
{
    protected $table = 'data_invoice_items';

    protected $fillable = [
        'id_invoice',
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

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(DataInvoice::class, 'id_invoice', 'id_invoice');
    }
}
