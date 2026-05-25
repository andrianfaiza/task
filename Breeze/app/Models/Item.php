<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Nama tabel (default: 'items')
    protected $table = 'items';

    // Kolom yang bisa diisi
    protected $fillable = [
        'name',
        'category_id',
        'unit_id',
        'description',
    ];

    /**
     * Relasi ke Categories (satu item milik satu kategori)
     */
    public function categories()
    {
        return $this->belongsTo(Categories::class);
    }

    /**
     * Relasi ke Units (satu item menggunakan satu units)
     */
    public function units()
    {
        return $this->belongsTo(Units::class);
    }

    /**
     * Relasi ke Stock (stok barang per cabang)
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Relasi ke StockMovement (pergerakan stok barang ini)
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
