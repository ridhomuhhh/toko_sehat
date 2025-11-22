@extends('layouts.frontend')

@section('content')
    <h2 class="mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>

    @if(empty($cart))
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
            <h4 class="mt-3 text-muted">Keranjang Anda kosong</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Mulai Belanja</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th style="width: 150px;">Qty</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th> </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach ($cart as $id => $details)
                                    @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $details['name'] }}</td>
                                        <td>Rp {{ number_format($details['price']) }}</td>
                                        
                                        <td>
                                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                                                @csrf
                                                @method('PATCH')
                                                
                                                <button type="submit" name="action" value="decrease" class="btn btn-sm btn-outline-secondary" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>
                                                    <i class="bi bi-dash"></i>
                                                </button>

                                                <span class="mx-2 fw-bold">{{ $details['quantity'] }}</span>

                                                <button type="submit" name="action" value="increase" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </form>
                                        </td>

                                        <td class="fw-bold">Rp {{ number_format($subtotal) }}</td>
                                        
                                        <td>
                                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <a href="{{ route('products.index') }}" class="text-decoration-none">&laquo; Lanjut Belanja</a>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">Ringkasan Pesanan</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Belanja</span>
                            <span class="fw-bold fs-5">Rp {{ number_format($total) }}</span>
                        </div>
                        <hr>
                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small text-muted">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="prepaid">Transfer Bank / Kartu</option>
                                    <option value="postpaid">Bayar di Tempat (COD)</option>
                                    <option value="postpaid">QRIS</option>
                                </select>
                            </div>
                            
                            @auth
                                <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                                    BAYAR SEKARANG <i class="bi bi-arrow-right"></i>
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-warning w-100 py-2 fw-bold">
                                    LOGIN UNTUK BAYAR
                                </a>
                            @endauth
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection