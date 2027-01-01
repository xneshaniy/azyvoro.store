<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'revenue' => Order::where('order_status', '!=', 'cancelled')->sum('total_amount'),
            'orders_count' => Order::count(),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
            'products_count' => Product::count(),
            'categories_count' => Category::count(),
            'customers_count' => User::where('role', 'customer')->count(),
            'unread_messages' => ContactMessage::where('status', 'new')->count(),
        ];

        $recentOrders = Order::withCount('items')->latest()->take(8)->get();
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }
}
