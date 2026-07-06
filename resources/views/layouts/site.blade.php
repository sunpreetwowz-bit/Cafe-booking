<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $site['tagline'] ?? 'Mithi Melody — artisan café in Mumbai.' }}">
    <title>@yield('title', $site['name']) — {{ $site['tagline'] }}</title>

    <link rel="dns-prefetch" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="{{ asset('css/site.css') }}" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="site-body flex min-h-screen flex-col @yield('body-class')">
    <a href="#main-content" class="skip-link">Skip to content</a>

    @include('partials.announcement')
    @include('partials.navbar')

    <main id="main-content" class="@yield('main-class', '') flex-1">
        @include('partials.alerts')
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
