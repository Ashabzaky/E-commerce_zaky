@extends('layouts.app')

@section('title', 'My Orders - Nike Store')

@section('styles')
<style>
    .orders-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        margin-bottom: 40px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .orders-list {
        display: grid;
        gap: 20px;
    }

    .order-card {
        background: white;
        border-radius: 8px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s;
    }

    .order-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e5e5e5;
    }

    .order-number {
        font-weight: 500;
        font-size: 18px;
    }

    .order-date {
        color: #757575;
        font-size: 14px;
    }

    .order-status {
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-shipped {
        background: #d4edda;
        color: #155724;
    }

    .status-delivered {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .order-items {
        margin-bottom: 20px;
    }

    .order-item {
        display: flex;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 500;
        margin-bottom: 4px;
    }

    .item-info {
        color: #757575;
        font-size: 14px;
    }

    .item-price {
        font-weight: 500;
        text-align: right;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 16px;
        border-top: 1px solid #e5e5e5;
    }

    .order-total {
        font-size: 18px;
        font-weight: 500;
    }

    .order-actions {
        display: flex;
        gap: 12px;
    }

    .btn-nike {
        padding: 10px 20px;
        border-radius: 30px;
        border: none;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #111;
        color: white;
    }

    .btn-primary:hover {
        background: #2d2d2d;
        color: white;
    }

    .btn-outline {
        background: transparent;
        color: #111;
        border: 1px solid #111;
    }

    .btn-outline:hover {
        background: #111;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-icon {
        font-size: 64px;
        color: #e5e5e5;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 24px;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .empty-text {
        color: #757575;
        margin-bottom: 30px;
    }

    .alert {
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 24px;
        border: none;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
    }

    .alert i {
        margin-right: 8px;
    }

    .btn-close {
        background: transparent;
        border: none;
        font-size: 20px;
        cursor: pointer;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

@section('content')
<div class="orders-container">
    <div class="page-header">
        <h1 class="page-title">My Orders</h1>
        <p class="text-muted">Track and manage your orders</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        @if(session('order_id'))
            <strong>Order ID: #{{ session('order_id') }}</strong>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($orders && count($orders) > 0)
    <div class="orders-list">
        @foreach($orders as $order)
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-number">Order #{{ $order->id }}</div>
                    <div class="order-date">{{ $order->created_at->format('M d, Y - H:i') }}</div>
                </div>
                <div>
                    <span class="order-status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="order-items">
                @foreach($order->items as $item)
                <div class="order-item">
                    <img src="{{ asset('images/products/' . ($item->image ?? 'default.jpg')) }}" 
                         alt="{{ $item->name }}" 
                         class="item-image">
                    <div class="item-details">
                        <div class="item-name">{{ $item->name }}</div>
                        <div class="item-info">
                            @if($item->size)
                            Size: {{ $item->size }} | 
                            @endif
                            @if($item->color)
                            Color: {{ $item->color }} | 
                            @endif
                            Qty: {{ $item->quantity }}
                        </div>
                    </div>
                    <div class="item-price">
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>

            <div class="order-footer">
                <div class="order-total">
                    Total: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="order-actions">
                    <a href="{{ route('orders.detail', $order->id) }}" class="btn-nike btn-outline">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                    @if($order->status == 'pending')
                    <a href="#" class="btn-nike btn-outline text-danger">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <h2 class="empty-title">No Orders Yet</h2>
        <p class="empty-text">You haven't placed any orders yet. Start shopping to see your orders here.</p>
        <a href="{{ route('home') }}" class="btn-nike btn-primary">
            <i class="fas fa-shopping-cart"></i> Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
