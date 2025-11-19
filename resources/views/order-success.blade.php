@extends('layouts.app')

@section('title', 'Order Success - Nike Store')

@section('styles')
<style>
    .success-container {
        min-height: calc(100vh - 100px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .success-box {
        background: white;
        padding: 40px;
        border-radius: 8px;
        width: 100%;
        max-width: 600px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: #111;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
    }

    .success-icon i {
        color: white;
        font-size: 40px;
    }

    .success-title {
        font-size: 24px;
        font-weight: 500;
        margin-bottom: 20px;
    }

    .order-number {
        color: #757575;
        margin-bottom: 30px;
    }

    .order-details {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .btn-nike {
        background: #111;
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 30px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s;
    }

    .btn-nike:hover {
        background: #2d2d2d;
        color: white;
        text-decoration: none;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

@section('content')
<div class="success-container">
    <div class="success-box">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1 class="success-title">Thank You For Your Order!</h1>
        <p class="order-number">Order #NK{{ rand(100000, 999999) }}</p>

        <div class="order-details">
            <div class="detail-row">
                <span>Order Status:</span>
                <span>Processing</span>
            </div>
            <div class="detail-row">
                <span>Estimated Delivery:</span>
                <span>Nov 10 - Nov 12</span>
            </div>
            <div class="detail-row">
                <span>Shipping Address:</span>
                <span>Your shipping address</span>
            </div>
        </div>

        <p class="mb-4">
            We'll send you shipping confirmation when your order is on the way!
            You can check your order status at any time by visiting your account.
        </p>

        <a href="{{ route('home') }}" class="btn-nike">Continue Shopping</a>
    </div>
</div>
@endsection