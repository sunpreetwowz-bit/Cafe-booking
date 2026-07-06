<?php

/**
 * ============================================================
 * HELPER FUNCTIONS — small reusable tools for Blade views
 * Beginners: start here for price display and shopping cart logic.
 * ============================================================
 */

/** Show price in Indian Rupees, e.g. ₹250 */
if (! function_exists('format_inr')) {
    function format_inr(float|int|string|null $amount): string
    {
        return '₹'.number_format((float) $amount, 0, '.', ',');
    }
}

/** How many items are in the cart (shown in navbar) */
if (! function_exists('cart_count')) {
    function cart_count(): int
    {
        $total = 0;
        foreach (session('cart', []) as $row) {
            $total += (int) $row['quantity'];
        }

        return $total;
    }
}

/** Get cart rows with product details from database */
if (! function_exists('cart_items')) {
    function cart_items(): array
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return [];
        }

        $ids = [];
        foreach ($cart as $row) {
            $ids[] = $row['product_id'];
        }

        $products = \App\Models\Product::with('category')->whereIn('id', $ids)->get()->keyBy('id');
        $items = [];

        foreach ($cart as $row) {
            $product = $products[$row['product_id']] ?? null;
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => (int) $row['quantity'],
                ];
            }
        }

        return $items;
    }
}

/** Add one product to cart */
if (! function_exists('cart_add')) {
    function cart_add(int $productId, int $quantity = 1): void
    {
        $cart = session('cart', []);
        $found = false;

        foreach ($cart as $key => $row) {
            if ($row['product_id'] === $productId) {
                $cart[$key]['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        if (! $found) {
            $cart[] = ['product_id' => $productId, 'quantity' => $quantity];
        }

        session(['cart' => $cart]);
    }
}

/** Change quantity (0 removes the item) */
if (! function_exists('cart_update')) {
    function cart_update(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            cart_remove($productId);

            return;
        }

        $cart = session('cart', []);
        foreach ($cart as $key => $row) {
            if ($row['product_id'] === $productId) {
                $cart[$key]['quantity'] = $quantity;
            }
        }
        session(['cart' => $cart]);
    }
}

/** Remove one product from cart */
if (! function_exists('cart_remove')) {
    function cart_remove(int $productId): void
    {
        $cart = session('cart', []);
        $newCart = [];

        foreach ($cart as $row) {
            if ($row['product_id'] !== $productId) {
                $newCart[] = $row;
            }
        }

        session(['cart' => $newCart]);
    }
}

/** Empty cart after order */
if (! function_exists('cart_clear')) {
    function cart_clear(): void
    {
        session()->forget(['cart', 'cart_coupon']);
    }
}

if (! function_exists('cart_subtotal')) {
    function cart_subtotal(): float
    {
        $total = 0;
        foreach (cart_items() as $item) {
            $total += (float) $item['product']->price * $item['quantity'];
        }

        return round($total, 2);
    }
}

if (! function_exists('cart_coupon')) {
    function cart_coupon(): ?\App\Models\Coupon
    {
        $code = session('cart_coupon');
        if (! $code) {
            return null;
        }

        return \App\Models\Coupon::where('code', $code)->first();
    }
}

if (! function_exists('cart_apply_coupon')) {
    function cart_apply_coupon(string $code): bool
    {
        $coupon = \App\Models\Coupon::where('code', strtoupper($code))->first();

        if (! $coupon || ! $coupon->isValidFor(cart_subtotal())) {
            session()->forget('cart_coupon');

            return false;
        }

        session(['cart_coupon' => $coupon->code]);

        return true;
    }
}

if (! function_exists('cart_discount')) {
    function cart_discount(): float
    {
        $coupon = cart_coupon();

        return $coupon ? $coupon->calculateDiscount(cart_subtotal()) : 0;
    }
}

if (! function_exists('cart_tax')) {
    function cart_tax(): float
    {
        return round((cart_subtotal() - cart_discount()) * 0.05, 2);
    }
}

if (! function_exists('cart_total')) {
    function cart_total(): float
    {
        return round(cart_subtotal() - cart_discount() + cart_tax(), 2);
    }
}

/** Format cart for saving an order */
if (! function_exists('cart_order_items')) {
    function cart_order_items(): array
    {
        $items = [];
        foreach (cart_items() as $item) {
            $items[] = [
                'product_id' => $item['product']->id,
                'quantity' => $item['quantity'],
            ];
        }

        return $items;
    }
}
