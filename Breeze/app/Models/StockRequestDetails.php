<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockRequestDetail extends Model
{
    use HasFactory;

    // Nama tabel (default: 'stock_request_details')
    protected $table = 'stock_request_details';

    // Kolom yang bisa diisi
    protected $fillable = [
        'stock_request_id',
        'item_id',
        'quantity',
    ];

    /**
     * Relasi ke StockRequest (detail ini milik satu permintaan stok)
     */
    public function stockRequest()
    {
        return $this->belongsTo(StockRequest::class);
    }

    /**
     * Relasi ke Item (barang yang diminta)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
