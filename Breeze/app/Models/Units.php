<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Units extends Model
{
    use HasFactory;

    // Nama tabel (default: 'units')
    protected $table = 'units';

    // Kolom yang bisa diisi
    protected $fillable = [
        'name',
        'symbol', // misalnya "kg", "pcs", "liter"
    ];

    /**
     * Relasi ke Item (satu unit bisa dipakai oleh banyak item)
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
