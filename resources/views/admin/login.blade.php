<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Mithi Melody</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-login-body">
    <div class="login-page">
        <div class="login-shell">
            <div class="login-visual" aria-hidden="true">
                <div class="login-visual-content">
                    <p class="login-visual-eyebrow">Mithi Melody</p>
                    <h2 class="login-visual-title">Café Admin</h2>
                    <p class="login-visual-desc">Manage menu, orders, reservations, and website content in one place.</p>
                </div>
            </div>

            <div class="login-card">
                <div class="login-brand">
                    <img src="{{ asset('images/logo-mark.svg') }}" alt="Mithi Melody">
                    <small>Admin Panel</small>
                </div>

                <h1 class="login-title">Welcome Back</h1>
                <p class="login-sub">Sign in to manage your café.</p>

                @if(session('error'))
                    <div class="alert alert-error login-alert">
                        <span class="alert-icon">!</span>
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/admin/login" class="login-form">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@mithimelody.com" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <label class="checkbox login-remember">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>

                    <button type="submit" class="btn btn-primary login-submit">Sign In to Admin</button>
                </form>

                <div class="login-hint">
                    <strong>Demo login</strong><br>
                    Email: admin@mithimelody.com<br>
                    Password: password
                </div>

                <p class="login-back">
                    <a href="/">← Back to website</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
