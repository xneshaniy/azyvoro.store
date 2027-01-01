@extends('layouts.admin')

@section('title', 'Products — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Inventory</span>
        <h1 class="heading-lg" style="margin-top:6px;">Electrical <em>Products.</em></h1>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
</div>

<form method="GET" style="margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap;">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:280px;" placeholder="Search name or SKU...">
    <select name="category_id" class="form-control" style="max-width:240px;">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>SKU</th>
            <th>Category</th>
            <th>Price (PKR)</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
            <tr>
                <td>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <img src="{{ $product->primary_image_url }}" alt="" style="width:46px;height:46px;object-fit:cover;border:1px solid var(--border-hairline);">
                        <strong>{{ $product->name }}</strong>
                    </div>
                </td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->category?->name ?? '—' }}</td>
                <td>
                    {{ pkr($product->effective_price) }}
                    @if($product->is_on_sale)
                        <br><small style="color:var(--ink-muted);text-decoration:line-through;">{{ pkr($product->regular_price) }}</small>
                    @endif
                </td>
                <td style="color:{{ $product->stock_quantity <= $product->low_stock_threshold ? 'var(--danger)' : 'inherit' }};font-weight:600;">
                    {{ $product->stock_quantity }}
                </td>
                <td>{{ $product->is_active ? 'Active' : 'Draft' }}</td>
                <td style="display:flex;gap:12px;align-items:center;">
                    <a href="{{ route('admin.products.edit', $product) }}" style="color:var(--accent-bronze);font-weight:600;">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top:20px;">{{ $products->links('components.pagination') }}</div>
@endsection
