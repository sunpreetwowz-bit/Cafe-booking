<section class="page-hero">
    @if(!empty($heroImage))
        <img src="{{ $heroImage }}" alt="" class="page-hero-bg" loading="lazy" decoding="async">
    @endif
    <div class="page-hero-overlay"></div>
    <div class="page-hero-glow" aria-hidden="true"></div>
    <div class="page-hero-content mx-auto max-w-7xl px-4 py-20 md:px-8 md:py-28">
        @if(!empty($heroSubtitle))
            <p class="section-subtitle !mt-0 text-gold">{{ $heroSubtitle }}</p>
        @endif
        <h1 class="page-hero-title">{{ $heroTitle }}</h1>
        @if(!empty($heroDescription))
            <p class="page-hero-desc">{{ $heroDescription }}</p>
        @endif
    </div>
</section>
