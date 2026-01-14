@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="admin-header">
    <div class="container">
        <h1>Dashboard Admin</h1>
        <p>Kelola kafe Anda dengan mudah</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalProducts }}</div>
            <p class="text-muted">Total Produk</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalCategories }}</div>
            <p class="text-muted">Kategori</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalOrders }}</div>
            <p class="text-muted">Total Order</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalUsers }}</div>
            <p class="text-muted">Pengguna</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-number" style="font-size: 1.8rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <p class="text-muted">Total Revenue</p>
        </div>
    </div>
</div>

<h3 class="mb-3">Order Terbaru</h3>
<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada order</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Menu Cepat</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-block w-100">Tambah Produk</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-block w-100">Tambah Kategori</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-block w-100">Kelola Produk</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-primary btn-block w-100">Kelola Order</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
