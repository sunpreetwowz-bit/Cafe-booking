@extends('layouts.site')

@section('title', 'Profile')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Your Account',
        'heroTitle' => $user->name,
        'heroDescription' => 'Update your details here.',
        'heroImage' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        @include('partials.profile-nav')

        <form action="/profile" method="POST" class="inner-card mx-auto mt-8 max-w-xl space-y-4">
            @csrf
            <h3 class="font-display text-xl">Edit Profile</h3>
            <div>
                <label class="mb-2 block text-sm font-medium text-espresso/80">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input-luxury" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-espresso/80">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-luxury">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-espresso/80">Address</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}" class="input-luxury">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-espresso/80">New Password (optional)</label>
                <input type="password" name="password" class="input-luxury">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-espresso/80">Confirm Password</label>
                <input type="password" name="password_confirmation" class="input-luxury">
            </div>
            <button type="submit" class="btn-gold">Save Profile</button>
        </form>
    </div>
</div>
@endsection
