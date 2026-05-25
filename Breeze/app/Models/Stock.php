<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    // Nama tabel (default: 'stocks')
    protected $table = 'stocks';

    // Kolom yang bisa diisi
    protected $fillable = [
        'branch_id',
        'item_id',
        'quantity',
    ];

    /**
     * Relasi ke Branches (stok milik cabang tertentu)
     */
    public function branches()
    {
        return $this->belongsTo(Branches::class);
    }

    /**
     * Relasi ke Item (stok dari barang tertentu)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Relasi ke StockMovement (pergerakan stok barang ini)
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
