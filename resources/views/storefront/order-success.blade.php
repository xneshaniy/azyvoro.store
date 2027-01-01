@extends('layouts.store')

@section('title', 'Order Confirmed — Azyvoro')

@section('content')
<section class="section">
    <div class="container" style="max-width:760px;">
        <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:48px;text-align:center;">
            <span class="eyebrow" style="color:var(--accent-bronze);">Order Received</span>
            <h1 class="heading-lg" style="margin-top:10px;">Thank you, <em>{{ $order->customer_name }}.</em></h1>
            <p style="color:var(--ink-muted);margin:14px 0 26px;">
                Your order <strong>{{ $order->order_number }}</strong> has been placed and is awaiting confirmation from our dispatch team.
            </p>

            <div style="background:var(--bg-cream);padding:20px;text-align:left;margin-bottom:28px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Order Number:</span><strong>{{ $order->order_number }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span>Payment Method:</span><strong>{{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Total Amount:</span><strong>{{ pkr($order->total_amount) }}</strong>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn btn-primary btn-sm">Track Order Status →</a>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>
@endsection
