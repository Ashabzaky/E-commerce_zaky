@extends('layouts.app')

@section('title', "Men's Collection")

@section('styles')
<style>
    .hero-section {
        background-color: #f5f5f5;
        padding: 4rem 0;
        text-align: center;
    }

    .product-grid {
        padding: 4rem 0;
    }

    .product-card {
        margin-bottom: 2rem;
        transition: transform 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-img {
        width: 100%;
        height: auto;
        border-radius: 4px;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 500;
        margin: 1rem 0 0.5rem;
    }

    .product-price {
        color: #757575;
    }

    .filters {
        padding: 1rem 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .filter-btn {
        background: none;
        border: 1px solid #e5e5e5;
        padding: 0.5rem 1rem;
        margin-right: 0.5rem;
        border-radius: 20px;
        color: #111;
        transition: all 0.3s;
    }

    .filter-btn:hover {
        background: #111;
        color: #fff;
    }
</style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 mb-4">Men's Collection</h1>
            <p class="lead mb-4">Elevate your game with the latest Nike innovations</p>
        </div>
    </section>

    <!-- Filters -->
    <div class="filters">
        <div class="container">
            <button class="filter-btn">Shoes</button>
            <button class="filter-btn">Clothing</button>
            <button class="filter-btn">Accessories</button>
            <button class="filter-btn">Sport</button>
        </div>
    </div>

    <!-- Product Grid -->
    <section class="product-grid">
        <div class="container">
            <div class="row">
                @forelse($products as $product)
                <!-- Product -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="text-decoration-none text-dark">
                        <div class="product-card">
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img">
                            @else
                                <img src="{{ asset('images/categories/sepatu_05.png') }}" alt="{{ $product->name }}" class="product-img">
                            @endif
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted">No Products Available</h3>
                    <p class="text-muted">Check back soon for new arrivals!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection