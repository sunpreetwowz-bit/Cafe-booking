@extends('layouts.site')

@section('title', 'Menu')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Indian Café',
        'heroTitle' => 'The Menu',
        'heroDescription' => 'Coffee, chai, desserts & snacks — freshly made, priced in ₹',
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        <div class="menu-toolbar">
            <form method="GET" action="/menu" class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap gap-2">
                    <a href="/menu" class="rounded-full px-4 py-2 text-sm transition-all {{ $activeCategory === 'all' ? 'bg-espresso text-cream shadow-md' : 'bg-cream text-espresso/70 hover:bg-gold/15' }}">All</a>
                    @foreach($categories as $cat)
                        <a href="/menu?category={{ $cat->id }}&search={{ $search }}"
                           class="rounded-full px-4 py-2 text-sm transition-all {{ (string)$activeCategory === (string)$cat->id ? 'bg-espresso text-cream shadow-md' : 'bg-cream text-espresso/70 hover:bg-gold/15' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
                <div class="relative w-full md:w-72">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search menu..." class="input-luxury !py-2.5">
                    @if($activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                </div>
            </form>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        @if($products->isEmpty())
            <p class="mt-16 text-center text-espresso/50">No items found. Try another category.</p>
        @endif
    </div>
</div>
@endsection
