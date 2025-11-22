@extends('layouts.frontend')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-receipt"></i> INVOICE #{{ $order->id }}</h5>
                <span class="badge bg-white text-success">{{ strtoupper($order->status) }}</span>
            </div>
            <div class="card-body p-5">
                
                <div class="row mb-4">
                    <div class="col-6">
                        <h4 class="fw-bold text-success">TOKO SEHAT</h4>
                        <p class="text-muted small">Jl. Dr. Ir. H. Soekarno No. 1<br>Surabaya, Indonesia</p>
                    </div>
                    <div class="col-6 text-end">
                        <h6 class="fw-bold">KEPADA:</h6>
                        <p class="mb-0">{{ $order->user->name }}</p>
                        <p class="text-muted small">{{ $order->user->email }}</p>
                        <p class="small mt-2"><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Deskripsi Item</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td class="text-end">Rp {{ number_format($detail->price) }}</td>
                            <td class="text-center">{{ $detail->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($detail->price * $detail->quantity) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">GRAND TOTAL</td>
                            <td class="text-end fw-bold bg-light">Rp {{ number_format($order->total_price) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end small text-muted">Metode Pembayaran</td>
                            <td class="text-end small">{{ strtoupper($order->payment_method) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-center mt-5">
                    <p class="text-muted small">Terima kasih telah berbelanja di toko kami.</p>
                    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="bi bi-printer"></i> Cetak Nota
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Kembali Belanja</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection