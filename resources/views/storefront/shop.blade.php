@extends('layouts.store')

@section('title', ($activeCategory ? $activeCategory->name : 'Shop All Electrical Products') . ' — Azyvoro')

@section('content')
<section class="section" style="padding-top:42px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">{{ $activeCategory ? 'Department' : 'Complete Catalog' }}</span>
                <h1 class="heading-lg" style="margin-top:8px;">
                    {{ $activeCategory ? $activeCategory->name : 'All Electrical' }} <em>Products.</em>
                </h1>
                @if($activeCategory && $activeCategory->description)
                    <p style="color:var(--ink-muted);margin:8px 0 0;max-width:640px;">{{ $activeCategory->description }}</p>
                @endif
            </div>
            <div style="font-size:13px;color:var(--ink-muted);">
                Showing {{ $products->total() }} item(s)
            </div>
        </div>

        <div class="shop-layout">
            <!-- Filter Sidebar -->
            <aside class="filter-panel">
                <form action="{{ route('shop.index') }}" method="GET">
                    <div class="form-group">
                        <label class="form-label">Search / SKU</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Keyword or SKU...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @foreach($cat->children as $child)
                                    <option value="{{ $child->slug }}" {{ request('category') === $child->slug ? 'selected' : '' }}>
                                        — {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Brand</label>
                        <select name="brand" class="form-control">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->slug }}" {{ request('brand') === $brand->slug ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid-2" style="gap:10px;margin-bottom:18px;">
                        <div>
                            <label class="form-label">Min PKR</label>
                            <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="0">
                        </div>
                        <div>
                            <label class="form-label">Max PKR</label>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="300000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-control">
                            <option value="">Latest Arrivals</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Alphabetical</option>
                        </select>
                    </div>

                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:20px;cursor:pointer;">
                        <input type="checkbox" name="in_stock" value="1" {{ request()->boolean('in_stock') ? 'checked' : '' }}>
                        In Stock Only
                    </label>

                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Apply Filters</button>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm" style="width:100%;margin-top:8px;">Reset</a>
                </form>
            </aside>

            <!-- Product Grid -->
            <div>
                @if($products->isEmpty())
                    <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:48px;text-align:center;">
                        <h3 class="font-serif" style="font-size:1.75rem;margin:0 0 8px;">No matching electrical products found.</h3>
                        <p style="color:var(--ink-muted);margin:0 0 20px;">Try clearing your filters or searching another SKU or category.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm">View All Products</a>
                    </div>
                @else
                    <div class="grid-3">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div style="margin-top:36px;">
                        {{ $products->links('components.pagination') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
