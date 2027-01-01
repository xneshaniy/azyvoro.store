<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['category', 'brand', 'images']);

        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = Category::active()->with('children')->where('slug', $request->string('category'))->first();
            if ($activeCategory) {
                $catIds = $activeCategory->children->pluck('id')->push($activeCategory->id);
                $query->whereIn('category_id', $catIds);
            }
        }

        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->string('brand'))->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(sale_price, regular_price) >= ?', [(float) $request->input('min_price')]);
        }

        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(sale_price, regular_price) <= ?', [(float) $request->input('max_price')]);
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->topLevel()->with('children')->orderBy('sort_order')->get();
        $brands = Brand::active()->orderBy('name')->get();

        return view('storefront.shop', compact('products', 'categories', 'brands', 'activeCategory'));
    }

    public function categories()
    {
        $categories = Category::active()
            ->topLevel()
            ->with(['children' => fn ($q) => $q->active()])
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return view('storefront.categories', compact('categories'));
    }

    public function category(string $slug, Request $request)
    {
        $category = Category::active()->with('children')->where('slug', $slug)->firstOrFail();
        $request->merge(['category' => $category->slug]);

        return $this->index($request);
    }

    public function show(string $slug)
    {
        $product = Product::active()
            ->with(['category.parent', 'brand', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('storefront.product', compact('product', 'relatedProducts'));
    }
}
