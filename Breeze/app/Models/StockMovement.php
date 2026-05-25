<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    // Nama tabel (default: 'stock_movements')
    protected $table = 'stock_movements';

    // Kolom yang bisa diisi
    protected $fillable = [
        'stock_id',
        'item_id',
        'movement_type', // misalnya: in, out, transfer
        'quantity',
        'movement_date',
        'description',
    ];

    /**
     * Relasi ke Stock (pergerakan terkait stok tertentu)
     */
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
php artisan
    /**
     * Relasi ke Item (barang yang bergerak)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
