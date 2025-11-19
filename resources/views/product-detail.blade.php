@extends('layouts.app')

@section('title', $product->name)

@section('styles')
<style>
    .product-detail-section {
        padding: 60px 0;
        background: #fff;
    }

    .product-main-image {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 20px;
        background: #f5f5f5;
        padding: 20px;
    }

    .product-info {
        padding: 0 30px;
    }

    .product-category {
        color: #fa5400;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .product-name {
        font-size: 36px;
        font-weight: 700;
        color: #111;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 28px;
        font-weight: 600;
        color: #111;
        margin-bottom: 30px;
    }

    .product-description {
        font-size: 16px;
        line-height: 1.8;
        color: #666;
        margin-bottom: 30px;
    }

    .size-selector,
    .color-selector {
        margin-bottom: 30px;
    }

    .selector-label {
        font-size: 16px;
        font-weight: 600;
        color: #111;
        margin-bottom: 15px;
        display: block;
    }

    .size-options,
    .color-options {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .size-btn,
    .color-btn {
        border: 1px solid #e5e5e5;
        background: #fff;
        padding: 12px 20px;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
        min-width: 70px;
        text-align: center;
    }

    .size-btn:hover,
    .color-btn:hover {
        border-color: #111;
    }

    .size-btn.active,
    .color-btn.active {
        background: #111;
        color: #fff;
        border-color: #111;
    }

    .btn-add-to-cart {
        background: #111;
        color: #fff;
        border: none;
        border-radius: 30px;
        padding: 18px 40px;
        font-size: 16px;
        font-weight: 600;
        width: 100%;
        margin-bottom: 15px;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-add-to-cart:hover:not(:disabled) {
        background: #2d2d2d;
    }

    .btn-add-to-cart:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .btn-favorite {
        background: #fff;
        color: #111;
        border: 1px solid #e5e5e5;
        border-radius: 30px;
        padding: 18px 40px;
        font-size: 16px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }

    .btn-favorite:hover {
        border-color: #111;
        background: #f5f5f5;
    }

    .stock-status {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .stock-status.in-stock {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .stock-status.low-stock {
        background: #fff3e0;
        color: #f57c00;
    }

    .stock-status.out-of-stock {
        background: #ffebee;
        color: #c62828;
    }
</style>
@endsection

@section('content')
<section class="product-detail-section">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-main-image">
            </div>

            <!-- Product Information -->
            <div class="col-lg-6">
                <div class="product-info">
                    <div class="product-category">{{ ucfirst($product->category) }}</div>
                    <h1 class="product-name">{{ $product->name }}</h1>
                    
                    <!-- Stock Status -->
                    @if($product->stock > 50)
                        <span class="stock-status in-stock">
                            <i class="fas fa-check-circle"></i> In Stock
                        </span>
                    @elseif($product->stock > 0)
                        <span class="stock-status low-stock">
                            <i class="fas fa-exclamation-circle"></i> Low Stock ({{ $product->stock }} left)
                        </span>
                    @else
                        <span class="stock-status out-of-stock">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </span>
                    @endif

                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="product-description">
                        {{ $product->description }}
                    </div>

                    <!-- Size Selector -->
                    @if(!empty($product->sizes) && count($product->sizes) > 0)
                    <div class="size-selector">
                        <label class="selector-label">Select Size</label>
                        <div class="size-options">
                            @foreach($product->sizes as $size)
                                <button type="button" class="size-btn" onclick="selectSize(this)">{{ $size }}</button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Color Selector -->
                    @if(!empty($product->colors) && count($product->colors) > 0)
                    <div class="color-selector">
                        <label class="selector-label">Select Color</label>
                        <div class="color-options">
                            @foreach($product->colors as $color)
                                <button type="button" class="color-btn" onclick="selectColor(this)">{{ $color }}</button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="name" value="{{ $product->name }}">
                        <input type="hidden" name="price" value="{{ $product->price }}">
                        <input type="hidden" name="image" value="{{ $product->image }}">
                        <input type="hidden" name="size" id="selectedSize">
                        <input type="hidden" name="color" id="selectedColor">
                        <button type="submit" class="btn-add-to-cart" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart"></i> 
                            {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                        </button>
                    </form>

                    <button class="btn-favorite">
                        <i class="far fa-heart"></i> Favorite
                    </button>

                    <!-- Product Details -->
                    <div style="margin-top: 50px; border-top: 1px solid #e5e5e5; padding-top: 30px;">
                        <h4 style="font-weight: 600; margin-bottom: 15px;">Product Details</h4>
                        <ul style="line-height: 2; color: #666; list-style: none; padding-left: 0;">
                            <li><strong>Category:</strong> {{ ucfirst($product->category) }}</li>
                            <li><strong>Product Code:</strong> {{ $product->slug }}</li>
                            @if(!empty($product->sizes) && count($product->sizes) > 0)
                            <li><strong>Available Sizes:</strong> {{ implode(', ', $product->sizes) }}</li>
                            @endif
                            @if(!empty($product->colors) && count($product->colors) > 0)
                            <li><strong>Available Colors:</strong> {{ implode(', ', $product->colors) }}</li>
                            @endif
                            <li><strong>Stock:</strong> {{ $product->stock }} units</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function selectSize(btn) {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('selectedSize').value = btn.textContent.trim();
    }

    function selectColor(btn) {
        document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('selectedColor').value = btn.textContent.trim();
    }

    // Validate form before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const hasSize = {{ !empty($product->sizes) && count($product->sizes) > 0 ? 'true' : 'false' }};
        const hasColor = {{ !empty($product->colors) && count($product->colors) > 0 ? 'true' : 'false' }};
        
        if (hasSize && !document.getElementById('selectedSize').value) {
            e.preventDefault();
            alert('Please select a size');
            return false;
        }
        
        if (hasColor && !document.getElementById('selectedColor').value) {
            e.preventDefault();
            alert('Please select a color');
            return false;
        }
    });
</script>
@endsection
