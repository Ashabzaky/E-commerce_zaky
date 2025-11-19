@extends('layouts.app')

@section('title', 'Checkout - Nike Store')

@section('styles')
<style>
    body {
        background-color: #f5f5f5;
    }
    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    .checkout-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .checkout-title {
        font-size: 32px;
        font-weight: 500;
        margin-bottom: 10px;
    }
    .checkout-section {
        background: white;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .section-title {
        font-size: 20px;
        font-weight: 500;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    .section-title i {
        margin-right: 12px;
        color: #111;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
    }
    .form-control {
        border: 1px solid #e5e5e5;
        border-radius: 4px;
        padding: 12px;
        width: 100%;
        font-size: 14px;
    }
    .form-control:focus {
        outline: none;
        border-color: #111;
    }
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    .payment-methods .form-check {
        padding: 16px;
        border: 2px solid #e5e5e5;
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .payment-methods .form-check:hover {
        border-color: #111;
    }
    .product-summary {
        display: flex;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid #e5e5e5;
    }
    .product-summary:last-child {
        border-bottom: none;
    }
    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }
    .product-details {
        flex: 1;
    }
    .product-details h6 {
        font-weight: 500;
        margin-bottom: 4px;
    }
    .product-details p {
        color: #757575;
        font-size: 14px;
        margin-bottom: 4px;
    }
    .product-details .price {
        font-weight: 500;
        color: #111;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e5e5e5;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        font-size: 18px;
        font-weight: 500;
    }
    .btn-checkout {
        width: 100%;
        background: #111;
        color: white;
        border: none;
        padding: 16px;
        border-radius: 30px;
        font-weight: 500;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-checkout:hover {
        background: #2d2d2d;
    }
    .alert {
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .alert ul {
        margin: 0;
        padding-left: 20px;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

@section('content')
<div class="checkout-container">
    <div class="checkout-header">
        <h1 class="checkout-title">Checkout</h1>
        <p class="text-muted">Complete your purchase</p>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="checkout-section">
                    <h3 class="section-title">
                        <i class="fas fa-shipping-fast"></i>
                        Informasi Pengiriman
                    </h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone', Auth::user()->phone ?? '') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="address" class="form-control" required>{{ old('address', Auth::user()->address ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kota</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', Auth::user()->city ?? '') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', Auth::user()->postal_code ?? '') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="checkout-section">
                    <h3 class="section-title">
                        <i class="fas fa-credit-card"></i>
                        Metode Pembayaran
                    </h3>
                    <div class="payment-methods">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" required checked>
                            <label class="form-check-label" for="bank_transfer">
                                <strong>Transfer Bank</strong>
                                <p class="mb-0 text-muted">Transfer melalui BCA, Mandiri, BNI</p>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                            <label class="form-check-label" for="cod">
                                <strong>Bayar di Tempat (COD)</strong>
                                <p class="mb-0 text-muted">Bayar saat pesanan diterima</p>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="ewallet" value="ewallet">
                            <label class="form-check-label" for="ewallet">
                                <strong>E-Wallet</strong>
                                <p class="mb-0 text-muted">OVO, DANA, GoPay, ShopeePay</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="checkout-section">
                    <h3 class="section-title">
                        <i class="fas fa-shopping-cart"></i>
                        Ringkasan Pesanan
                    </h3>
                    
                    <div class="order-summary">
                        @foreach($cart as $item)
                        <div class="product-summary">
                            <img src="{{ asset('images/products/' . $item['image']) }}" class="product-image" alt="{{ $item['name'] }}">
                            <div class="product-details">
                                <h6>{{ $item['name'] }}</h6>
                                <p>Ukuran: {{ $item['size'] }}</p>
                                <p>Qty: {{ $item['quantity'] }}</p>
                                <p class="price">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="mt-3">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Biaya Pengiriman</span>
                                <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Pajak (10%)</span>
                                <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="summary-total">
                                <strong>Total</strong>
                                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                            </div>

                            <button type="submit" class="btn-checkout">
                                <i class="fas fa-lock"></i> Selesaikan Pemesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = 'red';
        } else {
            field.style.borderColor = '#e5e5e5';
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi');
    }
});

document.querySelectorAll('.payment-methods .form-check').forEach(check => {
    check.addEventListener('click', function() {
        this.querySelector('input[type="radio"]').checked = true;
    });
});
</script>
@endsection
                                