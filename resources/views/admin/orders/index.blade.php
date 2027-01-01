@extends('layouts.admin')

@section('title', 'Orders — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Fulfillment</span>
        <h1 class="heading-lg" style="margin-top:6px;">Customer <em>Orders.</em></h1>
    </div>
</div>

<form method="GET" style="margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap;">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:260px;" placeholder="Order #, Name, Phone...">
    <select name="status" class="form-control" style="max-width:200px;">
        <option value="">All Statuses</option>
        @foreach(\App\Models\Order::STATUSES as $k => $label)
            <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>City</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Total</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td><strong>{{ $order->order_number }}</strong><br><small style="color:var(--ink-muted);">{{ $order->created_at->format('d M Y') }}</small></td>
                <td>{{ $order->customer_name }}<br><small style="color:var(--ink-muted);">{{ $order->customer_phone }}</small></td>
                <td>{{ $order->city }}</td>
                <td>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</td>
                <td>{{ ucfirst($order->order_status) }}</td>
                <td><strong>{{ pkr($order->total_amount) }}</strong></td>
                <td><a href="{{ route('admin.orders.show', $order) }}" style="color:var(--accent-bronze);font-weight:600;">Manage</a></td>
            </tr>
        @empty
            <tr><td colspan="7" style="color:var(--ink-muted);">No orders found.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:20px;">{{ $orders->links('components.pagination') }}</div>
@endsection
