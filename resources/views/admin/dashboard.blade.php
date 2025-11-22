@extends('layouts.admin')

@section('content')
    <h2>Dashboard Administrator</h2>
    <hr>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total User</div>
                <div class="card-body">
                    <h1 class="card-title">{{ $totalUser }}</h1>
                    <p class="card-text">Pengguna terdaftar</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Produk</div>
                <div class="card-body">
                    <h1 class="card-title">{{ $totalProduct }}</h1>
                    <p class="card-text">Produk aktif</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Menunggu Persetujuan</div>
                <div class="card-body">
                    <h1 class="card-title">{{ $pendingStores }}</h1>
                    <p class="card-text">Toko butuh verifikasi</p>
                </div>
            </div>
        </div>
    </div>
@endsection