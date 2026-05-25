<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockRequest extends Model
{
    use HasFactory;

    // Nama tabel (default: 'stock_requests')
    protected $table = 'stock_requests';

    // Kolom yang bisa diisi
    protected $fillable = [
        'branch_id',
        'status',     // misalnya: pending, approved, rejected
        'requested_at',
    ];

    /**
     * Relasi ke Branches (permintaan stok berasal dari cabang tertentu)
     */
    public function branches()
    {
        return $this->belongsTo(Branches::class);
    }

    /**
     * Relasi ke StockRequestDetail (detail barang yang diminta)
     */
    public function details()
    {
        return $this->hasMany(StockRequestDetail::class);
    }
}
