<?php

use Illuminate\Support\Facades\Route;

// --- 1. IMPORT CONTROLLER (Pastikan semua ada di sini) ---

// Storefront (Bagian Depan Toko)
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\OrderController; // Untuk Invoice

// Admin Panel
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\VendorApprovalController;

// Vendor Panel
use App\Http\Controllers\Vendor\DashboardController as VendorDashboard;
use App\Http\Controllers\Vendor\ProductController as VendorProduct;

// Profile (Bawaan Breeze)
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN UTAMA ---
Route::get('/', function () {
    // Bisa diarahkan ke welcome atau langsung ke produk
    return redirect()->route('products.index');
});


// --- DASHBOARD UTAMA (PENGALIHAN) ---
// Middleware 'role_redirect' akan melempar user ke halaman dashboard yang sesuai role-nya
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role_redirect'])->name('dashboard');


// --- TOKO DEPAN (STOREFRONT) ---
// Dapat diakses oleh publik (kecuali checkout & invoice)

// 1. Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 2. Keranjang Belanja
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add')
    ->middleware('auth');
// 1. Update Jumlah (Tambah/Kurang)
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
// 2. Hapus Item
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// 3. Checkout & Invoice (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/invoice/{order}', [OrderController::class, 'show'])->name('invoice.show');
});


// --- ADMIN PANEL ---
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Manajemen Vendor
    Route::get('/vendors', [VendorApprovalController::class, 'index'])->name('vendors');
    Route::patch('/vendors/{store}/approve', [VendorApprovalController::class, 'approve'])->name('vendors.approve');
    Route::patch('/vendors/{store}/reject', [VendorApprovalController::class, 'reject'])->name('vendors.reject');

    // BARU: Manajemen Kategori (Resource)
    // Pastikan Anda nanti membuat Admin\CategoryController
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
});


// --- VENDOR PANEL ---
// Hanya untuk Role: Vendor
Route::middleware(['auth', 'is_vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    
    Route::get('/dashboard', [VendorDashboard::class, 'index'])->name('dashboard');
    
    // Manajemen Produk (CRUD Lengkap)
    Route::resource('products', VendorProduct::class);
});


// --- PROFIL USER (Bawaan Breeze) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- AUTHENTICATION (Login, Register, dll) ---
require __DIR__.'/auth.php';