@extends('layouts.app')

@section('title', 'Bukti Transaksi')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white text-center">
                    <h3>✓ Pesanan Berhasil</h3>
                </div>
                <div class="card-body">
                    <h5 class="mb-4">Bukti Pesanan</h5>

                    <div class="mb-3">
                        <strong>No. Pesanan:</strong> #{{ $order->id }}<br>
                        <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}<br>
                        <strong>Status:</strong> <span class="badge bg-warning">{{ $order->status }}</span>
                    </div>

                    <hr>

                    <h6 class="mb-3">Detail Pesanan:</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Total:</strong>
                                <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Terima kasih!</strong> Pesanan Anda akan diproses dalam waktu singkat.
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Metode Pembayaran</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>QRIS</h6>
                                    <p>Scan QR code berikut untuk pembayaran:</p>
                                    <img src="https://via.placeholder.com/150x150?text=QRIS+Code" alt="QRIS" class="img-fluid mb-2">
                                    <p><small>Link: <a href="https://qris.example.com/pay?amount={{ $order->total_price }}" target="_blank">https://qris.example.com/pay</a></small></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Virtual Account</h6>
                                    <p>Transfer ke rekening berikut:</p>
                                    <ul>
                                        <li><strong>BCA:</strong> 1234567890 - Cafe Pacet</li>
                                        <li><strong>Mandiri:</strong> 0987654321 - Cafe Pacet</li>
                                        <li><strong>BRI:</strong> 1122334455 - Cafe Pacet</li>
                                    </ul>
                                    <p><small>Link VA: <a href="https://va.example.com/generate?order={{ $order->id }}" target="_blank">Generate Virtual Account</a></small></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('orders.history') }}" class="btn btn-primary">Lihat Pesanan Saya</a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">Belanja Lagi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
