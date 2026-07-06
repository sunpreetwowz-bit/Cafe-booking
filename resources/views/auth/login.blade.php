@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="auth-layout">
    @include('partials.auth-visual', [
        'visualTitle' => 'Welcome Back',
        'visualDesc' => 'Sign in to order ahead, track rewards, and manage your reservations.',
    ])

    <div class="auth-layout-form-wrap">
        <div class="auth-layout-card">
            <div class="auth-card-header">
                <p class="auth-card-eyebrow">Member Login</p>
                <h1 class="auth-card-title">Sign In</h1>
                <p class="auth-card-sub">Good to see you again at Mithi Melody.</p>
            </div>

            <form action="/login" method="POST" class="auth-form">
                @csrf
                <div class="auth-field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-luxury" placeholder="you@example.com" required autofocus>
                </div>
                <div class="auth-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="input-luxury" placeholder="••••••••" required>
                </div>
                <label class="auth-remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
                <button type="submit" class="btn-gold auth-submit">Sign In</button>
            </form>

            <p class="auth-switch">
                New to Mithi Melody?
                <a href="/register">Create an account</a>
            </p>

            <div class="auth-demo">
                <p class="auth-demo-title">Demo accounts</p>
                <p><strong>Admin:</strong> admin@mithimelody.com / password</p>
                <p><strong>Customer:</strong> customer@mithimelody.com / password</p>
            </div>
        </div>
    </div>
</div>
@endsection
