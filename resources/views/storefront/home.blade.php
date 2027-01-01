@extends('layouts.store')

@section('title', 'Azyvoro — Certified Electrical & Solar Supply Pakistan')

@section('content')
    <!-- Editorial Split Hero (Matching Reference Style) -->
    <section class="hero-split">
        <div class="hero-content">
            <span class="eyebrow">The Architectural &amp; Power Series · {{ date('Y') }}</span>
            <h1 class="heading-xl" style="margin-top:16px;">
                Powering spaces<br>to <em>live in.</em>
            </h1>
            <p class="hero-subtitle">
                Precision electrical hardware, pure copper conductors, hybrid solar systems, and architectural lighting curated for Pakistan’s homes and industries.
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <a href="{{ route('shop.index') }}" class="btn btn-primary">
                    Shop The Collection <span aria-hidden="true">→</span>
                </a>
                <a href="{{ route('categories.index') }}" class="btn btn-outline">
                    Browse 20 Categories
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="{{ asset('images/hero-electrical.svg') }}" alt="Azyvoro Architectural Electrical Hardware">
        </div>
    </section>

    <!-- Trust Strip -->
    <section class="trust-strip">
        <div class="container trust-grid">
            <div class="trust-item">
                <strong>100% Genuine Stock</strong>
                <span>Factory-sealed certified brands</span>
            </div>
            <div class="trust-item">
                <strong>PKR Nationwide COD</strong>
                <span>Cash on delivery across Pakistan</span>
            </div>
            <div class="trust-item">
                <strong>Official Warranties</strong>
                <span>Brand-backed replacement support</span>
            </div>
            <div class="trust-item">
                <strong>Project &amp; Bulk Supply</strong>
                <span>Dedicated contractor pricing</span>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Curated Departments</span>
                    <h2 class="heading-lg" style="margin-top:8px;">Essential <em>categories.</em></h2>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline btn-sm">All 20 Categories →</a>
            </div>

            <div class="grid-4">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="cat-card">
                        <div class="cat-card-img">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                        </div>
                        <div class="cat-card-body">
                            <h3 class="cat-card-title">{{ $category->name }}</h3>
                            <div class="cat-card-meta">{{ $category->products_count }} Products</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section" style="background:var(--bg-white);border-top:1px solid var(--border-hairline);border-bottom:1px solid var(--border-hairline);">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Engineer’s Selection</span>
                    <h2 class="heading-lg" style="margin-top:8px;">Signature <em>hardware.</em></h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Explore Catalog →</a>
            </div>

            <div class="grid-4">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Complete 20-Category Directory Strip -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Complete Index</span>
                    <h2 class="heading-lg" style="margin-top:8px;">Every department, <em>in stock.</em></h2>
                </div>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                @foreach($allTopCategories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}"
                       style="padding:10px 18px;background:var(--bg-white);border:1px solid var(--border-hairline);font-size:12px;letter-spacing:0.08em;text-transform:uppercase;">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- New Arrivals -->
    <section class="section" style="padding-top:10px;">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Latest Inventory</span>
                    <h2 class="heading-lg" style="margin-top:8px;">New <em>arrivals.</em></h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">View All →</a>
            </div>
            <div class="grid-4">
                @foreach($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
