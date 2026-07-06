@extends('layouts.site')

@section('title', 'Events')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Events',
        'heroTitle' => 'What\'s On',
        'heroDescription' => 'Live music, chai tastings, and community gatherings.',
        'heroImage' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content-wide">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($events as $event)
                <article class="event-card">
                    <div class="event-card-image-wrap">
                        @if($event->image)
                            <img src="{{ $event->image }}" alt="{{ $event->title }}" class="event-card-image">
                        @endif
                    </div>
                    <div class="event-card-body">
                        <p class="event-card-schedule">{{ $event->schedule }}</p>
                        <h3 class="event-card-title">{{ $event->title }}</h3>
                        <p class="event-card-desc">{{ $event->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        @if($events->isEmpty())
            <p class="text-center text-espresso/50">No events scheduled. Check back soon!</p>
        @endif
    </div>
</div>
@endsection
