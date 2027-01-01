<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }} — Azyvoro</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1C1B19; padding: 40px; max-width: 820px; margin: 0 auto; }
        .top { display: flex; justify-content: space-between; border-bottom: 2px solid #1C1B19; padding-bottom: 18px; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #F3EFE8; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:20px;">
        <button onclick="window.print()" style="padding:10px 18px;background:#1C1B19;color:#fff;border:none;cursor:pointer;">Print Invoice</button>
    </div>
    <div class="top">
        <div>
            <h1 style="margin:0;letter-spacing:4px;">AZYVORO</h1>
            <p style="margin:4px 0 0;color:#6E685F;">azyvoro.store · Electrical Supply Pakistan</p>
        </div>
        <div style="text-align:right;">
            <strong>INVOICE #{{ $order->order_number }}</strong><br>
            <span>Date: {{ $order->created_at->format('d M Y') }}</span>
        </div>
    </div>

    <p><strong>Billed / Shipped To:</strong><br>
    {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
    {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }}</p>

    <table>
        <thead>
            <tr><th>Item</th><th>SKU</th><th>Price</th><th>Qty</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->product_sku }}</td>
                    <td>{{ pkr($item->unit_price) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ pkr($item->total_price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align:right;margin-top:24px;font-size:15px;">
        <div>Subtotal: {{ pkr($order->subtotal) }}</div>
        <div>Shipping: {{ pkr($order->shipping_cost) }}</div>
        <div style="font-size:19px;font-weight:bold;margin-top:6px;">Grand Total: {{ pkr($order->total_amount) }}</div>
    </div>
</body>
</html>
