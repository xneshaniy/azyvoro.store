@extends('layouts.store')

@section('title', 'Sign In — Azyvoro')

@section('content')
<section class="section">
    <div class="container" style="max-width:480px;">
        <div style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:40px;">
            <span class="eyebrow">Welcome Back</span>
            <h1 class="heading-lg" style="margin:8px 0 24px;">Account <em>Sign In.</em></h1>

            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:22px;">
                    <input type="checkbox" name="remember"> Keep me signed in
                </label>
                <button type="submit" class="btn btn-primary" style="width:100%;">Sign In →</button>
            </form>

            <div style="margin-top:24px;padding-top:18px;border-top:1px solid var(--border-hairline);font-size:13.5px;text-align:center;">
                New to Azyvoro? <a href="{{ route('register') }}" style="color:var(--accent-bronze);font-weight:600;">Create an account</a>
            </div>
        </div>
    </div>
</section>
@endsection
