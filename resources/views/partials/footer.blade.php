<footer class="footer">
    <div class="mx-auto max-w-7xl px-4 py-16 md:px-8 md:py-20">
        <div class="footer-grid">
            <div class="footer-col">
                @include('partials.logo', ['class' => 'h-20 w-auto md:h-24'])
                <p class="footer-story">{{ $site['short_story'] }}</p>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    @foreach($site['nav_links'] as $link)
                        <li><a href="{{ $link['url'] }}" class="footer-link">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Opening Hours</h4>
                <ul class="footer-hours">
                    @foreach($site['hours'] as $row)
                        <li class="footer-hours-row">
                            <span class="text-cream/80">{{ $row['days'] }}</span>
                            <span class="text-cream/55">{{ $row['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Contact</h4>
                <ul class="footer-contact">
                    <li>
                        <svg class="h-4 w-4 shrink-0 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $site['address'] }}</span>
                    </li>
                    <li>
                        <svg class="h-4 w-4 shrink-0 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="{{ $site['phone_link'] }}" class="footer-link">{{ $site['phone'] }}</a>
                    </li>
                    <li>
                        <svg class="h-4 w-4 shrink-0 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $site['email'] }}" class="footer-link">{{ $site['email'] }}</a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Follow Us</h4>
                <p class="mb-4 text-sm text-cream/55">Brews, melodies, and Mumbai moments.</p>
                <div class="footer-social">
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M13.5 8.5H16V5h-2.5C11.57 5 10 6.79 10 9.25V11H7v3.5h3V21h3.5v-6.5H17V11h-3.5V9.75c0-.97.78-1.25 1.5-1.25z"/></svg>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M18.244 3H21.5l-7.5 8.57L22 21h-6.59l-5.16-6.73L4.5 21H1.24l8.04-9.18L2 3h6.75l4.66 6.17L18.244 3z"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" class="footer-social-btn" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.76-1.77C18.12 5 12 5 12 5s-6.12 0-7.84.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.76 1.77C5.88 19 12 19 12 19s6.12 0 7.84-.43a2.5 2.5 0 0 0 1.76-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.5v-7l6 3.5-6 3.5z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} {{ $site['name'] }}. All rights reserved. Made with love in India.</p>
    </div>
</footer>
