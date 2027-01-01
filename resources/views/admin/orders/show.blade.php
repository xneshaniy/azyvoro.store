@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Order Management</span>
        <h1 class="heading-lg" style="margin-top:6px;">{{ $order->order_number }}</h1>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-outline btn-sm">Print Invoice ↗</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">← Back</a>
    </div>
</div>

<div class="grid-2" style="grid-template-columns:1.5fr 1fr;gap:24px;align-items:start;">
    <div>
        <table class="data-table" style="margin-bottom:24px;">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>SKU</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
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

        <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:24px;">
            <h3 class="font-serif" style="font-size:1.4rem;margin:0 0 12px;">Customer &amp; Delivery Address</h3>
            <p style="margin:0 0 6px;"><strong>{{ $order->customer_name }}</strong> · {{ $order->customer_phone }} · {{ $order->customer_email }}</p>
            <p style="margin:0;color:var(--ink-muted);">{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
            @if($order->notes)
                <p style="margin:12px 0 0;padding-top:12px;border-top:1px solid var(--border-hairline);"><strong>Notes:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:26px;">
        @csrf @method('PUT')
        <h3 class="font-serif" style="font-size:1.4rem;margin:0 0 18px;">Update Fulfillment</h3>

        <div class="form-group">
            <label class="form-label">Order Status</label>
            <select name="order_status" class="form-control">
                @foreach(\App\Models\Order::STATUSES as $k => $label)
                    <option value="{{ $k }}" {{ $order->order_status === $k ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Payment Status</label>
            <select name="payment_status" class="form-control">
                @foreach(\App\Models\Order::PAYMENT_STATUSES as $k => $label)
                    <option value="{{ $k }}" {{ $order->payment_status === $k ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Courier Tracking Number</label>
            <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" class="form-control" placeholder="TCS / Leopards / Daewoo #">
        </div>

        <div style="border-top:1px solid var(--border-hairline);padding-top:14px;margin-bottom:18px;font-size:14px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Subtotal:</span><span>{{ pkr($order->subtotal) }}</span></div>
            <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Shipping:</span><span>{{ pkr($order->shipping_cost) }}</span></div>
            <div style="display:flex;justify-content:space-between;font-weight:700;font-size:16px;"><span>Total:</span><span>{{ pkr($order->total_amount) }}</span></div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Update Order</button>
    </form>
</div>
@endsection
