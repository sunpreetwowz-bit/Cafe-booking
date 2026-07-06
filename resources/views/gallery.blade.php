@extends('layouts.site')

@section('title', 'Gallery')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Gallery',
        'heroTitle' => 'Café Moments',
        'heroDescription' => 'Brews, bites, and Bandra vibes.',
        'heroImage' => 'https://images.unsplash.com/photo-1453614512568-c4024d13c247?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        @php
            $galleryCategories = $items->pluck('category')->filter()->unique()->values();
        @endphp

        @if($items->isNotEmpty())
            <div class="flex flex-wrap justify-center gap-2" data-gallery-filters>
                <button type="button" class="gallery-filter-btn gallery-filter-btn-active" data-filter="All">All</button>
                @foreach($galleryCategories as $cat)
                    <button type="button" class="gallery-filter-btn" data-filter="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        @endif

        <div class="gallery-masonry {{ $items->isNotEmpty() ? 'mt-12' : '' }}" data-gallery-grid>
            @foreach($items as $item)
                <div class="gallery-masonry-item gallery-masonry-{{ $item->size ?: 'medium' }}" data-category="{{ $item->category ?? '' }}">
                    <div class="gallery-tile gallery-tile-{{ $item->size ?: 'medium' }} group">
                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="gallery-tile-image" loading="lazy">
                        <div class="gallery-tile-overlay"></div>
                        <div class="gallery-tile-caption">
                            <p class="gallery-tile-category">{{ $item->category }}</p>
                            <p class="gallery-tile-title">{{ $item->title }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($items->isEmpty())
            <p class="text-center text-espresso/50">No gallery items yet.</p>
        @endif
    </div>
</div>
@endsection
