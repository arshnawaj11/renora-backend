<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Renora Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            padding: 30px;
            color: #111;
        }

        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            height: 70px;
        }

        .title {
            text-align: right;
        }

        .section {
            margin-top: 20px;
        }

        .box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
            padding: 8px;
            font-size: 12px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }

        .summary {
            width: 320px;
            margin-left: auto;
            margin-top: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #eee;
        }

        .discount-row {
            color: #16a34a;
            font-weight: bold;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-size: 18px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
        }
    </style>
</head>

<body>

<div class="header">
    <div>
        <img src="{{ public_path('img/renora-logo.png') }}" class="logo">
        <p>Minimal Streetwear.<br>Maximum Identity.</p>
    </div>

    <div class="title">
        <h2>INVOICE</h2>
        <p>#{{ $order->id }}</p>
        <p>{{ $order->created_at->format('Y-m-d') }}</p>
        <p>Status: {{ ucfirst($order->status) }}</p>
    </div>
</div>

<div class="section">
    <h3>Customer Details</h3>
    <div class="box">
        <p><strong>Name:</strong> {{ $order->full_name }}</p>
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
        <p><strong>Address:</strong> {{ $order->address }}</p>
        <p><strong>District:</strong> {{ $order->district ?? '-' }}</p>

        @if(!empty($order->coupon_code))
            <p><strong>Coupon:</strong> {{ $order->coupon_code }}</p>
        @endif
    </div>
</div>

<div class="section">
    <h3>Order Items</h3>

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Size</th>
            <th>Color</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        </thead>

        <tbody>
        @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product->name ?? '-' }}</td>
                <td>{{ $item->size ?? '-' }}</td>
                <td>{{ $item->color ?? '-' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>LKR {{ number_format($item->price) }}</td>
                <td>LKR {{ number_format($item->price * $item->quantity) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="summary">
    <div class="summary-row">
        <span>Subtotal</span>
        <span>LKR {{ number_format($order->subtotal ?? 0) }}</span>
    </div>

    <div class="summary-row">
        <span>Shipping Fee</span>
        <span>LKR {{ number_format($order->shipping_fee ?? 0) }}</span>
    </div>

    @if(($order->discount_amount ?? 0) > 0)
        <div class="summary-row discount-row">
            <span>Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
            <span>- LKR {{ number_format($order->discount_amount) }}</span>
        </div>
    @endif

    <div class="summary-row">
        <span>Total</span>
        <span>LKR {{ number_format($order->total_amount ?? 0) }}</span>
    </div>
</div>

<div class="footer">
    Thank you for shopping with Renora
</div>

</body>
</html>