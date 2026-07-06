@php
    $galleryCategories = $galleryItems->pluck('category')->filter()->unique()->values();
@endphp

<section class="gallery-section site-section" id="gallery">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <p class="section-subtitle">Visual Journey</p>
            <h2 class="section-title">Our Gallery</h2>
            <p class="mx-auto mt-4 max-w-xl text-espresso/55">Coffee art, cozy interiors, Indian fusion plates, and festive evenings at Mithi Melody.</p>
        </div>

        @if($galleryItems->isNotEmpty())
            <div class="mt-10 flex flex-wrap justify-center gap-2" data-gallery-filters>
                <button type="button" class="gallery-filter-btn gallery-filter-btn-active" data-filter="All">All</button>
                @foreach($galleryCategories as $cat)
                    <button type="button" class="gallery-filter-btn" data-filter="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>

            <div class="gallery-masonry mt-12" data-gallery-grid>
                @foreach($galleryItems as $item)
                    <div class="gallery-masonry-item gallery-masonry-{{ $item->size ?: 'medium' }}" data-category="{{ $item->category ?? '' }}">
                        <div class="gallery-tile gallery-tile-{{ $item->size ?: 'medium' }} group">
                            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="gallery-tile-image" loading="lazy">
                            <div class="gallery-tile-overlay"></div>
                            <div class="gallery-tile-caption">
                                <span class="gallery-tile-category">{{ $item->category }}</span>
                                <p class="gallery-tile-title">{{ $item->title }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mx-auto mt-14 max-w-lg text-center text-espresso/50">No gallery photos yet. Add them in Admin → Gallery.</p>
        @endif

        <div class="mt-14 text-center">
            <a href="/gallery" class="btn-gold">View Full Gallery</a>
        </div>
    </div>
</section>
