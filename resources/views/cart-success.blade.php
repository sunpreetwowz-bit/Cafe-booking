@extends('layouts.site')

@section('title', 'Order Confirmed')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Success',
        'heroTitle' => 'Order Confirmed',
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content">
        <div class="inner-card mx-auto max-w-lg text-center">
            <p class="text-espresso/60">
                Thank you! Order <strong>{{ $order->order_number }}</strong> has been placed.
            </p>
            <a href="/profile/orders" class="btn-gold mt-8 inline-flex">View Orders</a>
        </div>
    </div>
</div>
@endsection
