@extends('layouts.site')

@section('title', 'Contact')

@section('content')
<div class="page-layout">
    @include('partials.page-hero', [
        'heroSubtitle' => 'Get in Touch',
        'heroTitle' => 'Contact Us',
        'heroDescription' => "We'd love to hear from you — visit, call, or drop us a message.",
        'heroImage' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80',
    ])

    <div class="page-content">
        <div class="inner-card-grid">
            @foreach($cards as $item)
                <div class="contact-card">
                    <div>
                        <h3 class="font-display text-lg text-espresso">{{ $item->title }}</h3>
                        @if(in_array($item->type, ['phone', 'email']))
                            @php
                                $href = $item->type === 'phone'
                                    ? 'tel:'.preg_replace('/\s+/', '', $item->content)
                                    : 'mailto:'.$item->content;
                            @endphp
                            <a href="{{ $href }}" class="mt-2 inline-block text-sm text-gold hover:underline">{{ $item->content }}</a>
                        @else
                            <p class="mt-2 text-sm leading-relaxed text-espresso/60">{{ $item->content }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($hours->count())
            <div class="inner-card mt-8">
                <h3 class="font-display text-xl text-espresso">Opening Hours</h3>
                <ul class="mt-6 space-y-3">
                    @foreach($hours as $row)
                        <li class="flex justify-between border-b border-espresso/5 pb-3 text-sm last:border-0">
                            <span class="font-medium text-espresso">{{ $row->title }}</span>
                            <span class="text-espresso/55">{{ $row->content }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
