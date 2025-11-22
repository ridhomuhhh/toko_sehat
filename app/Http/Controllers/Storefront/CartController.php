<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // <-- Pastikan Import Model Product ada

class CartController extends Controller
{
    /**
     * Menambahkan produk ke keranjang (session).
     */
    public function add(Request $request, Product $product)
    {
        // --- VALIDASI STOK AWAL ---
        // Jika stok di database kurang dari 1 (habis), tolak.
        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Maaf, stok produk ini sudah habis!');
        }

        // 1. Ambil keranjang dari session, atau buat array kosong jika belum ada
        $cart = $request->session()->get('cart', []);

        // 2. Cek apakah produk sudah ada di keranjang?
        if (isset($cart[$product->id])) {
            
            // --- VALIDASI TAMBAHAN SAAT MENAMBAH JUMLAH ---
            // Cek jika user menambah melebihi stok yang ada di database
            if ($cart[$product->id]['quantity'] + 1 > $product->stock) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk menambah jumlah!');
            }

            // Jika aman, tambahkan quantity
            $cart[$product->id]['quantity']++;
        
        } else {
            // Jika belum ada, tambahkan produk baru ke keranjang
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
            ];
        }

        // 3. Simpan kembali keranjang ke session
        $request->session()->put('cart', $cart);

        // 4. Kembali ke halaman produk dengan pesan sukses
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Menampilkan halaman keranjang belanja.
     */
    public function index(Request $request)
    {
        // Ambil keranjang dari session
        $cart = $request->session()->get('cart', []);

        // Kirim data keranjang ke view
        return view('storefront.cart.index', ['cart' => $cart]);
    }

    /**
     * Update jumlah item di keranjang (Tambah / Kurang).
     */
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');

        // Cek apakah item benar-benar ada di keranjang
        if(isset($cart[$id])) {
            
            // SKENARIO 1: Tombol Tambah (+) Ditekan
            if($request->action == 'increase') {
                // Cek Stok Database dulu sebelum menambah
                $product = Product::find($id);
                
                // Validasi: Apakah stok cukup?
                // Jika produk ditemukan DAN jumlah di keranjang masih lebih kecil dari stok asli
                if($product && $cart[$id]['quantity'] < $product->stock) {
                    $cart[$id]['quantity']++;
                } else {
                    return redirect()->back()->with('error', 'Stok maksimal tercapai, tidak bisa menambah lagi!');
                }
            } 
            
            // SKENARIO 2: Tombol Kurang (-) Ditekan
            else if($request->action == 'decrease') {
                // Validasi: Jumlah minimal adalah 1, tidak boleh jadi 0 di sini
                if($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                }
            }
            
            // Simpan perubahan ke session
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui!');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function remove($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            unset($cart[$id]); // Hapus item dari array session
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}