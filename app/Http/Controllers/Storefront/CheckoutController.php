<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product; // <-- 1. PENTING: PASTIKAN INI ADA

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string|in:prepaid,postpaid',
        ]);

        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Hitung total
        $totalPrice = 0;
        foreach ($cart as $details) {
            $totalPrice += $details['price'] * $details['quantity'];
        }

        // Simpan Order Utama
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $totalPrice,
            'status' => 'paid', // <--- UBAH INI DARI 'pending' JADI 'paid'
            'payment_method' => $request->payment_method,
        ]);

        // Loop Keranjang untuk Detail Order & KURANGI STOK
        foreach ($cart as $productId => $details) {
            // A. Simpan detail order
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);

            // B. UPDATE STOK PRODUK (LOGIKA BARU DI SINI)
            $product = Product::find($productId);
            if ($product) {
                // Kurangi stok sesuai jumlah yang dibeli
                $product->decrement('stock', $details['quantity']);
            }
        }

        // Hapus session keranjang
        $request->session()->forget('cart');

        // Kirim Email (Opsional jika masih error skip saja)
        // $order->load('user', 'orderDetails.product');
        // Mail::to(Auth::user()->email)->send(new OrderConfirmationMail($order));

        // Redirect ke Invoice
        return redirect()->route('invoice.show', $order->id);
    }
}