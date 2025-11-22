<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Store;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data ringkasan untuk dashboard
        $totalUser = User::count();
        $totalProduct = Product::count();
        
        // Hitung toko yang statusnya 'pending'
        $pendingStores = Store::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalUser', 'totalProduct', 'pendingStores'));
    }
}