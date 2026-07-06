@extends('layouts.site')

@section('title', 'Cart')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => count($items) ? 'Checkout' : 'Cart',
        'heroTitle' => 'Your Order',
        'heroDescription' => count($items) ? count($items).' item(s) in your cart' : "Nothing here yet — let's fix that!",
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        @if(count($items) === 0)
            <div class="inner-card mx-auto max-w-lg text-center">
                <p class="text-espresso/60">Discover our menu and add something delightful.</p>
                <a href="/menu" class="btn-gold mt-8 inline-flex">Browse Menu</a>
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    @foreach($items as $item)
                        <div class="inner-card flex flex-wrap items-center gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-gold/15 font-display text-2xl text-espresso">
                                {{ substr($item['product']->name, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-display text-lg">{{ $item['product']->name }}</h3>
                                <p class="text-sm text-gold">{{ format_inr($item['product']->price) }} each</p>
                            </div>
                            <form action="/cart/update" method="POST" class="flex items-center gap-2 rounded-full border border-espresso/10 px-2 py-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" class="w-12 border-0 bg-transparent text-center text-sm outline-none">
                                <button type="submit" class="text-xs text-gold">Update</button>
                            </form>
                            <p class="font-medium">{{ format_inr($item['product']->price * $item['quantity']) }}</p>
                            <form action="/cart/remove/{{ $item['product']->id }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm text-burgundy/60 hover:text-burgundy">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="inner-card h-fit lg:sticky lg:top-28">
                    <h3 class="font-display text-xl text-espresso">Order Summary</h3>

                    <form action="/cart/coupon" method="POST" class="mt-4 flex gap-2">
                        @csrf
                        <input type="text" name="coupon_code" class="input-luxury flex-1 !py-2.5" placeholder="Coupon code" value="{{ $coupon?->code }}">
                        <button type="submit" class="btn-secondary">Apply</button>
                    </form>
                    @if($coupon)
                        <p class="mt-2 text-sm text-sage">Coupon applied: -{{ format_inr($discount) }}</p>
                    @endif

                    <form action="/cart/checkout" method="POST">
                        @csrf
                        <textarea name="notes" class="input-luxury mt-4" rows="2" placeholder="Special instructions (optional)"></textarea>

                        <div class="mt-6 space-y-2 border-t border-espresso/10 pt-4 text-sm">
                            <div class="flex justify-between"><span>Subtotal</span><span>{{ format_inr($subtotal) }}</span></div>
                            @if($discount > 0)
                                <div class="flex justify-between text-sage"><span>Discount</span><span>-{{ format_inr($discount) }}</span></div>
                            @endif
                            <div class="flex justify-between"><span>GST (5%)</span><span>{{ format_inr($tax) }}</span></div>
                            <div class="flex justify-between border-t border-espresso/10 pt-2 font-display text-xl"><span>Total</span><span>{{ format_inr($total) }}</span></div>
                        </div>

                        @auth
                            <button type="submit" class="btn-gold mt-6 w-full">Place Order</button>
                        @else
                            <a href="/login" class="btn-gold mt-6 block w-full text-center">Sign In to Order</a>
                        @endauth
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
