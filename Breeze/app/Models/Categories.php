<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    // Nama tabel (opsional, default: 'categories')
    protected $table = 'categories';

    // Kolom yang bisa diisi
    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke Item (satu kategori punya banyak item/barang)
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Relasi ke Branch (jika kategori dihubungkan ke cabang melalui pivot)
     */
    public function branches()
    {
        return $this->belongsToMany(Branches::class, 'branches_category');
    }
}
