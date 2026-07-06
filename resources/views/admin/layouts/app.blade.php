<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Mithi Melody</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
    <div class="admin-overlay" id="admin-overlay"></div>

    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-brand">
            <a href="/admin" class="admin-brand-link">
                <img src="{{ asset('images/logo-mark.svg') }}" alt="" class="admin-brand-mark" aria-hidden="true">
                <div class="admin-brand-text">
                    <span class="admin-brand-eyebrow">Mithi Melody</span>
                    <span class="admin-brand-title">Admin Panel</span>
                </div>
            </a>
        </div>

        <nav class="admin-nav">
            <p class="nav-group-label">Overview</p>
            <a href="/admin" class="admin-nav-link {{ request()->is('admin') && !request()->is('admin/*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">◈</span> Dashboard
            </a>

            <p class="nav-group-label">Menu</p>
            <a href="/admin/categories" class="admin-nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">☰</span> Categories
            </a>
            <a href="/admin/products" class="admin-nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">☕</span> Products
            </a>
            <a href="/admin/coupons" class="admin-nav-link {{ request()->is('admin/coupons*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">🎁</span> Coupons
            </a>

            <p class="nav-group-label">Operations</p>
            <a href="/admin/orders" class="admin-nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">📦</span> Orders
            </a>
            <a href="/admin/reservations" class="admin-nav-link {{ request()->is('admin/reservations*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">📅</span> Reservations
            </a>
            <a href="/admin/customers" class="admin-nav-link {{ request()->is('admin/customers*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">👥</span> Customers
            </a>

            <p class="nav-group-label">Website Content</p>
            <a href="/admin/gallery" class="admin-nav-link {{ request()->is('admin/gallery*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">🖼</span> Gallery
            </a>
            <a href="/admin/testimonials" class="admin-nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">★</span> Testimonials
            </a>
            <a href="/admin/events" class="admin-nav-link {{ request()->is('admin/events*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">🎵</span> Events
            </a>
            <a href="/admin/pages" class="admin-nav-link {{ request()->is('admin/pages*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">📄</span> About & Story
            </a>
            <a href="/admin/story" class="admin-nav-link {{ request()->is('admin/story*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">✦</span> Story Pillars
            </a>
            <a href="/admin/contact" class="admin-nav-link {{ request()->is('admin/contact*') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">✉</span> Contact
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            @php $user = auth()->user(); @endphp
            <div class="admin-user-card">
                <div class="admin-user-avatar">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</div>
                <div class="admin-user-meta">
                    <div class="admin-user-name">{{ $user->name ?? 'Admin' }}</div>
                    <div class="admin-user-role">Administrator</div>
                </div>
            </div>
            <form action="/admin/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-sidebar-logout">Sign Out</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="admin-menu-toggle" id="admin-menu-toggle" aria-label="Open menu">
                    <span></span><span></span><span></span>
                </button>
                <div class="admin-topbar-titles">
                    <span class="admin-topbar-eyebrow">@yield('title', 'Admin')</span>
                    <span class="admin-topbar-title">Mithi Melody Café</span>
                </div>
            </div>
            <div class="admin-topbar-actions">
                <a href="/" target="_blank" class="btn btn-sm btn-outline btn-view-site">
                    <span aria-hidden="true">↗</span>
                    <span class="btn-view-site-label">View Website</span>
                </a>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="alert-icon" aria-hidden="true">✓</span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <span class="alert-icon" aria-hidden="true">!</span>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <span class="alert-icon" aria-hidden="true">!</span>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
