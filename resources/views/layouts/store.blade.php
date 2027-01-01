<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Azyvoro — Architectural & Industrial Electrical Supply Pakistan')</title>
    <meta name="description" content="@yield('meta_description', 'Azyvoro.store — Certified electrical wires, switchgear, solar panels, hybrid inverters, LED lighting, and industrial equipment across Pakistan.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/azyvoro.css') }}">
    @stack('styles')
</head>
<body>
    <div class="announcement-bar">
        {{ $announcementBar ?? 'Nationwide Delivery Across Pakistan · Free Shipping Over Rs. 25,000' }}
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <nav aria-label="Primary Navigation">
                <button type="button" class="mobile-menu-btn" onclick="document.getElementById('mobileNav').classList.toggle('open')">Menu</button>
                <ul class="nav-links">
                    <li><a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') ? 'active' : '' }}">Shop All</a></li>
                    <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a></li>
                    <li><a href="{{ route('categories.show', 'solar-products') }}">Solar</a></li>
                    <li><a href="{{ route('categories.show', 'electrical-wires-cables') }}">Cables</a></li>
                    <li><a href="{{ route('pages.about') }}">Our Store</a></li>
                </ul>
            </nav>

            <a href="{{ route('home') }}" class="brand-mark">
                <span class="brand-title">Azyvoro</span>
                <span class="brand-sub">Electrical Supply · PK</span>
            </a>

            <div class="header-actions">
                <button type="button" onclick="document.getElementById('searchDrawer').classList.toggle('open')" style="background:none;border:none;cursor:pointer;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:500;color:var(--ink-primary);">
                    Search
                </button>
                <a href="{{ route('order.track') }}" class="nav-desktop-only" style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:500;">Track</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:600;color:var(--accent-bronze);">Admin</a>
                    @else
                        <a href="{{ route('account.dashboard') }}" style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:500;">Account</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:500;">Sign In</a>
                @endauth
                <a href="{{ route('cart.index') }}" style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:600;">
                    Bag ({{ $cartCount ?? 0 }})
                </a>
            </div>
        </div>

        <div id="searchDrawer" class="search-bar-panel">
            <div class="container">
                <form action="{{ route('shop.index') }}" method="GET" class="search-form-inline">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search wires, breakers, solar panels, SKU...">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                </form>
            </div>
        </div>

        <div id="mobileNav" class="mobile-nav-drawer">
            <a href="{{ route('shop.index') }}">Shop All Products</a>
            <a href="{{ route('categories.index') }}">All 20 Categories</a>
            <a href="{{ route('order.track') }}">Track Order</a>
            <a href="{{ route('pages.about') }}">About Us</a>
            <a href="{{ route('pages.contact') }}">Contact</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}">My Dashboard</a>
            @else
                <a href="{{ route('login') }}">Sign In / Register</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container" style="padding-top:20px;">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="container" style="padding-top:20px;">
                <div class="alert alert-error">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="font-serif" style="font-size:28px;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:12px;">Azyvoro</div>
                    <p style="color:rgba(248,245,240,0.72);font-size:14px;max-width:340px;margin:0 0 18px;">
                        Certified residential, architectural, and industrial electrical equipment delivered across Pakistan with verified manufacturer warranties.
                    </p>
                    <p style="font-size:13px;color:rgba(248,245,240,0.75);margin:0;">
                        {{ $storeAddress ?? 'Lahore, Pakistan' }}<br>
                        {{ $storePhone ?? '+92 300 8459210' }} · {{ $storeEmail ?? 'info@azyvoro.store' }}
                    </p>
                </div>

                <div>
                    <h4 class="footer-heading">Categories</h4>
                    <ul class="footer-links">
                        @if(isset($navCategories))
                            @foreach($navCategories as $cat)
                                <li><a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        @endif
                        <li><a href="{{ route('categories.index') }}">View All 20 Categories →</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Customer Care</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('order.track') }}">Track Your Order</a></li>
                        <li><a href="{{ route('cart.index') }}">Shopping Bag</a></li>
                        <li><a href="{{ route('pages.contact') }}">Contact Engineering Desk</a></li>
                        <li><a href="{{ route('pages.about') }}">About Azyvoro</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Policies</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('pages.privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.terms') }}">Terms & Conditions</a></li>
                        <li><a href="{{ route('pages.returns') }}">Return & Refund Policy</a></li>
                        <li><a href="{{ route('login') }}">Customer / Admin Sign In</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} Azyvoro (azyvoro.store). All rights reserved.</span>
                <span>Currency: Pakistani Rupee (PKR) · Nationwide Pakistan Delivery</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
