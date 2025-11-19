<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }} - Nike Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #111;
            padding: 40px;
            background: #f5f5f5;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #111;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .company-tagline {
            color: #757575;
            font-size: 14px;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .invoice-details {
            font-size: 14px;
            color: #757575;
        }

        .invoice-details div {
            margin-bottom: 4px;
        }

        .section {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            margin-bottom: 32px;
        }

        .info-block {
            padding: 16px;
            background: #f8f8f8;
            border-radius: 4px;
        }

        .info-block h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #757575;
            text-transform: uppercase;
        }

        .info-block p {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 32px;
        }

        .items-table thead {
            background: #111;
            color: white;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-weight: 500;
            font-size: 14px;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 14px;
        }

        .items-table tbody tr:hover {
            background: #f8f8f8;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals {
            margin-left: auto;
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
        }

        .total-row.subtotal {
            border-top: 1px solid #e5e5e5;
            padding-top: 12px;
        }

        .total-row.final {
            border-top: 2px solid #111;
            font-weight: 600;
            font-size: 18px;
            padding-top: 12px;
            margin-top: 8px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e5e5;
            text-align: center;
            color: #757575;
            font-size: 12px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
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

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #111;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .print-button:hover {
            background: #2d2d2d;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                padding: 20px;
            }

            .print-button {
                display: none;
            }

            @page {
                margin: 1cm;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        <i class="fas fa-print"></i> Print Invoice
    </button>

    <div class="invoice-container">
        <div class="invoice-header">
            <div class="company-info">
                <div class="company-name">NIKE</div>
                <div class="company-tagline">PREMIUM STORE</div>
            </div>
            <div class="invoice-info">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-details">
                    <div><strong>Invoice #:</strong> {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                    <div><strong>Date:</strong> {{ $order->created_at->format('F d, Y') }}</div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-block">
                <h3>Bill To</h3>
                <p><strong>{{ $order->user->name }}</strong></p>
                <p>{{ $order->user->email }}</p>
                <p>{{ $order->phone }}</p>
            </div>

            <div class="info-block">
                <h3>Ship To</h3>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
                <p>Phone: {{ $order->phone }}</p>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Order Details</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->name }}</strong>
                            @if($item->size || $item->color)
                            <br>
                            <small style="color: #757575;">
                                @if($item->size)Size: {{ $item->size }}@endif
                                @if($item->size && $item->color) | @endif
                                @if($item->color)Color: {{ $item->color }}@endif
                            </small>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <div class="total-row subtotal">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="total-row">
                    <span>Shipping Cost</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="total-row">
                    <span>Tax (10%)</span>
                    <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                <div class="total-row final">
                    <strong>Total Amount</strong>
                    <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Payment Information</h2>
            <div class="info-block">
                <p><strong>Payment Method:</strong> 
                    @if($order->payment_method == 'bank_transfer')
                        Bank Transfer
                    @elseif($order->payment_method == 'cod')
                        Cash on Delivery (COD)
                    @else
                        E-Wallet
                    @endif
                </p>
                <p><strong>Payment Status:</strong> 
                    @if($order->status == 'pending')
                        Pending Payment
                    @elseif($order->status == 'processing' || $order->status == 'shipped')
                        Paid
                    @elseif($order->status == 'delivered')
                        Completed
                    @else
                        {{ ucfirst($order->status) }}
                    @endif
                </p>
            </div>
        </div>

        <div class="footer">
            <p><strong>Thank you for your purchase!</strong></p>
            <p>This is a computer-generated invoice. No signature required.</p>
            <p>For any questions regarding this invoice, please contact us at support@nikestore.com</p>
            <p style="margin-top: 12px;">Nike Premium Store | www.nikestore.com | +62 123 456 7890</p>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>
