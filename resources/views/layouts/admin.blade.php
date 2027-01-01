<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — Azyvoro')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/azyvoro.css') }}">
    <style>
        .admin-shell { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .admin-sidebar { background: var(--ink-primary); color: var(--bg-alabaster); padding: 28px 20px; display: flex; flex-direction: column; }
        .admin-brand { font-family: var(--font-serif); font-size: 24px; letter-spacing: 0.2em; text-transform: uppercase; margin-bottom: 4px; }
        .admin-nav { list-style: none; padding: 0; margin: 28px 0; display: flex; flex-direction: column; gap: 4px; }
        .admin-nav a { display: block; padding: 10px 14px; font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(248,245,240,0.78); border-left: 2px solid transparent; }
        .admin-nav a:hover, .admin-nav a.active { color: #fff; background: rgba(255,255,255,0.06); border-left-color: var(--accent-bronze); }
        .admin-main { padding: 32px 36px; background: var(--bg-alabaster); }
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 28px; }
        .kpi-card { background: var(--bg-white); border: 1px solid var(--border-hairline); padding: 20px; }
        .kpi-val { font-family: var(--font-serif); font-size: 2rem; font-weight: 500; margin-top: 6px; }
        @media (max-width: 960px) {
            .admin-shell { grid-template-columns: 1fr; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div>
            <div class="admin-brand">Azyvoro</div>
            <div style="font-size:10px;letter-spacing:0.22em;text-transform:uppercase;color:var(--accent-bronze);">Control Panel</div>
        </div>

        <ul class="admin-nav">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a></li>
            <li><a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">Brands</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a></li>
            <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Customers</a></li>
            <li><a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">Messages</a></li>
            <li><a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Settings</a></li>
        </ul>

        <div style="margin-top:auto;padding-top:20px;border-top:1px solid rgba(255,255,255,0.12);display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('home') }}" target="_blank" style="font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:var(--accent-bronze);">View Storefront ↗</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background:none;border:none;padding:0;color:rgba(248,245,240,0.65);cursor:pointer;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;">Sign Out</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
