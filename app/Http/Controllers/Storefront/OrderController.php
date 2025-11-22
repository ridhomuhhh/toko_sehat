<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menampilkan detail invoice/order di layar.
     */
    public function show(Order $order)
    {
        // KEAMANAN PENTING:
        // Pastikan user yang login HANYA bisa melihat notanya sendiri.
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat invoice ini.');
        }

        return view('storefront.orders.show', compact('order'));
    }
}