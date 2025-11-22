<!DOCTYPE html>
<html>
<head>
    <title>Invoice Pesanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Invoice Pesanan</h1>
    <p><strong>User:</strong> {{ $order->user->name }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
    <p><strong>Metode Bayar:</strong> {{ $order->payment_method }}</p>

    <hr>

    <h3>Detail Pesanan</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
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
                <td colspan="3" align="right"><strong>Total:</strong></td>
                <td><strong>Rp {{ number_format($order->total_price) }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>