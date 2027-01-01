@props(['product'])

<article class="product-card">
    <a href="{{ route('products.show', $product->slug) }}" class="product-thumb">
        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($product->is_on_sale)
            <span class="badge-sale">-{{ $product->discount_percent }}%</span>
        @endif
    </a>
    <div class="product-body">
        <div class="product-cat">{{ $product->category->name ?? 'Electrical' }}</div>
        <h3 class="product-title">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>
        <div style="font-size:12px;color:var(--ink-muted);">
            SKU: {{ $product->sku }} ·
            @if($product->stock_quantity > 0)
                <span style="color:var(--success);">In Stock</span>
            @else
                <span style="color:var(--danger);">Out of Stock</span>
            @endif
        </div>
        <div class="product-price-row">
            <span class="price-current">{{ pkr($product->effective_price) }}</span>
            @if($product->is_on_sale)
                <span class="price-old">{{ pkr($product->regular_price) }}</span>
            @endif
        </div>
        <div class="product-actions">
            <form action="{{ route('cart.add') }}" method="POST" style="flex:1;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn btn-primary btn-sm" style="width:100%;" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                    {{ $product->stock_quantity > 0 ? 'Add to Bag' : 'Sold Out' }}
                </button>
            </form>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline btn-sm">Details</a>
        </div>
    </div>
</article>
