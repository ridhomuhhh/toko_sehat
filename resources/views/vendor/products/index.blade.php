@extends('layouts.vendor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-success">Kelola Produk</h2>
        <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">
            + Tambah Produk Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            
            @if($products->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted mb-3">Anda belum memiliki produk yang dijual.</p>
                    <a href="{{ route('vendor.products.create') }}" class="btn btn-outline-primary btn-sm">Mulai Tambah Produk</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 100px;">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="ps-4">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="rounded border" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" 
                                                 style="width: 60px; height: 60px; font-size: 0.8rem;">
                                                No Img
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $product->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary text-light">
                                            {{ $product->category->name ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($product->stock > 0)
                                            <span class="text-success fw-bold">{{ $product->stock }}</span>
                                        @else
                                            <span class="text-danger fw-bold">Habis</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-warning btn-sm text-dark">
                                                Edit
                                            </a>

                                            <form action="{{ route('vendor.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini selamanya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            
        </div>
    </div>
@endsection