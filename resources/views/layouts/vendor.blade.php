<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Vendor - Toko Alkes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; }
        #sidebar-wrapper { min-height: 100vh; width: 250px; background-color: #198754; color: white; } /* Warna Hijau utk Vendor */
        #page-content-wrapper { flex: 1; padding: 20px; }
        .sidebar-heading { padding: 20px; font-size: 1.2rem; font-weight: bold; background: #146c43; }
        .list-group-item { background-color: #198754; color: white; border: none; }
        .list-group-item:hover { background-color: #157347; color: #fff; }
        a { text-decoration: none; }
    </style>
</head>
<body>

<div id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">Area Penjual</div>
        <div class="list-group list-group-flush">
            <a href="{{ route('vendor.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
            <a href="{{ route('vendor.products.index') }}" class="list-group-item list-group-item-action">Kelola Produk</a>
            <a href="#" class="list-group-item list-group-item-action">Pesanan Masuk</a>
            
            <form method="POST" action="{{ route('logout') }}" class="p-3">
                @csrf
                <button type="submit" class="btn btn-light w-100 btn-sm text-success fw-bold">Logout</button>
            </form>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-light bg-light border-bottom mb-4 rounded">
            <div class="container-fluid">
                <span class="navbar-text">
                    Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->store->store_name ?? 'Belum ada Toko' }})
                </span>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Lihat Toko Depan</a>
            </div>
        </nav>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>