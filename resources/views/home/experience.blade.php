@php
    $experiences = [
        ['title' => 'Cozy Interiors', 'description' => 'Warm seating, local art, and the cosy charm of a neighbourhood Mumbai café.', 'image' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80', 'link' => '/gallery'],
        ['title' => 'Live Music', 'description' => 'Acoustic evenings and jazz brunch under crystal light.', 'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80', 'link' => '/events'],
        ['title' => 'Private Dining', 'description' => 'Intimate tables for celebrations and quiet conversations.', 'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80', 'link' => '/reservations'],
        ['title' => 'Special Events', 'description' => 'Seasonal tastings, workshops, and curated gatherings.', 'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80', 'link' => '/events'],
    ];
@endphp

<section class="experience-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32 lg:py-40">
        <div class="text-center">
            <p class="section-subtitle">Beyond the Cup</p>
            <h2 class="section-title">Experience More Than Coffee</h2>
            <p class="mx-auto mt-6 max-w-xl text-base font-light leading-relaxed text-espresso/55 md:text-lg">A destination for ambiance, artistry, and unforgettable moments.</p>
        </div>
        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:gap-8">
            @foreach($experiences as $item)
                <a href="{{ $item['link'] }}" class="experience-card group">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="experience-card-image" loading="lazy" decoding="async">
                    <div class="experience-card-overlay"></div>
                    <div class="experience-card-content">
                        <h3 class="experience-card-title">{{ $item['title'] }}</h3>
                        <p class="experience-card-desc">{{ $item['description'] }}</p>
                        <span class="experience-card-link">Discover →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
