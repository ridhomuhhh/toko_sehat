@extends('layouts.vendor')

@section('content')
    <h2>Dashboard Penjual</h2>
    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Produk Saya</div>
                <div class="card-body">
                    <h1 class="card-title">{{ $totalProducts }}</h1>
                    <p class="card-text">Item dijual</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Status Toko</div>
                <div class="card-body">
                    @if(Auth::user()->store && Auth::user()->store->status == 'approved')
                        <div class="alert alert-success mb-0">
                            <strong>Aktif!</strong> Toko Anda sudah disetujui dan bisa berjualan.
                        </div>
                    @elseif(Auth::user()->store && Auth::user()->store->status == 'pending')
                        <div class="alert alert-warning mb-0">
                            <strong>Menunggu Verifikasi.</strong> Admin sedang meninjau toko Anda.
                        </div>
                    @else
                         <div class="alert alert-danger mb-0">
                            <strong>Belum Aktif.</strong> Hubungi Admin.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection