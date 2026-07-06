<section class="testimonials-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <p class="section-subtitle">Guest Voices</p>
            <h2 class="section-title">Testimonials</h2>
        </div>

        <div class="testimonials-slider mt-14" data-slider="testimonials">
            <button type="button" class="testimonials-nav-btn" data-slider-prev aria-label="Previous">‹</button>
            <div class="testimonials-track">
                @foreach($testimonials as $i => $review)
                    <article class="testimonial-card {{ $i === 0 ? '' : 'hidden' }}" data-slide="{{ $i }}">
                        <div class="flex items-center gap-0.5">
                            @for($star = 1; $star <= 5; $star++)
                                <span class="text-lg {{ $star <= $review->rating ? 'text-gold' : 'text-espresso/15' }}">★</span>
                            @endfor
                        </div>
                        <blockquote class="testimonial-text">&ldquo;{{ $review->review }}&rdquo;</blockquote>
                        <div class="testimonial-author">
                            @if($review->photo)
                                <img src="{{ $review->photo }}" alt="{{ $review->name }}" class="testimonial-avatar">
                            @endif
                            <div>
                                <p class="testimonial-name">{{ $review->name }}</p>
                                <p class="testimonial-role">{{ $review->role }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <button type="button" class="testimonials-nav-btn" data-slider-next aria-label="Next">›</button>
        </div>

        <div class="mt-8 flex justify-center gap-2" data-slider-dots="testimonials">
            @foreach($testimonials as $i => $review)
                <button type="button" class="testimonials-dot {{ $i === 0 ? 'testimonials-dot-active' : '' }}" data-dot="{{ $i }}"></button>
            @endforeach
        </div>
    </div>
</section>
