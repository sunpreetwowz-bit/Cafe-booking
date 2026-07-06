@extends('layouts.site')

@section('title', 'Reward Points')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Your Account',
        'heroTitle' => 'Reward Points',
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        @include('partials.profile-nav')

        <div class="mt-8">
            <div class="inner-card mx-auto max-w-md text-center">
                <p class="text-xs uppercase tracking-[0.25em] text-gold">Your Balance</p>
                <p class="font-display text-5xl text-espresso">{{ $user->reward_points }}</p>
            </div>

            <form action="/profile/redeem" method="POST" class="inner-card mx-auto mt-6 max-w-md">
                @csrf
                <h3 class="font-display text-lg">Redeem Points</h3>
                <div class="mt-4 flex gap-3">
                    <input type="number" name="points" min="10" value="50" class="input-luxury flex-1">
                    <button type="submit" class="btn-gold">Redeem</button>
                </div>
            </form>

            <div class="mx-auto mt-6 max-w-md space-y-2">
                @foreach($transactions as $tx)
                    <div class="flex justify-between rounded-xl border border-espresso/5 bg-white px-4 py-3 text-sm shadow-sm">
                        <span>{{ $tx->description }}</span>
                        <span class="{{ $tx->points > 0 ? 'text-sage' : 'text-burgundy' }}">{{ $tx->points > 0 ? '+' : '' }}{{ $tx->points }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
