@extends('layouts.admin')

@section('content')
    <h2>Persetujuan Vendor</h2>
    <p>Daftar permohonan pembukaan toko baru yang menunggu verifikasi.</p>
    <hr>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($pendingStores->isEmpty())
                <p class="text-center text-muted my-3">Tidak ada permohonan toko baru saat ini.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Toko</th>
                            <th>Nama Pemilik</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingStores as $store)
                            <tr>
                                <td>{{ $store->store_name }}</td>
                                <td>{{ $store->user->name }}</td>
                                <td>{{ $store->user->email }}</td>
                                <td>{{ $store->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('admin.vendors.approve', $store->id) }}" method="POST" onsubmit="return confirm('Setujui toko ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Setuju</button>
                                        </form>

                                        <form action="{{ route('admin.vendors.reject', $store->id) }}" method="POST" onsubmit="return confirm('Tolak toko ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection