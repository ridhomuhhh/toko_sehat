@extends('layouts.frontend')

@section('content')
    <div class="text-center mb-4">
        <h1 class="fw-bold text-primary">Katalog Produk</h1>
        <p class="text-muted">Peralatan kesehatan terbaik untuk Anda</p>
    </div>

    <div class="d-flex justify-content-center flex-wrap gap-2 mb-5">
        <a href="{{ route('products.index') }}" 
           class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
           Semua
        </a>

        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
               class="btn {{ request('category') == $category->slug ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">
               {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="row">
        @forelse ($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0 card-product">
                <div class="bg-light text-center py-4 rounded-top position-relative" style="height: 200px; display:flex; align-items:center; justify-content:center;">
                    
                    
                    @if($product->image)
                         <img src="{{ asset('storage/' . $product->image) }}" style="max-height: 100%; max-width: 100%;">
                    @else
                        <i class="bi bi-box-seam text-secondary" style="font-size: 4rem;"></i>
                    @endif
                </div>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                    
                    <p class="card-text text-muted small flex-grow-1">
                        {{ Str::limit($product->description ?? 'Kualitas terbaik.', 50) }}
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 mb-0 text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <small class="text-muted">Stok: {{ $product->stock }}</small>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    @auth
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">
                                <i class="bi bi-cart-plus"></i> Beli
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 rounded-pill">
                            <i class="bi bi-box-arrow-in-right"></i> Login untuk Beli
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">Belum ada produk di kategori ini.</h4>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mt-3">Lihat Semua Produk</a>
            </div>
        @endforelse
    </div>
@endsection