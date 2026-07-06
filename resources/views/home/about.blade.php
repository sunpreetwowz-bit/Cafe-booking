<section class="about-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32 lg:py-40">
        <div class="about-grid">
            <div class="about-collage">
                @if($aboutPage->image_1)<div class="about-collage-main"><img src="{{ $aboutPage->image_1 }}" alt="" class="about-collage-img"></div>@endif
                @if($aboutPage->image_2)<div class="about-collage-secondary"><img src="{{ $aboutPage->image_2 }}" alt="" class="about-collage-img"></div>@endif
                @if($aboutPage->image_3)<div class="about-collage-accent"><img src="{{ $aboutPage->image_3 }}" alt="" class="about-collage-img"></div>@endif
            </div>
            <div class="about-content">
                <p class="section-subtitle !mt-0">{{ $aboutPage->subtitle ?? 'Our Story' }}</p>
                <h2 class="about-title">{{ $aboutPage->title }}</h2>
                <p class="about-lead">{{ $aboutPage->lead }}</p>
                <div class="about-pillars">
                    @foreach($pillars as $pillar)
                        <div class="about-pillar">
                            <h3 class="about-pillar-label">{{ $pillar->label }}</h3>
                            <p class="about-pillar-text">{{ $pillar->text }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="/about" class="about-link group">Read our full story →</a>
            </div>
        </div>
    </div>
</section>
