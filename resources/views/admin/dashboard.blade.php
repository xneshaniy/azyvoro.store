@extends('layouts.admin')

@section('title', 'Admin Dashboard — Azyvoro')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Overview</span>
        <h1 class="heading-lg" style="margin-top:6px;">Store <em>Dashboard.</em></h1>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="eyebrow">Total Revenue</div>
        <div class="kpi-val">{{ pkr($stats['revenue']) }}</div>
    </div>
    <div class="kpi-card">
        <div class="eyebrow">Total Orders</div>
        <div class="kpi-val">{{ $stats['orders_count'] }} <small style="font-size:13px;color:var(--accent-bronze);">({{ $stats['pending_orders'] }} pending)</small></div>
    </div>
    <div class="kpi-card">
        <div class="eyebrow">Catalog Products</div>
        <div class="kpi-val">{{ $stats['products_count'] }} <small style="font-size:13px;color:var(--ink-muted);">({{ $stats['categories_count'] }} cats)</small></div>
    </div>
    <div class="kpi-card">
        <div class="eyebrow">Customers &amp; Inbox</div>
        <div class="kpi-val">{{ $stats['customers_count'] }} <small style="font-size:13px;color:var(--accent-bronze);">({{ $stats['unread_messages'] }} new msg)</small></div>
    </div>
</div>

<div class="grid-2" style="gap:24px;align-items:start;">
    <div>
        <h2 class="font-serif" style="font-size:1.5rem;margin:0 0 14px;">Recent Orders</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}" style="font-weight:600;color:var(--accent-bronze);">{{ $order->order_number }}</a></td>
                        <td>{{ $order->customer_name }}<br><small style="color:var(--ink-muted);">{{ $order->city }}</small></td>
                        <td>{{ ucfirst($order->order_status) }}</td>
                        <td>{{ pkr($order->total_amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="color:var(--ink-muted);">No orders placed yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        <h2 class="font-serif" style="font-size:1.5rem;margin:0 0 14px;">Low Stock Alerts</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStockProducts as $prod)
                    <tr>
                        <td><a href="{{ route('admin.products.edit', $prod) }}" style="font-weight:500;">{{ $prod->name }}</a></td>
                        <td>{{ $prod->sku }}</td>
                        <td style="color:var(--danger);font-weight:600;">{{ $prod->stock_quantity }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="color:var(--success);">All products are well stocked.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
