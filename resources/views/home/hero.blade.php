<section class="hero-section">
    <div class="hero-gradient"></div>
    <div class="hero-glow"></div>
    <div class="hero-beans" aria-hidden="true">
        @foreach([['8%','15%','0s',18],['85%','20%','1.2s',14],['72%','70%','0.6s',16],['15%','75%','1.8s',12]] as $bean)
            <span class="hero-bean" style="left:{{ $bean[0] }};top:{{ $bean[1] }};width:{{ $bean[3] }}px;height:{{ $bean[3]*1.6 }}px;animation-delay:{{ $bean[2] }}"></span>
        @endforeach
    </div>
    <div class="hero-grid mx-auto max-w-7xl px-4 pb-12 pt-24 sm:pb-16 sm:pt-28 md:px-8 md:pt-32">
        <div class="hero-content reveal-up">
            <p class="hero-eyebrow">{{ $site['name'] }}</p>
            <h1 class="hero-heading">Sweet Melodies,<br><span class="text-gold">Bold Brews</span></h1>
            <p class="hero-subtext">Mumbai's artisan café — where chai, coffee, and conversation feel like home.</p>
            <div class="hero-actions">
                <a href="/menu" class="btn-gold">Explore Menu →</a>
                <a href="/reservations" class="btn-secondary hero-btn-secondary">Book a Table</a>
            </div>
        </div>
        <div class="hero-image-wrap reveal-up" style="--reveal-delay:120ms">
            <div class="hero-image-ring" aria-hidden="true"></div>
            <img
                src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=75"
                srcset="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=480&q=75 480w,
                        https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=75 800w"
                sizes="(max-width: 1024px) 70vw, 400px"
                width="800"
                height="800"
                alt="Premium coffee at Mithi Melody"
                class="hero-image"
                fetchpriority="high"
                decoding="async"
            >
            <div class="hero-image-badge">
                <span class="text-xs uppercase tracking-widest text-gold">Single Origin</span>
                <span class="font-display text-lg text-cream">Freshly Roasted</span>
            </div>
        </div>
    </div>
</section>
