<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        $searched = false;

        if ($request->filled('order_number')) {
            $searched = true;
            $order = Order::with('items')
                ->where('order_number', trim((string) $request->input('order_number')))
                ->when($request->filled('email'), fn ($q) => $q->where('customer_email', trim((string) $request->input('email'))))
                ->first();
        }

        return view('storefront.track-order', compact('order', 'searched'));
    }
}
