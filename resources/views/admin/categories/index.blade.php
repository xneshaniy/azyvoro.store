@extends('layouts.admin')

@section('title', 'Categories — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Catalog Structure</span>
        <h1 class="heading-lg" style="margin-top:6px;">Categories &amp; <em>Subcategories.</em></h1>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ New Category</a>
</div>

<form method="GET" style="margin-bottom:18px;display:flex;gap:10px;max-width:420px;">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search categories...">
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th>Category</th>
            <th>Parent</th>
            <th>Products</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
            <tr>
                <td>
                    <strong>{{ $category->name }}</strong>
                    <div style="font-size:12px;color:var(--ink-muted);">/{{ $category->slug }}</div>
                </td>
                <td>{{ $category->parent?->name ?? '— Top Level —' }}</td>
                <td>{{ $category->products_count }}</td>
                <td>{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                <td style="display:flex;gap:12px;align-items:center;">
                    <a href="{{ route('admin.categories.edit', $category) }}" style="color:var(--accent-bronze);font-weight:600;">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top:20px;">{{ $categories->links('components.pagination') }}</div>
@endsection
