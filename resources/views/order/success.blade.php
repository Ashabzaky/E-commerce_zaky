@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Nike Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-4">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                </div>
                <h1 class="mb-2">Terima Kasih!</h1>
                <h4 class="mb-3">Pesanan Anda telah berhasil diproses</h4>
                <p class="text-muted">
                    Nomor Pesanan: <strong>#{{ $order->id }}</strong>
                </p>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Detail Pesanan</h5>
                    
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Status Pesanan</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Status:</span>
                            <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : 'success' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Informasi Pengiriman</h6>
                        <address class="mb-0">
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}, {{ $order->shipping_postal_code }}<br>
                            Telepon: {{ $order->phone }}
                        </address>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Metode Pembayaran</h6>
                        <p class="mb-0">
                            @if($order->payment_method == 'bank_transfer')
                                Transfer Bank
                            @elseif($order->payment_method == 'cod')
                                Bayar di Tempat (COD)
                            @else
                                E-Wallet
                            @endif
                        </p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Items</h6>
                        @foreach($order->items as $item)
                            <div class="d-flex align-items-center mb-3">
                                @if(isset($item->product) && isset($item->product->image))
                                    <img src="{{ asset($item->product->image) }}" 
                                         alt="{{ $item->name }}" 
                                         class="me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $item->name }}</h6>
                                    <small class="text-muted">
                                        @if($item->size)
                                            Ukuran: {{ $item->size }} |
                                        @endif
                                        @if($item->color)
                                            Warna: {{ $item->color }} |
                                        @endif
                                        Qty: {{ $item->quantity }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <h6 class="text-muted mb-3">Ringkasan Biaya</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak (10%):</span>
                            <strong>Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Biaya Pengiriman:</span>
                            <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3 mt-3">
                            <span>Total:</span>
                            <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Apa selanjutnya?</h5>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-envelope mb-2" style="font-size: 2rem;"></i>
                                <h6>Email Konfirmasi</h6>
                                <p class="small text-muted">Cek email Anda untuk detail pesanan</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-truck mb-2" style="font-size: 2rem;"></i>
                                <h6>Status Pengiriman</h6>
                                <p class="small text-muted">Kami akan menginformasikan status pengiriman</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-box-open mb-2" style="font-size: 2rem;"></i>
                                <h6>Terima Barang</h6>
                                <p class="small text-muted">Pastikan barang dalam kondisi baik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection