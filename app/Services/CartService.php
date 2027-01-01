<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StoreSetting;

class CartService
{
    private const SESSION_KEY = 'azyvoro_cart';

    public function getItems(): array
    {
        $raw = session(self::SESSION_KEY, []);
        if (empty($raw)) {
            return [];
        }

        $products = Product::with('images')
            ->whereIn('id', array_keys($raw))
            ->active()
            ->get()
            ->keyBy('id');

        $items = [];
        foreach ($raw as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }
            $quantity = max(1, min((int) $qty, max(1, $product->stock_quantity)));
            $price = $product->effective_price;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $price,
                'line_total' => $price * $quantity,
            ];
        }

        return $items;
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = session(self::SESSION_KEY, []);
        $product = Product::active()->findOrFail($productId);
        $current = (int) ($cart[$productId] ?? 0);
        $newQty = max(1, min($current + $quantity, max(1, $product->stock_quantity)));
        $cart[$productId] = $newQty;
        session([self::SESSION_KEY => $cart]);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = session(self::SESSION_KEY, []);
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::active()->find($productId);
            if ($product) {
                $cart[$productId] = min($quantity, max(1, $product->stock_quantity));
            }
        }
        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $items = $this->getItems();
        $subtotal = collect($items)->sum('line_total');
        $count = collect($items)->sum('quantity');

        $shippingFee = (float) StoreSetting::getValue('shipping_fee', '350');
        $freeThreshold = (float) StoreSetting::getValue('free_shipping_threshold', '25000');

        $shipping = ($subtotal > 0 && $subtotal < $freeThreshold) ? $shippingFee : 0.0;

        return [
            'items' => $items,
            'count' => $count,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'free_threshold' => $freeThreshold,
            'total' => $subtotal + $shipping,
        ];
    }
}
