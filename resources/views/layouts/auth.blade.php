<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Account') — {{ $site['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="{{ asset('css/site.css') }}" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="auth-body">
    <header class="auth-header">
        <a href="/" class="auth-header-logo" aria-label="{{ $site['name'] }} home">
            @include('partials.logo', ['class' => 'h-12 w-auto sm:h-14'])
        </a>
        <a href="/" class="auth-header-back">← Back to café</a>
    </header>

    <main class="auth-main">
        @if(session('success'))
            <div class="auth-alert auth-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="auth-alert auth-alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="auth-alert auth-alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
