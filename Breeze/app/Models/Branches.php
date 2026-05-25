<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branches extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika sesuai konvensi)
    protected $table = 'branches';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'name',
        'address',
        'phone',
    ];

    /**
     * Relasi ke Categories (misalnya satu branch punya banyak kategori)
     */
    public function categories()
    {
        return $this->hasMany(Categories::class);
    }

    /**
     * Relasi ke Stock (stok barang di cabang ini)
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Relasi ke StockRequest (permintaan stok dari cabang ke pusat)
     */
    public function stockRequests()
    {
        return $this->hasMany(StockRequest::class);
    }
}
