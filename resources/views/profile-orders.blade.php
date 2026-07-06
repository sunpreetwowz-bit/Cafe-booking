@extends('layouts.site')

@section('title', 'My Orders')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Your Account',
        'heroTitle' => 'My Orders',
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        @include('partials.profile-nav')

        <div class="mt-8 space-y-4">
            @forelse($orders as $order)
                <div class="inner-card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-medium">{{ $order->order_number }}</p>
                            <p class="text-sm text-espresso/50">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="rounded-full bg-gold/20 px-3 py-1 text-xs capitalize text-espresso">{{ $order->status->value ?? $order->status }}</span>
                    </div>
                    <div class="mt-3 flex justify-between border-t border-espresso/5 pt-3">
                        <span class="text-sm text-espresso/60">{{ $order->items->count() }} items</span>
                        <span class="font-display text-lg">{{ format_inr($order->total) }}</span>
                    </div>
                </div>
            @empty
                <div class="inner-card text-center text-espresso/50">
                    No orders yet. <a href="/menu" class="text-gold hover:underline">Browse menu</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
