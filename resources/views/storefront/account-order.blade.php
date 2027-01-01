@extends('layouts.store')

@section('title', 'Order ' . $order->order_number . ' — Azyvoro')

@section('content')
<section class="section" style="padding-top:44px;">
    <div class="container" style="max-width:860px;">
        <div class="section-header">
            <div>
                <span class="eyebrow">Order Details</span>
                <h1 class="heading-lg" style="margin-top:8px;">{{ $order->order_number }}</h1>
            </div>
            <a href="{{ route('account.dashboard') }}" class="btn btn-outline btn-sm">← Back to Account</a>
        </div>

        <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:28px;margin-bottom:24px;">
            <div class="grid-3" style="gap:20px;">
                <div>
                    <div class="eyebrow">Status</div>
                    <strong style="font-size:16px;">{{ \App\Models\Order::STATUSES[$order->order_status] ?? $order->order_status }}</strong>
                </div>
                <div>
                    <div class="eyebrow">Payment</div>
                    <strong style="font-size:16px;">{{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</strong>
                </div>
                <div>
                    <div class="eyebrow">Shipping To</div>
                    <div>{{ $order->shipping_address }}, {{ $order->city }}</div>
                </div>
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Unit Price</th>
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
    </div>
</section>
@endsection
