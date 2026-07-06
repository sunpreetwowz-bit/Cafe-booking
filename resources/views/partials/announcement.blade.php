<div class="announcement-bar">
    <div class="announcement-bar-inner">
        <span class="announcement-item">
            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/></svg>
            Fresh chai &amp; coffee daily
        </span>
        <span class="announcement-divider">|</span>
        <span class="announcement-item">
            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Open {{ $site['hours'][0]['time'] }}
        </span>
        <span class="announcement-divider">|</span>
        <a href="{{ $site['phone_link'] }}" class="announcement-link">
            <span class="announcement-item">
                <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                {{ $site['phone'] }}
            </span>
        </a>
        <span class="announcement-divider hidden sm:inline">|</span>
        <a href="/reservations" class="announcement-link hidden sm:inline-flex">Book a table</a>
    </div>
</div>
