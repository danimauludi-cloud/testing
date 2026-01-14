@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Keranjang Belanja</h1>

    @if($cartItems->isEmpty())
        <div class="alert alert-info text-center">
            <p>Keranjang Anda kosong</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Lanjut Belanja</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('cart.update', $item) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm" style="width: 80px;">
                                                <button type="submit" class="btn btn-sm btn-secondary mt-1">Update</button>
                                            </form>
                                        </td>
                                        <td>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ringkasan</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak:</span>
                            <span>Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>

                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block w-100 mb-2">
                                Checkout
                            </button>
                        </form>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary w-100">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
