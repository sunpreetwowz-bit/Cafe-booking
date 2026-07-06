@php
    $isHome = request()->is('/');
    $navClass = $isHome ? 'navbar-transparent' : 'navbar-glass-light';
    $iconClass = $isHome ? 'navbar-icon-dark' : 'navbar-icon-light';
    $linkClass = $isHome ? 'nav-link-dark' : 'nav-link-light';
    $reserveClass = $isHome ? 'navbar-reserve-hero' : 'navbar-reserve-default';
@endphp

<div class="mobile-nav-overlay hidden" id="mobile-nav-overlay" aria-hidden="true"></div>

<header class="navbar sticky top-0 z-50 transition-all duration-300 {{ $navClass }}" id="site-navbar">
    <div class="navbar-grid mx-auto max-w-7xl px-4 py-2.5 sm:py-3 md:px-8 md:py-4">
        <div class="navbar-logo-slot justify-self-start">
            @include('partials.logo', ['class' => 'brand-logo-mark h-14 w-auto sm:h-[4.5rem] md:h-20'])
        </div>

        <nav class="hidden items-center justify-center gap-5 lg:flex xl:gap-8" id="desktop-nav" aria-label="Main">
            @foreach($site['nav_links'] as $link)
                @php
                    $isActive = $link['url'] === '/' ? request()->is('/') : request()->is(ltrim($link['url'], '/'));
                @endphp
                <a href="{{ $link['url'] }}" class="nav-link {{ $linkClass }} {{ $isActive ? 'nav-link-active' : '' }}">
                    {{ strtoupper($link['label']) }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center justify-end gap-1.5 sm:gap-3">
            <a href="/cart" class="navbar-icon-btn {{ $iconClass }}" aria-label="Cart ({{ cart_count() }} items)">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                @if(cart_count() > 0)
                    <span class="cart-badge">{{ cart_count() }}</span>
                @endif
            </a>

            @auth
                <a href="/profile" class="navbar-icon-btn {{ $iconClass }} hidden sm:inline-flex" aria-label="Profile">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </a>
            @endauth

            <a href="/reservations" class="navbar-reserve-btn hidden sm:inline-flex {{ $reserveClass }}">Reservation</a>

            <button type="button" class="mobile-menu-btn lg:hidden {{ $isHome ? 'text-cream' : 'text-espresso' }}" id="mobile-menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="h-6 w-6 menu-open-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg class="h-6 w-6 menu-close-icon hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <div class="mobile-menu hidden lg:hidden" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Mobile navigation">
        <div class="mobile-menu-inner">
            @foreach($site['nav_links'] as $link)
                @php
                    $isActive = $link['url'] === '/' ? request()->is('/') : request()->is(ltrim($link['url'], '/'));
                @endphp
                <a href="{{ $link['url'] }}" class="nav-mobile-link {{ $isActive ? 'nav-mobile-link-active' : '' }}">{{ strtoupper($link['label']) }}</a>
            @endforeach

            <div class="mobile-menu-actions">
                <a href="/reservations" class="btn-gold w-full text-center">Book a Table</a>
                <a href="/cart" class="btn-secondary w-full text-center !border-cream/20 !text-cream">View Cart</a>
            </div>

            <div class="mobile-menu-auth">
                @auth
                    <p class="mobile-menu-user">{{ auth()->user()->name }}</p>
                    <a href="/profile" class="nav-mobile-link !border-0">My Profile</a>
                    @if(auth()->user()->isAdmin())
                        <a href="/admin" class="nav-mobile-link !border-0">Admin Dashboard</a>
                    @endif
                    <form action="/logout" method="POST">@csrf<button type="submit" class="nav-mobile-link !border-0 w-full text-left">Logout</button></form>
                @else
                    <a href="/login" class="btn-gold w-full text-center">Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</header>
