<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil toko milik user yang sedang login
        $store = Auth::user()->store;

        // Cek ringkasan sederhana
        $totalProducts = $store ? $store->products()->count() : 0;
        
        return view('vendor.dashboard', compact('totalProducts'));
    }
}