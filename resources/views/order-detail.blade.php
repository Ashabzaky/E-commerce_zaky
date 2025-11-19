@extends('layouts.app')

@section('title', 'Order Detail - Nike Store')

@section('styles')
<style>
    .order-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        color: #111;
        text-decoration: none;
        margin-bottom: 24px;
        font-weight: 500;
    }

    .back-link:hover {
        color: #757575;
    }

    .back-link i {
        margin-right: 8px;
    }

    .order-header {
        background: white;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .order-title {
        font-size: 28px;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .order-info {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
    }

    .order-info-item {
        display: flex;
        flex-direction: column;
    }

    .order-info-label {
        color: #757575;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .order-info-value {
        font-weight: 500;
        font-size: 16px;
    }

    .order-status {
        padding: 8px 16px;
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

    .detail-card {
        background: white;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        font-size: 20px;
        font-weight: 500;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .card-title i {
        margin-right: 12px;
        color: #111;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e5e5e5;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #757575;
    }

    .info-value {
        font-weight: 500;
        text-align: right;
    }

    .order-item {
        display: flex;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid #e5e5e5;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 4px;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 500;
        font-size: 18px;
        margin-bottom: 8px;
    }

    .item-info {
        color: #757575;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .item-price {
        text-align: right;
    }

    .price-breakdown {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 2px solid #e5e5e5;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 16px;
    }

    .price-total {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        font-size: 20px;
        font-weight: 600;
        border-top: 2px solid #111;
        margin-top: 12px;
    }

    .btn-nike {
        padding: 12px 24px;
        border-radius: 30px;
        border: none;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
        cursor: pointer;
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
        border: 2px solid #111;
    }

    .btn-outline:hover {
        background: #111;
        color: white;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    /* Review Display */
    .review-display {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .review-stars {
        font-size: 1.2rem;
    }

    .review-comment {
        background: white;
        padding: 16px;
        border-radius: 8px;
        border-left: 4px solid #ffa500;
    }

    .review-comment p {
        line-height: 1.6;
        color: #333;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

@section('content')
<div class="order-detail-container">
    <a href="{{ route('orders') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>

    <div class="order-header">
        <h1 class="order-title">Order #{{ $order->id }}</h1>
        <div class="order-info">
            <div class="order-info-item">
                <span class="order-info-label">Order Date</span>
                <span class="order-info-value">{{ $order->created_at->format('F d, Y - H:i') }}</span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Status</span>
                <span class="order-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Payment Method</span>
                <span class="order-info-value">
                    @if($order->payment_method == 'bank_transfer')
                        Transfer Bank
                    @elseif($order->payment_method == 'cod')
                        Cash on Delivery
                    @else
                        E-Wallet
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="detail-card">
                <h3 class="card-title">
                    <i class="fas fa-box"></i>
                    Order Items
                </h3>
                
                @foreach($order->items as $item)
                <div class="order-item">
                    <img src="{{ asset('images/products/' . ($item->image ?? 'default.jpg')) }}" 
                         alt="{{ $item->name }}" 
                         class="item-image">
                    <div class="item-details">
                        <div class="item-name">{{ $item->name }}</div>
                        @if($item->size)
                        <div class="item-info">Size: {{ $item->size }}</div>
                        @endif
                        @if($item->color)
                        <div class="item-info">Color: {{ $item->color }}</div>
                        @endif
                        <div class="item-info">Quantity: {{ $item->quantity }}</div>
                        <div class="item-info">Price: Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="item-price">
                        <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                    </div>
                </div>
                @endforeach

                <div class="price-breakdown">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row">
                        <span>Shipping Cost</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row">
                        <span>Tax (10%)</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-total">
                        <strong>Total</strong>
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            @if($order->hasReview())
            <div class="detail-card mt-4">
                <h3 class="card-title">
                    <i class="fas fa-star"></i>
                    Your Review
                </h3>
                <div class="review-display">
                    <div class="review-stars mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $order->review->rating)
                                <i class="fas fa-star text-warning"></i>
                            @else
                                <i class="far fa-star text-warning"></i>
                            @endif
                        @endfor
                        <span class="ms-2 text-muted">{{ $order->review->rating }} out of 5</span>
                    </div>
                    @if($order->review->comment)
                    <div class="review-comment">
                        <p class="mb-0">{{ $order->review->comment }}</p>
                    </div>
                    @endif
                    <div class="review-date mt-2">
                        <small class="text-muted">
                            <i class="fas fa-clock"></i> 
                            Reviewed on {{ $order->review->created_at->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="detail-card">
                <h3 class="card-title">
                    <i class="fas fa-shipping-fast"></i>
                    Shipping Information
                </h3>
                <div class="info-row">
                    <span class="info-label">Address</span>
                    <span class="info-value">{{ $order->shipping_address }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">City</span>
                    <span class="info-value">{{ $order->shipping_city }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Postal Code</span>
                    <span class="info-value">{{ $order->shipping_postal_code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value">{{ $order->phone }}</span>
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn-nike btn-primary w-100">
                    <i class="fas fa-print"></i> Print Invoice
                </a>
                <a href="{{ route('orders.download.pdf', $order->id) }}" class="btn-nike btn-outline w-100">
                    <i class="fas fa-download"></i> Download PDF
                </a>
                @if($order->status == 'pending')
                <a href="#" class="btn-nike btn-outline w-100">
                    <i class="fas fa-times"></i> Cancel Order
                </a>
                @endif
                @if($order->status == 'delivered')
                    @if($order->hasReview())
                    <button type="button" class="btn-nike btn-outline w-100" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="fas fa-edit"></i> Edit Review
                    </button>
                    @else
                    <button type="button" class="btn-nike btn-primary w-100" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="fas fa-star"></i> Rate Order
                    </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="reviewModalLabel">
                    @if($order->hasReview())
                        Edit Your Review
                    @else
                        Rate Your Order
                    @endif
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Rating</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" {{ $order->hasReview() && $order->review->rating == 5 ? 'checked' : '' }} required>
                            <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                            
                            <input type="radio" id="star4" name="rating" value="4" {{ $order->hasReview() && $order->review->rating == 4 ? 'checked' : '' }}>
                            <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                            
                            <input type="radio" id="star3" name="rating" value="3" {{ $order->hasReview() && $order->review->rating == 3 ? 'checked' : '' }}>
                            <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                            
                            <input type="radio" id="star2" name="rating" value="2" {{ $order->hasReview() && $order->review->rating == 2 ? 'checked' : '' }}>
                            <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                            
                            <input type="radio" id="star1" name="rating" value="1" {{ $order->hasReview() && $order->review->rating == 1 ? 'checked' : '' }}>
                            <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="comment" class="form-label fw-bold">Comment (Optional)</label>
                        <textarea class="form-control" id="comment" name="comment" rows="4" 
                                  placeholder="Share your experience with this order...">{{ $order->hasReview() ? $order->review->comment : '' }}</textarea>
                        <div class="form-text">Maximum 1000 characters</div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg">
                            <i class="fas fa-paper-plane"></i> Submit Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Star Rating Styles */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
        font-size: 2rem;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        cursor: pointer;
        color: #ddd;
        transition: color 0.2s;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #ffa500;
    }

    .star-rating label i {
        transition: transform 0.2s;
    }

    .star-rating label:hover i {
        transform: scale(1.2);
    }

    .modal-content {
        border-radius: 12px;
        border: none;
    }

    .modal-header {
        padding: 24px 24px 12px;
    }

    .modal-body {
        padding: 12px 24px 24px;
    }

    .form-control:focus {
        border-color: #111;
        box-shadow: 0 0 0 0.2rem rgba(17, 17, 17, 0.1);
    }
</style>

<script>
document.getElementById('reviewForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {
        rating: formData.get('rating'),
        comment: formData.get('comment'),
        _token: formData.get('_token')
    };

    const hasReview = {{ $order->hasReview() ? 'true' : 'false' }};
    const url = hasReview 
        ? '{{ route("orders.review.update", $order->id) }}'
        : '{{ route("orders.review.store", $order->id) }}';
    
    const method = hasReview ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': data._token
            },
            body: JSON.stringify({ rating: data.rating, comment: data.comment })
        });

        const result = await response.json();

        if (result.success) {
            // Show success message
            alert(result.message);
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
            modal.hide();
            
            // Reload page to show updated review
            location.reload();
        } else {
            alert(result.message || 'An error occurred');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while submitting your review');
    }
});
</script>

@endsection
