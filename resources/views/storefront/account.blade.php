@extends('layouts.store')

@section('title', 'My Account — Azyvoro')

@section('content')
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Customer Dashboard</span>
                <h1 class="heading-lg" style="margin-top:8px;">Welcome, <em>{{ $user->name }}.</em></h1>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Sign Out</button>
            </form>
        </div>

        <div class="grid-2" style="grid-template-columns:1.3fr 1fr;gap:36px;align-items:start;">
            <div>
                <h2 class="font-serif" style="font-size:1.6rem;margin:0 0 16px;">Recent Orders</h2>
                @if($orders->isEmpty())
                    <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;">
                        <p style="margin:0 0 14px;color:var(--ink-muted);">You have not placed any orders yet.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm">Start Shopping →</a>
                    </div>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>{{ \App\Models\Order::STATUSES[$order->order_status] ?? $order->order_status }}</td>
                                    <td>{{ pkr($order->total_amount) }}</td>
                                    <td><a href="{{ route('account.orders.show', $order->order_number) }}" style="color:var(--accent-bronze);font-weight:600;">View</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:28px;">
                <h2 class="font-serif" style="font-size:1.6rem;margin:0 0 18px;">Saved Delivery Profile</h2>
                <form action="{{ route('account.profile.update') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Street Address</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control">
                    </div>
                    <div class="grid-2" style="gap:12px;">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <input type="text" name="province" value="{{ old('province', $user->province) }}" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Save Profile</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
