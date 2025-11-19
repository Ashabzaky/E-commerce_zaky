@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('styles')
<style>
    body {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        background-color: #f8f9fa;
        color: #111;
    }

    .cart-container {
        padding: 2rem 0;
    }

    .cart-item {
        transition: all 0.3s ease;
        background: #fff;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        animation: fadeIn 0.5s ease;
    }

    .cart-item:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .cart-item.removing {
        animation: slideOut 0.5s ease forwards;
    }

    .product-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1a1a1a;
    }

    .product-info {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .quantity-selector {
        width: 80px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 0.5rem;
        font-size: 0.9rem;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 1em;
    }

    .quantity-selector:disabled {
        background-color: #e9ecef;
        cursor: not-allowed;
    }

    .remove-btn {
        color: #dc3545;
        text-decoration: none;
        font-size: 0.9rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    .remove-btn:hover {
        background-color: #dc354520;
        color: #dc3545;
    }

    .cart-summary {
        background: #fff;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        position: sticky;
        top: 1rem;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        color: #6c757d;
    }

    .summary-total {
        font-weight: 600;
        border-top: 1px solid #dee2e6;
        padding-top: 1rem;
        margin-top: 1rem;
        color: #1a1a1a;
        font-size: 1.1rem;
    }

    .btn-nike {
        background: #111;
        color: #fff;
        border-radius: 30px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        transition: all 0.3s;
        width: 100%;
        border: none;
    }

    .btn-nike:hover {
        background: #2d2d2d;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .btn-nike:disabled {
        background: #6c757d;
        cursor: not-allowed;
    }

    .btn-outline-nike {
        background: transparent;
        color: #111;
        border: 1px solid #111;
        border-radius: 30px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        transition: all 0.3s;
        width: 100%;
    }

    .btn-outline-nike:hover {
        background: #111;
        color: #fff;
        transform: translateY(-1px);
    }

    .empty-cart {
        text-align: center;
        padding: 3rem 1rem;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .empty-cart i {
        color: #6c757d;
        margin-bottom: 1rem;
    }

    .empty-cart h3 {
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .empty-cart p {
        color: #6c757d;
        margin-bottom: 1.5rem;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(-100%);
        }
    }

    .loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .loading::after {
        content: '';
        display: block;
        width: 20px;
        height: 20px;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: 2px solid #fff;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to {
            transform: translateY(-50%) rotate(360deg);
        }
    }
</style>
@endsection

@section('content')
<!-- Cart Content -->
<div class="container cart-container">
    <h1 class="mb-4">Keranjang Belanja</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('cart.update') }}" method="POST" id="updateCartForm">
        @csrf
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                @php
                    $subtotal = 0;
                @endphp
                
                @if(!empty($cartItems))
                    @foreach($cartItems as $key => $item)
                        @php
                            $subtotal += $item['price'] * $item['quantity'];
                        @endphp
                        <div class="cart-item" id="cart-item-{{ $key }}">
                            <div class="row align-items-center">
                                <div class="col-md-3 col-4">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="product-img">
                                </div>
                                <div class="col-md-6 col-8">
                                    <h3 class="product-title">{{ $item['name'] }}</h3>
                                    <p class="product-info"><i class="fas fa-palette me-1"></i> {{ $item['color'] }}</p>
                                    <p class="product-info"><i class="fas fa-ruler me-1"></i> {{ $item['size'] }}</p>
                                    <div class="d-flex align-items-center">
                                        <button type="button" 
                                                class="remove-btn border-0 bg-transparent"
                                                onclick="handleDelete('{{ $key }}')">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-3 col-12 mt-3 mt-md-0">
                                    <div class="d-flex flex-column align-items-end">
                                        <div class="quantity-wrapper position-relative">
                                            <select name="quantity[{{ $key }}]" 
                                                    class="quantity-selector mb-2" 
                                                    data-item-id="{{ $key }}"
                                                    data-item-key="{{ $key }}"
                                                    form="updateCartForm"
                                                    onchange="updateQuantity(this)">
                                                @for($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}" {{ $item['quantity'] == $i ? 'selected' : '' }}>
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                        <p class="fw-bold mb-0">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart fa-4x"></i>
                        <h3>Keranjang Belanja Kosong</h3>
                        <p>Anda belum menambahkan produk ke keranjang.</p>
                        <a href="{{ route('home') }}" class="btn btn-nike">
                            <i class="fas fa-shopping-bag me-2"></i>Mulai Berbelanja
                        </a>
                    </div>
                @endif
            </div>

            <!-- Cart Summary -->
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h3 class="mb-4">Ringkasan Belanja</h3>
                    @php
                        $shipping = !empty($cartItems) ? 50000 : 0;
                        $tax = $subtotal * 0.1;
                        $total = $subtotal + $shipping + $tax;
                    @endphp
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-item">
                        <span>Biaya Pengiriman</span>
                        <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-item">
                        <span>Pajak (10%)</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-item summary-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    @if(!empty($cartItems))
                        @auth
                            <a href="{{ route('checkout') }}" class="btn btn-nike mt-3">
                                <i class="fas fa-credit-card me-2"></i>Lanjut ke Pembayaran
                            </a>
                        @else
                            <a href="{{ route('checkout') }}" class="btn btn-nike mt-3">
                            
                                <i class="fas fa-credit-card me-2"></i>Lanjut ke Pembayaran
                            </a>
                        @endauth
                        <a href="{{ route('home') }}" class="btn btn-outline-nike mt-2">
                            <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function updateQuantity(select) {
        if (!select) return;
        
        const wrapper = select.closest('.quantity-wrapper');
        const form = document.getElementById('updateCartForm');
        
        if (!form) return;
        
        // Disable the select and add loading state
        select.disabled = true;
        if (wrapper) {
            wrapper.classList.add('loading');
        }
        
        // Make sure we're only sending necessary data
        const formData = new FormData(form);
        
        // Add the specific quantity update
        const itemKey = select.dataset.itemKey;
        formData.set(`quantity[${itemKey}]`, select.value);
        
        // Send AJAX request
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengupdate keranjang');
                select.disabled = false;
                if (wrapper) {
                    wrapper.classList.remove('loading');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupdate keranjang');
            select.disabled = false;
            if (wrapper) {
                wrapper.classList.remove('loading');
            }
        });
    }

    function handleDelete(itemId) {
        if (!confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
            return;
        }

        const cartItem = document.getElementById('cart-item-' + itemId);
        
        if (cartItem) {
            cartItem.classList.add('removing');
        }

        // Send AJAX request to the named route
        fetch('{{ url('/cart/remove') }}/' + itemId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (cartItem) {
                    setTimeout(() => {
                        cartItem.remove();
                        // Reload if cart is empty
                        if (document.querySelectorAll('.cart-item').length === 0) {
                            location.reload();
                        }
                    }, 300);
                }
            } else {
                alert(data.message || 'Gagal menghapus produk');
                if (cartItem) {
                    cartItem.classList.remove('removing');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal menghapus produk');
            if (cartItem) {
                cartItem.classList.remove('removing');
            }
        });
    }

    // Add animation when alerts are shown
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.animation = 'fadeIn 0.5s ease';
        });
    });
</script>
@endpush

@push('scripts')
<script>
    function updateCart() {
        document.getElementById('cartForm').submit();
    }

    function saveCartAndRedirect() {
        // Set checkout intention in session
        fetch('{{ url('/set-checkout-intent') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(() => {
            // Redirect to login page
            window.location.href = '{{ route('login') }}';
        });
</script>
@endpush
@endsection