<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Import Model yang berhubungan
use App\Models\Category;
use App\Models\Store;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    /**
     * Relasi: Produk milik satu Kategori.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Produk milik satu Toko (Store).
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}