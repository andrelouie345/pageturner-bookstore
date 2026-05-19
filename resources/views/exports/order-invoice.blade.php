<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .invoice-header { margin-bottom: 24px; }
        .invoice-header h1 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <div class="invoice-header">
        <h1>Invoice #{{ $order->id }}</h1>
        <p><strong>Date:</strong> {{ $order->created_at?->format('Y-m-d H:i:s') }}</p>
        <p><strong>Customer:</strong> {{ $order->user?->name }}</p>
        <p><strong>Email:</strong> {{ $order->user?->email }}</p>
    </div>

    <div>
        <h2>Shipping Address</h2>
        <p>{{ $order->shipping_address }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->book?->title }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
    </div>
</body>
</html>
