@extends('layouts.store')

@section('title', ($product->meta_title ?: $product->name) . ' — Azyvoro')
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
<section class="section" style="padding-top:36px;">
    <div class="container">
        <div style="font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:var(--ink-muted);margin-bottom:24px;">
            <a href="{{ route('home') }}">Home</a> /
            @if($product->category)
                <a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a> /
            @endif
            <span style="color:var(--ink-primary);">{{ $product->name }}</span>
        </div>

        <div class="grid-2" style="gap:48px;align-items:start;">
            <!-- Gallery -->
            <div>
                <div style="background:var(--bg-white);border:1px solid var(--border-hairline);aspect-ratio:1/1;overflow:hidden;">
                    <img id="mainProductImg" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                </div>
                @if($product->images->count() > 1)
                    <div style="display:flex;gap:12px;margin-top:14px;flex-wrap:wrap;">
                        @foreach($product->images as $img)
                            <button type="button" onclick="document.getElementById('mainProductImg').src='{{ $img->url }}'"
                                    style="width:76px;height:76px;padding:0;border:1px solid var(--border-strong);background:var(--bg-white);cursor:pointer;">
                                <img src="{{ $img->url }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Details -->
            <div>
                @if($product->brand)
                    <span class="eyebrow" style="color:var(--accent-bronze);">{{ $product->brand->name }}</span>
                @endif
                <h1 class="heading-lg" style="margin-top:8px;">{{ $product->name }}</h1>

                <div style="display:flex;gap:18px;font-size:13px;color:var(--ink-muted);margin:14px 0;">
                    <span>SKU: <strong style="color:var(--ink-primary);">{{ $product->sku }}</strong></span>
                    <span>Unit: <strong style="color:var(--ink-primary);">{{ $product->unit }}</strong></span>
                    <span>
                        @if($product->stock_quantity > 0)
                            <strong style="color:var(--success);">In Stock ({{ $product->stock_quantity }})</strong>
                        @else
                            <strong style="color:var(--danger);">Out of Stock</strong>
                        @endif
                    </span>
                </div>

                <div style="display:flex;align-items:baseline;gap:14px;margin:20px 0;padding:18px 0;border-top:1px solid var(--border-hairline);border-bottom:1px solid var(--border-hairline);">
                    <span class="font-serif" style="font-size:2.2rem;font-weight:500;">{{ pkr($product->effective_price) }}</span>
                    @if($product->is_on_sale)
                        <span style="font-size:1.1rem;color:var(--ink-muted);text-decoration:line-through;">{{ pkr($product->regular_price) }}</span>
                        <span style="background:var(--accent-bronze);color:#fff;font-size:10px;padding:4px 9px;letter-spacing:0.14em;text-transform:uppercase;">
                            Save {{ $product->discount_percent }}%
                        </span>
                    @endif
                </div>

                <p style="color:var(--ink-muted);margin-bottom:24px;">
                    {{ $product->description ?: $product->short_description }}
                </p>

                <form action="{{ route('cart.add') }}" method="POST" style="display:flex;gap:12px;margin-bottom:28px;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock_quantity) }}" class="form-control" style="width:90px;text-align:center;">
                    <button type="submit" class="btn btn-primary" style="flex:1;" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        {{ $product->stock_quantity > 0 ? 'Add To Shopping Bag →' : 'Currently Out of Stock' }}
                    </button>
                </form>

                @if($product->warranty)
                    <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:14px 18px;font-size:13px;margin-bottom:24px;">
                        <strong style="text-transform:uppercase;font-size:11px;letter-spacing:0.14em;color:var(--accent-bronze);">Warranty:</strong>
                        {{ $product->warranty }}
                    </div>
                @endif

                @if(!empty($product->specifications))
                    <h3 class="eyebrow" style="margin-bottom:12px;">Technical Specifications</h3>
                    <table class="data-table">
                        <tbody>
                            @foreach($product->specifications as $specKey => $specVal)
                                <tr>
                                    <th style="width:42%;">{{ $specKey }}</th>
                                    <td>{{ $specVal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <div style="margin-top:72px;">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">Compatible &amp; Similar</span>
                        <h2 class="heading-lg" style="margin-top:8px;">Related <em>equipment.</em></h2>
                    </div>
                </div>
                <div class="grid-4">
                    @foreach($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
