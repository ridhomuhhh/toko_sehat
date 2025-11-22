<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
// Import Model
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik vendor ini.
     */
    public function index()
    {
        // 1. Ambil toko milik user yang sedang login
        $store = Auth::user()->store;

        // 2. Jika user belum punya toko (safety check), kembalikan list kosong atau error
        if (!$store) {
            return redirect()->back()->with('error', 'Anda belum memiliki toko aktif.');
        }
        
        // 3. Ambil produk HANYA dari toko ini
        $products = Product::where('store_id', $store->id)->get();

        return view('vendor.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        // Kirim data kategori ke view untuk dropdown
        $categories = Category::all();
        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Siapkan data
        $data = $request->all();
        
        // 3. Set otomatis ID Toko (ambil dari user yang login)
        $data['store_id'] = Auth::user()->store->id;

        // 4. Upload Gambar (Jika ada)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // 5. Simpan ke Database
        Product::create($data);

        return redirect()->route('vendor.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        // KEAMANAN: Pastikan vendor hanya mengedit produk miliknya sendiri
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403, 'Akses Ditolak: Ini bukan produk Anda.');
        }

        $categories = Category::all();
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    /**
     * Menyimpan perubahan produk (Update).
     */
    public function update(Request $request, Product $product)
    {
        // KEAMANAN: Pastikan vendor hanya update produk miliknya
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403, 'Akses Ditolak.');
        }

        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // 2. Cek Upload Gambar Baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // 3. Update Database
        $product->update($data);

        return redirect()->route('vendor.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        // KEAMANAN: Pastikan vendor hanya menghapus produk miliknya
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403, 'Akses Ditolak.');
        }

        // Hapus gambar dari storage jika ada
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('vendor.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}