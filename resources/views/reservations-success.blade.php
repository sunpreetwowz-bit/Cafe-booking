@extends('layouts.site')

@section('title', 'Reservation Confirmed')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Confirmed',
        'heroTitle' => 'Table Reserved',
        'heroImage' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content">
        <div class="inner-card mx-auto max-w-lg text-center">
            <h2 class="font-display text-3xl text-espresso">We Look Forward to Welcoming You</h2>
            <p class="mt-4 text-espresso/60">Our team will confirm your reservation shortly.</p>
            <a href="/" class="btn-gold mt-8 inline-flex">Back to Home</a>
        </div>
    </div>
</div>
@endsection
