<section class="membership-section site-section">
    <div class="membership-glow"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <svg class="mx-auto h-8 w-8 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 16.8 5.7 21l2.3-7-6-4.6h7.6z"/></svg>
            <p class="section-subtitle mt-4 !text-gold">Mithi Melody Club</p>
            <h2 class="mt-3 font-display text-4xl font-light tracking-wide text-cream md:text-5xl">Premium Membership</h2>
            <p class="mx-auto mt-4 max-w-lg text-sm font-light leading-relaxed text-cream/60 md:text-base">Join our loyalty circle and turn every sip into something extraordinary — crafted for guests who return.</p>
        </div>

        <div class="membership-card mx-auto mt-14 max-w-5xl">
            <div class="membership-card-frame"></div>
            <div class="grid gap-10 md:grid-cols-3 md:gap-8">
                <div class="membership-feature">
                    <div class="membership-feature-icon">✨</div>
                    <h3 class="membership-feature-title">Earn Points</h3>
                    <p class="membership-feature-desc">Collect rewards on every order, visit, and referral. Redeem for exclusive treats.</p>
                </div>
                <div class="membership-feature">
                    <div class="membership-feature-icon">☕</div>
                    <h3 class="membership-feature-title">Free Coffee</h3>
                    <p class="membership-feature-desc">Unlock complimentary signature brews as you reach milestone tiers.</p>
                </div>
                <div class="membership-feature">
                    <div class="membership-feature-icon">👑</div>
                    <h3 class="membership-feature-title">VIP Access</h3>
                    <p class="membership-feature-desc">Priority reservations, members-only events, and early access to seasonal menus.</p>
                </div>
            </div>
            <div class="membership-divider"></div>
            <div class="text-center">
                @auth
                    <p class="mb-6 text-sm text-cream/50">Welcome back, <span class="text-gold">{{ auth()->user()->name }}</span> · <span class="text-cream/70">{{ auth()->user()->reward_points }} points</span></p>
                    <a href="/profile/rewards" class="btn-gold !px-10 !py-4 !text-sm !tracking-[0.2em]">View My Membership</a>
                @else
                    <p class="mb-6 text-sm text-cream/50">Sign up today and earn <span class="text-gold">50 welcome points</span></p>
                    <a href="/register" class="btn-gold !px-10 !py-4 !text-sm !tracking-[0.2em]">Join Membership</a>
                @endauth
            </div>
        </div>
    </div>
</section>
