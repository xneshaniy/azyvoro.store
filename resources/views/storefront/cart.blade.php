@extends('layouts.store')

@section('title', 'Shopping Bag — Azyvoro')

@section('content')
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Your Selection</span>
                <h1 class="heading-lg" style="margin-top:8px;">Shopping <em>Bag.</em></h1>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Continue Shopping</a>
        </div>

        @if(empty($items))
            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:60px 24px;text-align:center;">
                <h2 class="font-serif" style="font-size:2rem;margin:0 0 10px;">Your bag is currently empty.</h2>
                <p style="color:var(--ink-muted);margin:0 0 24px;">Explore our certified wires, switchgear, solar inverters, and architectural lighting.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse Catalog →</a>
            </div>
        @else
            <div class="grid-2" style="grid-template-columns:1.6fr 1fr;gap:36px;align-items:start;">
                <div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                @php($p = $item['product'])
                                <tr>
                                    <td>
                                        <div style="display:flex;gap:14px;align-items:center;">
                                            <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}" style="width:60px;height:60px;object-fit:cover;border:1px solid var(--border-hairline);">
                                            <div>
                                                <a href="{{ route('products.show', $p->slug) }}" style="font-weight:600;">{{ $p->name }}</a>
                                                <div style="font-size:12px;color:var(--ink-muted);">SKU: {{ $p->sku }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ pkr($item['unit_price']) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update') }}" method="POST" style="display:flex;gap:6px;align-items:center;">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $p->stock_quantity) }}" class="form-control" style="width:72px;padding:7px 10px;">
                                            <button type="submit" class="btn btn-outline btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td style="font-weight:600;">{{ pkr($item['line_total']) }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                                            <button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:12px;text-transform:uppercase;letter-spacing:0.1em;">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:28px;">
                    <h3 class="font-serif" style="font-size:1.6rem;margin:0 0 20px;">Order Summary</h3>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                        <span style="color:var(--ink-muted);">Subtotal</span>
                        <span>{{ pkr($subtotal) }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                        <span style="color:var(--ink-muted);">Nationwide Shipping</span>
                        <span>{{ $shipping > 0 ? pkr($shipping) : 'Free' }}</span>
                    </div>
                    @if($shipping > 0)
                        <div style="font-size:12px;color:var(--accent-bronze);margin-bottom:16px;">
                            Add {{ pkr($free_threshold - $subtotal) }} more for free nationwide shipping.
                        </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;padding-top:16px;border-top:1px solid var(--border-hairline);font-size:18px;font-weight:600;margin-bottom:24px;">
                        <span>Total (PKR)</span>
                        <span>{{ pkr($total) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width:100%;">Proceed to Checkout →</a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
