@extends('layouts.store')

@section('title', 'Checkout — Azyvoro Pakistan')

@section('content')
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Order Dispatch</span>
                <h1 class="heading-lg" style="margin-top:8px;">Secure <em>Checkout.</em></h1>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid-2" style="grid-template-columns:1.4fr 1fr;gap:36px;align-items:start;">
            @csrf
            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;">
                <h2 class="font-serif" style="font-size:1.6rem;margin:0 0 22px;">Shipping Information</h2>

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin:0;padding-left:18px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid-2" style="gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone / WhatsApp *</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" class="form-control" placeholder="+92 300 1234567" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Complete Street Address *</label>
                    <input type="text" name="shipping_address" value="{{ old('shipping_address', auth()->user()?->address) }}" class="form-control" placeholder="House, Street, Sector/Phase, Landmark" required>
                </div>

                <div class="grid-3" style="gap:16px;">
                    <div class="form-group">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" value="{{ old('city', auth()->user()?->city) }}" class="form-control" placeholder="Lahore, Karachi, Islamabad..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Province / Territory *</label>
                        <select name="province" class="form-control" required>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}" {{ old('province', auth()->user()?->province) === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Postal Code</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', auth()->user()?->postal_code) }}" class="form-control">
                    </div>
                </div>

                <h2 class="font-serif" style="font-size:1.6rem;margin:26px 0 16px;">Payment Method</h2>
                <div style="display:grid;gap:10px;margin-bottom:20px;">
                    @foreach(\App\Models\Order::PAYMENT_METHODS as $key => $label)
                        <label style="display:flex;align-items:center;gap:12px;padding:14px 16px;border:1px solid var(--border-hairline);cursor:pointer;">
                            <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method', 'cod') === $key ? 'checked' : '' }}>
                            <span style="font-weight:500;">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="form-group">
                    <label class="form-label">Delivery / Project Notes (Optional)</label>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Any special delivery instructions or electrician contact...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:28px;">
                <h3 class="font-serif" style="font-size:1.6rem;margin:0 0 20px;">Order Items ({{ $count }})</h3>
                <div style="border-bottom:1px solid var(--border-hairline);margin-bottom:16px;">
                    @foreach($items as $item)
                        <div style="display:flex;justify-content:space-between;gap:12px;margin-bottom:14px;font-size:13.5px;">
                            <div>
                                <div style="font-weight:500;">{{ $item['product']->name }}</div>
                                <div style="color:var(--ink-muted);">Qty: {{ $item['quantity'] }} × {{ pkr($item['unit_price']) }}</div>
                            </div>
                            <div style="font-weight:600;white-space:nowrap;">{{ pkr($item['line_total']) }}</div>
                        </div>
                    @endforeach
                </div>

                <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                    <span style="color:var(--ink-muted);">Subtotal</span>
                    <span>{{ pkr($subtotal) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                    <span style="color:var(--ink-muted);">Shipping</span>
                    <span>{{ $shipping > 0 ? pkr($shipping) : 'Free' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-top:14px;border-top:1px solid var(--border-hairline);font-size:18px;font-weight:600;margin-bottom:24px;">
                    <span>Total Payable</span>
                    <span>{{ pkr($total) }}</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Place Order →</button>
            </div>
        </form>
    </div>
</section>
@endsection
