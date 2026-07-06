@extends('layouts.site')

@section('title', 'Reservations')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Reserve',
        'heroTitle' => 'Book a Table',
        'heroDescription' => 'Chai, coffee, brunch, or celebrations — reserve your spot in Bandra.',
        'heroImage' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        <div class="grid gap-10 lg:grid-cols-5">
            <div class="inner-card lg:col-span-2">
                <h3 class="font-display text-xl text-espresso">Visit Details</h3>
                <ul class="mt-6 space-y-4 text-sm text-espresso/60">
                    <li><strong class="text-espresso">Location:</strong><br>{{ $site['address'] }}</li>
                    <li><strong class="text-espresso">Phone:</strong><br>
                        <a href="{{ $site['phone_link'] }}" class="text-gold hover:underline">{{ $site['phone'] }}</a>
                    </li>
                    <li><strong class="text-espresso">Tip:</strong> Book 24 hours ahead for weekends and events.</li>
                </ul>
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Table" class="mt-6 w-full rounded-xl object-cover shadow-md">
            </div>

            <form action="/reservations" method="POST" class="inner-card space-y-4 lg:col-span-3">
                @csrf
                <h3 class="font-display text-xl text-espresso">Reservation Form</h3>

                <div>
                    <label class="mb-2 block text-sm font-medium text-espresso/80">Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="input-luxury" required>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-espresso/80">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="input-luxury" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-espresso/80">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" class="input-luxury" required>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-espresso/80">Guests</label>
                        <input type="number" name="guests" min="1" max="20" value="{{ old('guests', 2) }}" class="input-luxury" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-espresso/80">Date</label>
                        <input type="date" name="reservation_date" value="{{ old('reservation_date') }}" class="input-luxury" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-espresso/80">Time</label>
                        <input type="time" name="reservation_time" value="{{ old('reservation_time', '18:00') }}" class="input-luxury" required>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-espresso/80">Special Requests</label>
                    <textarea name="notes" class="input-luxury" rows="3" placeholder="Occasion, dietary needs...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn-gold w-full">Request Reservation</button>
            </form>
        </div>
    </div>
</div>
@endsection
