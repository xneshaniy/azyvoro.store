@extends('layouts.store')

@section('title', 'Contact Us — Azyvoro')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Engineering &amp; Sales Desk</span>
                <h1 class="heading-lg" style="margin-top:8px;">Get in <em>touch.</em></h1>
            </div>
        </div>

        <div class="grid-2" style="gap:40px;align-items:start;">
            <form action="{{ route('pages.contact.submit') }}" method="POST" style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:34px;">
                @csrf
                <div class="grid-2" style="gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject / Project Inquiry *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message →</button>
            </form>

            <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:34px;">
                <h2 class="font-serif" style="font-size:1.7rem;margin:0 0 18px;">Azyvoro Pakistan</h2>
                <p style="color:var(--ink-muted);margin:0 0 18px;">Need a BOQ quote for a house, commercial plaza, or solar installation? Reach our supply desk Monday through Saturday, 9:30 AM – 7:30 PM PKT.</p>
                <p style="margin:0 0 10px;"><strong>Address:</strong> {{ $storeAddress ?? 'Lahore, Pakistan' }}</p>
                <p style="margin:0 0 10px;"><strong>Phone / WhatsApp:</strong> {{ $storePhone ?? '+92 300 8459210' }}</p>
                <p style="margin:0;"><strong>Email:</strong> {{ $storeEmail ?? 'info@azyvoro.store' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
