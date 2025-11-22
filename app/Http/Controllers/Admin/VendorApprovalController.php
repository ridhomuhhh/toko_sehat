<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store; // <-- Import Model Store

class VendorApprovalController extends Controller
{
    /**
     * Menampilkan daftar toko yang menunggu persetujuan (pending).
     */
    public function index()
    {
        // Ambil toko dengan status 'pending', beserta data user pemiliknya
        $pendingStores = Store::with('user')
                              ->where('status', 'pending')
                              ->get();

        return view('admin.vendors', compact('pendingStores'));
    }

    /**
     * Menyetujui toko (Ubah status jadi 'approved').
     */
    public function approve(Store $store)
    {
        $store->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Toko berhasil disetujui! Vendor kini bisa berjualan.');
    }

    /**
     * Menolak toko (Ubah status jadi 'rejected' atau hapus).
     */
    public function reject(Store $store)
    {
        // Kita ubah status jadi rejected (atau bisa juga $store->delete() jika ingin dihapus)
        $store->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Permohonan toko ditolak.');
    }
}