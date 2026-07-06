<section class="offers-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <p class="section-subtitle">Limited Time</p>
            <h2 class="section-title">Special Offers</h2>
        </div>

        @if($coupons->isEmpty())
            <p class="mx-auto mt-14 max-w-lg text-center text-espresso/55">No active coupons yet. Add them in Admin → Coupons.</p>
        @else
            <div class="offers-slider mt-14" data-slider="offers">
                <button type="button" class="offers-nav-btn offers-nav-prev" data-slider-prev aria-label="Previous">‹</button>
                <div class="offers-track">
                    @foreach($coupons as $i => $coupon)
                        @php
                            $theme = ['burgundy', 'gold', 'sage'][$i % 3];
                            $discountLabel = $coupon->type === 'percentage' ? $coupon->value.'% off' : format_inr($coupon->value).' off';
                        @endphp
                        <article class="offer-card offer-card-{{ $theme }} {{ $i === 0 ? '' : 'hidden' }}" data-slide="{{ $i }}">
                            <div class="offer-card-glow"></div>
                            <div class="offer-card-inner">
                                <div class="offer-card-left">
                                    <span class="offer-badge">{{ $coupon->code }}</span>
                                    <div class="offer-icon-wrap">🎁</div>
                                    <h3 class="offer-title">{{ $coupon->description ?: $coupon->code }}</h3>
                                    <p class="offer-tagline">{{ $discountLabel }}</p>
                                </div>
                                <div class="offer-card-right">
                                    <p class="offer-description">Enjoy this deal at Mithi Melody. Minimum order {{ format_inr($coupon->min_order) }}.</p>
                                    <p class="offer-detail">✨ {{ $coupon->max_uses ? 'Uses: '.$coupon->used_count.'/'.$coupon->max_uses : 'Available while stocks last' }}</p>
                                    <p class="offer-code">Use code <span class="offer-code-value">{{ $coupon->code }}</span> at checkout</p>
                                    <a href="/menu" class="btn-gold mt-8 inline-flex">Order Now</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <button type="button" class="offers-nav-btn offers-nav-next" data-slider-next aria-label="Next">›</button>
            </div>
            <div class="mt-10 flex items-center justify-center gap-3" data-slider-dots="offers">
                @foreach($coupons as $i => $coupon)
                    <button type="button" class="offers-dot {{ $i === 0 ? 'offers-dot-active' : '' }}" data-dot="{{ $i }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>
