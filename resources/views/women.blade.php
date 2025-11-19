@extends('layouts.app')

@section('title', "Women's Collection")

@section('styles')
<style>
    /* Hero Section */
    .hero-section {
        background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('images/categories/women-hero.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 60vh;
        display: flex;
        align-items: center;
        color: white;
    }

    /* Products Section */
    .product-grid {
        padding: 4rem 0;
    }

    .product-card {
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-img {
        width: 100%;
        height: auto;
        margin-bottom: 1rem;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 500;
        margin: 0.5rem 0;
    }

    .product-price {
        color: #757575;
    }

    /* Filter Section */
    .filters {
        padding: 2rem;
        border-right: 1px solid #eee;
    }

    .filter-section {
        margin-bottom: 2rem;
    }

    .filter-title {
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .btn-nike {
        background: #111;
        color: #fff;
        border-radius: 30px;
        padding: 0.75rem 2rem;
        font-weight: 500;
    }

    .btn-nike:hover {
        background: #2d2d2d;
        color: #fff;
    }
</style>
@endsection
@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">Women's Collection</h1>
                    <p class="lead mb-4">Move. Connect. Live Bold.</p>
                    <a href="#products" class="btn btn-light btn-lg">Shop Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="product-grid" id="products">
        <div class="container">
            <div class="row">
                <!-- Filters -->
                <div class="col-lg-3">
                    <div class="filters">
                        <div class="filter-section">
                            <h3 class="filter-title">Categories</h3>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="shoes">
                                <label class="form-check-label" for="shoes">Shoes</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="clothing">
                                <label class="form-check-label" for="clothing">Clothing</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="accessories">
                                <label class="form-check-label" for="accessories">Accessories</label>
                            </div>
                        </div>

                        <div class="filter-section">
                            <h3 class="filter-title">Price</h3>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="price" id="price1">
                                <label class="form-check-label" for="price1">Under IDR 500.000</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="price" id="price2">
                                <label class="form-check-label" for="price2">IDR 500.000 - 1.000.000</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="price" id="price3">
                                <label class="form-check-label" for="price3">Over IDR 1.000.000</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="col-lg-9">
                    <div class="row">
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
            </div>
        </div>
    </section>
@endsection