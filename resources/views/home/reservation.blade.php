<section class="reservation-section site-section" id="reservation">
    <div class="reservation-bg"></div>
    <div class="reservation-overlay"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <svg class="mx-auto h-8 w-8 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <p class="section-subtitle mt-4 !text-gold">Reservation</p>
            <h2 class="mt-3 font-display text-4xl font-light tracking-wide text-cream md:text-5xl">Book Your Table</h2>
            <p class="mx-auto mt-4 max-w-lg text-sm font-light tracking-[0.15em] text-cream/60 uppercase">{{ $site['address'] }}</p>
        </div>

        <div class="reservation-grid mt-14">
            <div class="reservation-preview">
                <div class="reservation-preview-frame">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80" alt="Table at Mithi Melody" class="reservation-preview-image">
                    <div class="reservation-preview-caption">
                        <span class="text-xs uppercase tracking-[0.3em] text-gold">Preview</span>
                        <p class="mt-1 font-display text-2xl text-cream">Your Table Awaits</p>
                    </div>
                </div>
            </div>

            <div class="reservation-card">
                <h3 class="reservation-card-title">Reserve Your Experience</h3>
                <p class="reservation-card-sub">Or call us at <a href="{{ $site['phone_link'] }}" class="text-gold hover:text-gold-light">{{ $site['phone'] }}</a></p>

                <form action="/reservations" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="reservation-field">
                            <label class="reservation-label">Name</label>
                            <input type="text" name="name" class="reservation-input reservation-input-plain" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                        </div>
                        <div class="reservation-field">
                            <label class="reservation-label">Email</label>
                            <input type="email" name="email" class="reservation-input reservation-input-plain" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                        </div>
                        <div class="reservation-field">
                            <label class="reservation-label">Phone</label>
                            <input type="tel" name="phone" class="reservation-input reservation-input-plain" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="reservation-field">
                            <label class="reservation-label">Date</label>
                            <input type="date" name="reservation_date" class="reservation-input reservation-input-plain" required>
                        </div>
                        <div class="reservation-field">
                            <label class="reservation-label">Time</label>
                            <input type="time" name="reservation_time" value="19:00" class="reservation-input reservation-input-plain" required>
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="reservation-field">
                            <label class="reservation-label">Guests</label>
                            <select name="guests" class="reservation-input reservation-select" required>
                                @for($n = 1; $n <= 8; $n++)
                                    <option value="{{ $n }}">{{ $n }} {{ $n === 1 ? 'Guest' : 'Guests' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="reservation-field">
                            <label class="reservation-label">Occasion</label>
                            <select name="notes" class="reservation-input reservation-select">
                                <option value="Occasion: Casual Dining">Casual Dining</option>
                                <option value="Occasion: Birthday Celebration">Birthday Celebration</option>
                                <option value="Occasion: Anniversary">Anniversary</option>
                                <option value="Occasion: Date Night">Date Night</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-gold w-full !py-4 !text-sm !tracking-[0.2em]">Reserve Now</button>
                    <p class="text-center text-xs text-cream/40">Need a larger party? <a href="/reservations" class="text-gold/80 hover:text-gold">Full reservation form</a></p>
                </form>
            </div>
        </div>
    </div>
</section>
