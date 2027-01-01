<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $summary = $this->cart->summary();

        return view('storefront.cart', $summary);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $this->cart->add((int) $data['product_id'], (int) ($data['quantity'] ?? 1));

        return back()->with('success', 'Item added to your Azyvoro bag.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $this->cart->update((int) $data['product_id'], (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $this->cart->remove((int) $data['product_id']);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
