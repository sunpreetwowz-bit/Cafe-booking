<section class="events-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32">
        <div class="text-center">
            <p class="section-subtitle">Gather & Celebrate</p>
            <h2 class="section-title">Events</h2>
        </div>

        @if($events->isEmpty())
            <p class="mx-auto mt-14 max-w-lg text-center text-espresso/55">No events scheduled yet. Check back soon!</p>
        @else
            <div class="mt-14 grid gap-8 md:grid-cols-3">
                @foreach($events as $event)
                    <article class="event-card group">
                        <div class="event-card-image-wrap">
                            @if($event->image)
                                <img src="{{ $event->image }}" alt="{{ $event->title }}" class="event-card-image">
                            @endif
                            <div class="event-card-icon">
                                @if($event->icon === 'heart')
                                    <svg class="h-5 w-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                @elseif($event->icon === 'cake')
                                    <svg class="h-5 w-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M4 9h16v10a2 2 0 01-2 2H6a2 2 0 01-2-2V9z"/></svg>
                                @else
                                    <svg class="h-5 w-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                                @endif
                            </div>
                        </div>
                        <div class="event-card-body">
                            <p class="event-card-schedule">{{ $event->schedule }}</p>
                            <h3 class="event-card-title">{{ $event->title }}</h3>
                            <p class="event-card-desc">{{ $event->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-12 text-center">
            <a href="/reservations" class="btn-gold">Book an Event</a>
        </div>
    </div>
</section>
