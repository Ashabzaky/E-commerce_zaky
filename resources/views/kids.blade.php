@extends('layouts.app')

@section('title', 'Kids Collection')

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
            margin-bottom: 2rem;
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
    <div class="hero-section">
        <div class="container">
            <h1>Kids Collection</h1>
            <p>Fun and comfortable shoes for active kids</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Filters -->
        <div class="filters">
            <button class="filter-btn">Age Group</button>
            <button class="filter-btn">Category</button>
            <button class="filter-btn">Size</button>
            <button class="filter-btn">Color</button>
            <button class="filter-btn">Price</button>
        </div>

        <!-- Products Grid -->
        <div class="row product-grid">
            @forelse($products as $product)
                <div class="col-md-4">
                    <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" class="text-decoration-none text-dark">
                        <div class="product-card">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img">
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No products available in this category yet.</p>
                </div>
            @endforelse
        </div>
    </div>

@endsection