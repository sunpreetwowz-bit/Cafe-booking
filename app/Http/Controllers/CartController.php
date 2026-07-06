<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CART PAGE — http://localhost:8000/cart
 *
 * Cart data is stored in session (see app/helpers.php).
 */
class CartController extends Controller
{
    public function index()
    {
        return view('cart', [
            'items' => cart_items(),
            'subtotal' => cart_subtotal(),
            'discount' => cart_discount(),
            'tax' => cart_tax(),
            'total' => cart_total(),
            'coupon' => cart_coupon(),
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        cart_add((int) $request->product_id, (int) ($request->quantity ?? 1));

        return redirect()->back()->with('success', 'Added to cart!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        cart_update((int) $request->product_id, (int) $request->quantity);

        return redirect('/cart');
    }

    public function remove(int $productId)
    {
        cart_remove($productId);

        return redirect('/cart');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);

        if (! cart_apply_coupon($request->coupon_code)) {
            return redirect('/cart')->with('error', 'Invalid coupon code.');
        }

        return redirect('/cart')->with('success', 'Coupon applied!');
    }

    public function checkout(Request $request, OrderService $orders)
    {
        $request->validate(['notes' => 'nullable|string|max:500']);

        if (count(cart_items()) === 0) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        $coupon = cart_coupon();

        $order = $orders->create(Auth::user(), [
            'items' => cart_order_items(),
            'coupon_code' => $coupon ? $coupon->code : null,
            'payment_method' => 'card',
            'notes' => $request->notes,
        ]);

        cart_clear();

        return redirect('/cart/success/'.$order->id);
    }

    public function success(int $orderId)
    {
        $order = Auth::user()->orders()->findOrFail($orderId);

        return view('cart-success', compact('order'));
    }
}
