<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::active()
            ->topLevel()
            ->where('is_featured', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $allTopCategories = Category::active()
            ->topLevel()
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::active()
            ->with(['category', 'brand', 'images'])
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->with(['category', 'brand', 'images'])
            ->latest()
            ->take(8)
            ->get();

        $brands = Brand::active()->orderBy('name')->get();

        return view('storefront.home', compact(
            'featuredCategories',
            'allTopCategories',
            'featuredProducts',
            'newArrivals',
            'brands'
        ));
    }
}
