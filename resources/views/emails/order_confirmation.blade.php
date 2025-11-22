<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pesanan</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .total { font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <h2>Halo, {{ $order->user->name }}!</h2>
    <p>Terima kasih telah berbelanja di Toko Alat Kesehatan.</p>
    <p>Pesanan Anda (ID: #{{ $order->id }}) telah kami terima dan sedang diproses.</p>
    
    <h3>Rincian Pesanan:</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderDetails as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>Rp {{ number_format($detail->price) }}</td>
                <td>Rp {{ number_format($detail->price * $detail->quantity) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total Bayar:</td>
                <td><strong>Rp {{ number_format($order->total_price) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <br>
    <p>Metode Pembayaran: <strong>{{ ucfirst($order->payment_method) }}</strong></p>
    <p><em>Invoice resmi dalam format PDF juga telah dilampirkan pada email ini.</em></p>
    
    <br>
    <p>Salam Hangat,<br>Tim Toko Alat Kesehatan</p>
</body>
</html>