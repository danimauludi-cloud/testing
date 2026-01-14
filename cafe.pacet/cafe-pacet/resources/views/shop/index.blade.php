@extends('layouts.app')

@section('title', 'Cafe Pacet - Nikmati Kopi dan Makanan Terbaik')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Cafe Pacet</h1>
                <p class="lead mb-4">Nikmati pengalaman kopi dan makanan terbaik dengan suasana yang nyaman dan harga terjangkau.</p>
                <a href="#products" class="btn btn-primary btn-lg">Lihat Menu</a>
            </div>
            <div class="col-lg-6">
                <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800&h=600&fit=crop" class="d-block w-100 rounded" alt="Cafe Interior">
                        </div>
                        <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1559054660-2c7b5c4b09f7?w=800&h=600&fit=crop" class="d-block w-100 rounded" alt="Coffee">
                        </div>
                        <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=800&h=600&fit=crop" class="d-block w-100 rounded" alt="Food">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-5" id="products">
    <h2 class="text-center mb-4">Menu Kami</h2>

    <!-- Filter Kategori -->
    <div class="mb-4 text-center">
        <h5>Filter Kategori</h5>
        <div class="btn-group flex-wrap" role="group">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">Semua</a>
            @foreach($categories as $category)
                <a href="{{ route('category.filter', $category) }}" class="btn btn-outline-primary">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="row">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($product->image)
                        @if(str_starts_with($product->image, 'http'))
                            <img src="{{ $product->image }}" class="card-img-top product-img" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top product-img" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @endif
                    @else
                        <img src="https://images.unsplash.com/photo-{{ $product->category->name == 'Kopi' ? '1509042239668-7ff892cab3a?w=400&h=300&fit=crop' : ($product->category->name == 'Makanan' ? '1565299503?w=400&h=300&fit=crop' : '1559054660?w=400&h=300&fit=crop') }}" class="card-img-top product-img" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ $product->category->name }}</p>
                        <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                        <p class="card-text mt-auto">
                            <strong class="text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                        </p>
                        <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }} mb-2">
                            {{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}
                        </span>

                        @auth
                            @if(!auth()->user()->is_admin)
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <div class="input-group mb-2">
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                        <button class="btn btn-primary btn-sm" type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                            <i class="fas fa-cart-plus"></i> Tambah
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <p class="text-muted small"><a href="{{ route('login') }}">Login</a> untuk membeli</p>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info text-center">Produk tidak tersedia</div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p>&copy; 2026 Cafe Pacet. Semua hak dilindungi.</p>
    </div>
</footer>
@endsection

@push('styles')
<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 60vh;
}

.product-img {
    transition: transform 0.3s ease;
}

.product-img:hover {
    transform: scale(1.05);
}

.card {
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
</style>
@endpush
