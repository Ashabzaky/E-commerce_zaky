<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice #{{ $order->id }}</title>
    <style>
        @page {
            margin: 20px;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #111;
        }

        .header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #111;
        }

        .header table {
            width: 100%;
        }

        .company-name {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .company-tagline {
            color: #666;
            font-size: 11px;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            text-align: right;
        }

        .invoice-details {
            text-align: right;
            font-size: 11px;
            color: #666;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .info-box {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            padding: 12px;
            background: #f5f5f5;
            margin-bottom: 15px;
        }

        .info-box h3 {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            margin: 0 0 8px 0;
            font-weight: 600;
        }

        .info-box p {
            margin: 3px 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #111;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
        }

        .items-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-table {
            width: 250px;
            margin-left: auto;
            margin-top: 20px;
        }

        .totals-table td {
            padding: 6px 0;
            border-bottom: 1px solid #ddd;
        }

        .totals-table .subtotal td {
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }

        .totals-table .final td {
            padding-top: 10px;
            border-top: 2px solid #111;
            font-weight: bold;
            font-size: 14px;
        }

        .payment-info {
            background: #f5f5f5;
            padding: 12px;
            margin: 20px 0;
        }

        .payment-info h3 {
            font-size: 12px;
            margin: 0 0 8px 0;
            text-transform: uppercase;
        }

        .payment-info p {
            margin: 4px 0;
            font-size: 11px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .footer p {
            margin: 4px 0;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }

        .small-text {
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 50%;">
                    <div class="company-name">NIKE</div>
                    <div class="company-tagline">PREMIUM STORE</div>
                </td>
                <td style="width: 50%;">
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
                </td>
            </tr>
        </table>
    </div>

    <div class="info-section">
        <div class="info-box">
            <h3>Bill To</h3>
            <p><strong>{{ $order->user->name }}</strong></p>
            <p>{{ $order->user->email }}</p>
            <p>{{ $order->phone }}</p>
        </div>

        <div class="info-box" style="margin-left: 3%;">
            <h3>Ship To</h3>
            <p>{{ $order->shipping_address }}</p>
            <p>{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
            <p>Phone: {{ $order->phone }}</p>
        </div>
    </div>

    <h3 style="font-size: 13px; margin: 20px 0 10px 0; text-transform: uppercase;">Order Details</h3>
    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">Item Description</th>
                <th class="text-center" style="width: 10%;">Qty</th>
                <th class="text-right" style="width: 20%;">Unit Price</th>
                <th class="text-right" style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->name }}</strong>
                    @if($item->size || $item->color)
                    <br>
                    <span class="small-text">
                        @if($item->size)Size: {{ $item->size }}@endif
                        @if($item->size && $item->color) | @endif
                        @if($item->color)Color: {{ $item->color }}@endif
                    </span>
                    @endif
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr class="subtotal">
            <td>Subtotal</td>
            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Shipping Cost</td>
            <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Tax (10%)</td>
            <td class="text-right">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
        </tr>
        <tr class="final">
            <td><strong>Total Amount</strong></td>
            <td class="text-right"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div class="payment-info">
        <h3>Payment Information</h3>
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

    <div class="footer">
        <p><strong>Thank you for your purchase!</strong></p>
        <p>This is a computer-generated invoice. No signature required.</p>
        <p>For any questions regarding this invoice, please contact us at support@nikestore.com</p>
        <p style="margin-top: 8px;">Nike Premium Store | www.nikestore.com | +62 123 456 7890</p>
    </div>
</body>
</html>
