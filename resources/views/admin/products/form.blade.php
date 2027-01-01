@extends('layouts.admin')

@section('title', ($product->exists ? 'Edit Product' : 'Add Product') . ' — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Catalog Editor</span>
        <h1 class="heading-lg" style="margin-top:6px;">{{ $product->exists ? 'Edit' : 'Add New' }} <em>Product.</em></h1>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">← Back to Products</a>
</div>

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data"
      style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;max-width:960px;">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Product Name *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">SKU *</label>
            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control" placeholder="e.g. AZV-CAB-7029" required>
        </div>
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->parent ? $cat->parent->name . ' → ' : '' }}{{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Brand</label>
            <select name="brand_id" class="form-control">
                <option value="">— Select Brand —</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid-4" style="gap:14px;">
        <div class="form-group">
            <label class="form-label">Regular Price (PKR) *</label>
            <input type="number" step="0.01" name="regular_price" value="{{ old('regular_price', $product->regular_price) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Sale Price (PKR)</label>
            <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Stock Quantity *</label>
            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Unit *</label>
            <input type="text" name="unit" value="{{ old('unit', $product->unit ?? 'Piece') }}" class="form-control" placeholder="Piece, Coil, Meter" required>
        </div>
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Warranty</label>
            <input type="text" name="warranty" value="{{ old('warranty', $product->warranty) }}" class="form-control" placeholder="e.g. 2 Years Official Replacement Warranty">
        </div>
        <div class="form-group">
            <label class="form-label">Low Stock Alert Threshold</label>
            <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Short Description</label>
        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-control">
    </div>

    <div class="form-group">
        <label class="form-label">Full Product Description</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
    </div>

    <!-- Dynamic Technical Specifications -->
    <div style="margin-bottom:22px;padding:18px;background:var(--bg-cream);border:1px solid var(--border-hairline);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <span class="eyebrow">Technical Specifications (Voltage, Wattage, Gauge, IP Rating)</span>
            <button type="button" onclick="addSpecRow()" class="btn btn-outline btn-sm">+ Add Spec Row</button>
        </div>
        <div id="specsContainer">
            @php($specs = old('spec_keys') ? array_combine(old('spec_keys'), old('spec_values')) : ($product->specifications ?? ['Voltage' => '', 'Standard' => '']))
            @foreach($specs as $k => $v)
                <div class="grid-2" style="gap:10px;margin-bottom:8px;">
                    <input type="text" name="spec_keys[]" value="{{ $k }}" class="form-control" placeholder="Spec Name (e.g. Voltage)">
                    <input type="text" name="spec_values[]" value="{{ $v }}" class="form-control" placeholder="Value (e.g. 220-240V AC)">
                </div>
            @endforeach
        </div>
    </div>

    <!-- Multi-Image Upload -->
    <div class="form-group">
        <label class="form-label">Upload Product Images (Multiple Allowed)</label>
        <input type="file" name="images[]" multiple accept="image/*" class="form-control">
    </div>

    @if($product->exists && $product->images->isNotEmpty())
        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:24px;">
            @foreach($product->images as $img)
                <div style="border:1px solid var(--border-hairline);padding:8px;background:var(--bg-cream);width:120px;text-align:center;">
                    <img src="{{ $img->url }}" alt="" style="width:100%;height:84px;object-fit:cover;margin-bottom:8px;">
                    <label style="font-size:11px;display:block;margin-bottom:6px;cursor:pointer;">
                        <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}> Primary
                    </label>
                    <button type="button" onclick="if(confirm('Remove image?')) document.getElementById('del-img-{{ $img->id }}').submit();"
                            style="background:none;border:none;color:var(--danger);font-size:11px;cursor:pointer;">Remove</button>
                </div>
            @endforeach
        </div>
    @endif

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">SEO Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">SEO Meta Description</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}" class="form-control">
        </div>
    </div>

    <div style="display:flex;gap:24px;margin-bottom:24px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:14px;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}> Active (Visible in Store)
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:14px;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}> Featured on Homepage
        </label>
    </div>

    <button type="submit" class="btn btn-primary">{{ $product->exists ? 'Save Product Changes' : 'Publish Product' }}</button>
</form>

@if($product->exists)
    @foreach($product->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endif

@push('scripts')
<script>
function addSpecRow() {
    const row = document.createElement('div');
    row.className = 'grid-2';
    row.style.gap = '10px';
    row.style.marginBottom = '8px';
    row.innerHTML = '<input type="text" name="spec_keys[]" class="form-control" placeholder="Spec Name">' +
                    '<input type="text" name="spec_values[]" class="form-control" placeholder="Spec Value">';
    document.getElementById('specsContainer').appendChild(row);
}
</script>
@endpush
@endsection
