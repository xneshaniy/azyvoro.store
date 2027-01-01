@extends('layouts.store')

@section('title', 'Track Order — Azyvoro')

@section('content')
<section class="section">
    <div class="container" style="max-width:780px;">
        <div class="section-header">
            <div>
                <span class="eyebrow">Dispatch Lookup</span>
                <h1 class="heading-lg" style="margin-top:8px;">Track Your <em>Order.</em></h1>
            </div>
        </div>

        <form action="{{ route('order.track') }}" method="GET" style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:28px;margin-bottom:32px;">
            <div class="grid-2" style="gap:16px;">
                <div class="form-group">
                    <label class="form-label">Order Number *</label>
                    <input type="text" name="order_number" value="{{ request('order_number') }}" class="form-control" placeholder="e.g. AZV-2027-XXXXX" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email (Optional)</label>
                    <input type="email" name="email" value="{{ request('email') }}" class="form-control" placeholder="you@example.com">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Check Status →</button>
        </form>

        @if($searched && ! $order)
            <div class="alert alert-error">No order found matching that order number. Please verify and try again.</div>
        @endif

        @if($order)
            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;">
                <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border-hairline);padding-bottom:16px;margin-bottom:20px;">
                    <div>
                        <div class="eyebrow">Order {{ $order->order_number }}</div>
                        <div style="font-size:13px;color:var(--ink-muted);margin-top:4px;">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <span style="padding:7px 14px;background:var(--ink-primary);color:#fff;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;">
                        {{ \App\Models\Order::STATUSES[$order->order_status] ?? $order->order_status }}
                    </span>
                </div>

                @if($order->tracking_number)
                    <p style="margin-bottom:18px;"><strong>Courier Tracking #:</strong> {{ $order->tracking_number }}</p>
                @endif

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }} <small style="color:var(--ink-muted);">({{ $item->product_sku }})</small></td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ pkr($item->total_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="text-align:right;margin-top:16px;font-size:17px;font-weight:600;">
                    Grand Total: {{ pkr($order->total_amount) }}
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
