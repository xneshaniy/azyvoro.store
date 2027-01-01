@extends('layouts.admin')

@section('title', 'Store Settings — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Configuration</span>
        <h1 class="heading-lg" style="margin-top:6px;">Store <em>Settings.</em></h1>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;max-width:760px;">
    @csrf
    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Store Name</label>
            <input type="text" name="store_name" value="{{ $settings['store_name'] }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Tagline</label>
            <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] }}" class="form-control">
        </div>
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Contact Email</label>
            <input type="email" name="store_email" value="{{ $settings['store_email'] }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Phone / WhatsApp</label>
            <input type="text" name="store_phone" value="{{ $settings['store_phone'] }}" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Store Address</label>
        <input type="text" name="store_address" value="{{ $settings['store_address'] }}" class="form-control">
    </div>

    <div class="form-group">
        <label class="form-label">Top Announcement Bar Text</label>
        <input type="text" name="announcement_bar" value="{{ $settings['announcement_bar'] }}" class="form-control">
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Standard Shipping Fee (PKR)</label>
            <input type="number" name="shipping_fee" value="{{ $settings['shipping_fee'] }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Free Shipping Threshold (PKR)</label>
            <input type="number" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] }}" class="form-control">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Save Settings</button>
</form>
@endsection
