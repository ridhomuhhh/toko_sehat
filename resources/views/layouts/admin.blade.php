<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; }
        #sidebar-wrapper { min-height: 100vh; width: 250px; background-color: #343a40; color: white; }
        #page-content-wrapper { flex: 1; padding: 20px; }
        .sidebar-heading { padding: 20px; font-size: 1.2rem; font-weight: bold; background: #212529; }
        .list-group-item { background-color: #343a40; color: white; border: none; }
        .list-group-item:hover { background-color: #495057; color: #fff; }
    </style>
</head>
<body>

<div id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">Admin Panel</div>
        <div class="list-group list-group-flush">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
            <a href="{{ route('admin.vendors') }}" class="list-group-item list-group-item-action">Persetujuan Vendor</a>
            <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action">Kelola Kategori</a>
            
            <form method="POST" action="{{ route('logout') }}" class="p-3">
                @csrf
                <button type="submit" class="btn btn-danger w-100 btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-light bg-light border-bottom mb-4">
            <div class="container-fluid">
                <span class="navbar-text">
                    Halo, <strong>{{ Auth::user()->name }}</strong>
                </span>
            </div>
        </nav>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>