@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-layout">
    @include('partials.auth-visual', [
        'visualTitle' => 'Join the Club',
        'visualDesc' => 'Create an account and start earning reward points with every order.',
    ])

    <div class="auth-layout-form-wrap">
        <div class="auth-layout-card">
            <div class="auth-card-header">
                <p class="auth-card-eyebrow">New Member</p>
                <h1 class="auth-card-title">Create Account</h1>
                <p class="auth-card-sub">A few details and you're ready to order.</p>
            </div>

            <form action="/register" method="POST" class="auth-form">
                @csrf
                <div class="auth-field">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="input-luxury" required>
                </div>
                <div class="auth-field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-luxury" required>
                </div>
                <div class="auth-field">
                    <label for="phone">Phone <span class="text-espresso/40">(optional)</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="input-luxury">
                </div>
                <div class="auth-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="input-luxury" required>
                </div>
                <div class="auth-field">
                    <label for="password_confirmation">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input-luxury" required>
                </div>
                <button type="submit" class="btn-gold auth-submit">Create Account</button>
            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="/login">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
