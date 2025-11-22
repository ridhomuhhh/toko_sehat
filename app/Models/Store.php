<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
// 1. Tambahkan Import Product
use App\Models\Product; 

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // --- 2. TAMBAHKAN FUNGSI INI ---
    /**
     * Relasi: Toko memiliki banyak produk.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    // ------------------------------
}