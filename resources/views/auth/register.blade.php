@extends('layouts.store')

@section('title', 'Create Account — Azyvoro')

@section('content')
<section class="section">
    <div class="container" style="max-width:520px;">
        <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:40px;">
            <span class="eyebrow">Join Azyvoro</span>
            <h1 class="heading-lg" style="margin:8px 0 24px;">Create <em>Account.</em></h1>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+92 300 1234567" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Create Account →</button>
            </form>

            <div style="margin-top:24px;padding-top:18px;border-top:1px solid var(--border-hairline);font-size:13.5px;text-align:center;">
                Already have an account? <a href="{{ route('login') }}" style="color:var(--accent-bronze);font-weight:600;">Sign in</a>
            </div>
        </div>
    </div>
</section>
@endsection
