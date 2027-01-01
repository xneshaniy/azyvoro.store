@extends('layouts.store')

@section('title', 'All Electrical Categories — Azyvoro')

@section('content')
<section class="section" style="padding-top:44px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Complete Directory</span>
                <h1 class="heading-lg" style="margin-top:8px;">Electrical <em>Departments.</em></h1>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Shop All Products →</a>
        </div>

        <div class="grid-4">
            @foreach($categories as $category)
                <div class="cat-card">
                    <a href="{{ route('categories.show', $category->slug) }}" class="cat-card-img">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                    </a>
                    <div class="cat-card-body">
                        <h2 class="cat-card-title">
                            <a href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a>
                        </h2>
                        <div class="cat-card-meta" style="margin-bottom:10px;">{{ $category->products_count }} Products</div>
                        @if($category->children->isNotEmpty())
                            <div style="display:flex;flex-direction:column;gap:4px;border-top:1px solid var(--border-hairline);padding-top:10px;">
                                @foreach($category->children as $sub)
                                    <a href="{{ route('categories.show', $sub->slug) }}" style="font-size:12.5px;color:var(--ink-muted);">
                                        · {{ $sub->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
