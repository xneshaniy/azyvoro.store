@extends('layouts.admin')

@section('title', 'Customers — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Directory</span>
        <h1 class="heading-lg" style="margin-top:6px;">Registered <em>Customers.</em></h1>
    </div>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Orders</th>
            <th>Total Spent</th>
        </tr>
    </thead>
    <tbody>
        @forelse($customers as $customer)
            <tr>
                <td><strong>{{ $customer->name }}</strong></td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone ?? '—' }}</td>
                <td>{{ $customer->city ?? '—' }}</td>
                <td>{{ $customer->orders_count }}</td>
                <td>{{ pkr($customer->orders_sum_total_amount ?? 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="color:var(--ink-muted);">No customers registered yet.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:20px;">{{ $customers->links('components.pagination') }}</div>
@endsection
