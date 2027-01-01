@extends('layouts.admin')

@section('title', 'Brands — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Manufacturers</span>
        <h1 class="heading-lg" style="margin-top:6px;">Electrical <em>Brands.</em></h1>
    </div>
</div>

<div class="grid-2" style="grid-template-columns:1fr 1.6fr;gap:28px;align-items:start;">
    <form action="{{ route('admin.brands.store') }}" method="POST" style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:26px;">
        @csrf
        <h3 class="font-serif" style="font-size:1.4rem;margin:0 0 16px;">Add Brand</h3>
        <div class="form-group">
            <label class="form-label">Brand Name *</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Country of Origin</label>
            <input type="text" name="country" class="form-control" placeholder="e.g. Pakistan, Germany">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Add Brand</button>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Country</th>
                <th>Products</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
                <tr>
                    <td><strong>{{ $brand->name }}</strong></td>
                    <td>{{ $brand->country ?? '—' }}</td>
                    <td>{{ $brand->products_count }}</td>
                    <td>
                        <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Delete brand?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
