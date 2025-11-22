<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category; // <-- 1. Import Model Category

class ProductController extends Controller
{
    /**
     * Menampilkan semua produk (bisa difilter berdasarkan kategori).
     */
    public function index(Request $request)
    {
        // 2. Ambil semua kategori untuk menu filter di atas
        $categories = Category::all();

        // 3. Mulai Query Produk
        $query = Product::query();

        // 4. Cek apakah ada request kategori di URL? (Contoh: /products?category=masker)
        if ($request->has('category')) {
            $categorySlug = $request->query('category');
            $category = Category::where('slug', $categorySlug)->first();

            if ($category) {
                // Jika kategori ketemu, filter produk berdasarkan ID kategori itu
                $query->where('category_id', $category->id);
            }
        }

        // Ambil data produk (get)
        $products = $query->get();

        // 5. Kirim data 'products' DAN 'categories' ke view
        return view('storefront.products.index', compact('products', 'categories'));
    }
}