@extends('layouts.app')

@section('styles')
<style>
    .search-header {
        background: #f5f5f5;
        padding: 2rem 0;
        margin-bottom: 2rem;
    }

    .search-title {
        font-size: 1.5rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .search-stats {
        color: #757575;
        font-size: 0.9rem;
    }

    .filter-sidebar {
        position: sticky;
        top: 1rem;
        padding-right: 2rem;
    }

    .filter-section {
        margin-bottom: 2rem;
    }

    .filter-title {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #dee2e6;
    }

    .filter-option {
        display: block;
        margin-bottom: 0.5rem;
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .filter-option:hover {
        color: #111;
        transform: translateX(5px);
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .product-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-details {
        padding: 1.25rem;
    }

    .product-category {
        font-size: 0.875rem;
        color: #757575;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
    }

    .product-name {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #111;
    }

    .product-price {
        font-size: 1.1rem;
        font-weight: 600;
        color: #111;
    }

    .no-results {
        text-align: center;
        padding: 4rem 0;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .no-results i {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 1rem;
    }

    .no-results h3 {
        font-size: 1.5rem;
        color: #111;
        margin-bottom: 0.5rem;
    }

    .no-results p {
        color: #6c757d;
        margin-bottom: 1.5rem;
    }

    .suggestion-link {
        color: #111;
        text-decoration: underline;
        font-weight: 500;
    }

    .suggestion-link:hover {
        color: #757575;
    }

    @media (max-width: 768px) {
        .filter-sidebar {
            position: static;
            padding-right: 0;
            margin-bottom: 2rem;
        }

        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1rem;
        }

        .product-image {
            height: 220px;
        }
    }
</style>
@endsection

@section('content')
<div class="search-header">
    <div class="container">
        <h1 class="search-title">Search Results for "{{ $query }}"</h1>
        <div class="search-stats">
            {{ count($products) }} results found
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <div class="filter-section">
                    <h3 class="filter-title">Categories</h3>
                    <a href="#" class="filter-option">Running</a>
                    <a href="#" class="filter-option">Basketball</a>
                    <a href="#" class="filter-option">Lifestyle</a>
                    <a href="#" class="filter-option">Football</a>
                </div>

                <div class="filter-section">
                    <h3 class="filter-title">Price Range</h3>
                    <a href="#" class="filter-option">Under Rp 1.000.000</a>
                    <a href="#" class="filter-option">Rp 1.000.000 - Rp 2.000.000</a>
                    <a href="#" class="filter-option">Rp 2.000.000 - Rp 3.000.000</a>
                    <a href="#" class="filter-option">Over Rp 3.000.000</a>
                </div>

                <div class="filter-section">
                    <h3 class="filter-title">Size</h3>
                    <a href="#" class="filter-option">38</a>
                    <a href="#" class="filter-option">39</a>
                    <a href="#" class="filter-option">40</a>
                    <a href="#" class="filter-option">41</a>
                    <a href="#" class="filter-option">42</a>
                    <a href="#" class="filter-option">43</a>
                    <a href="#" class="filter-option">44</a>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            @if(count($products) > 0)
                <div class="product-grid">
                    @foreach($products as $product)
                        <a href="{{ route('product.detail', ['id' => $product['id']]) }}" class="product-card">
                            <img src="{{ asset($product['image']) }}" class="product-image" alt="{{ $product['name'] }}">
                            <div class="product-details">
                                <div class="product-category">{{ $product['category'] }}</div>
                                <h3 class="product-name">{{ $product['name'] }}</h3>
                                <div class="product-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="no-results">
                    <i class="fas fa-search mb-3"></i>
                    <h3>We couldn't find any matches for "{{ $query }}"</h3>
                    <p>Double check your search for any typos or spelling errors - or try a different search term.</p>
                    <div class="mt-4">
                        <h4 class="mb-3">Popular Searches:</h4>
                        <a href="/search?q=running" class="suggestion-link me-3">Running</a>
                        <a href="/search?q=basketball" class="suggestion-link me-3">Basketball</a>
                        <a href="/search?q=lifestyle" class="suggestion-link">Lifestyle</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection