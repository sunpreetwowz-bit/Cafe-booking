@extends('layouts.site')

@section('title', 'About')

@section('content')
<div class="page-layout">
    @if($page)
        @include('partials.page-hero', [
            'heroSubtitle' => $page->subtitle ?? 'Our Story',
            'heroTitle' => $page->title,
            'heroDescription' => $page->lead,
            'heroImage' => $page->image_1,
        ])

        <div class="page-content">
            <div class="inner-prose">
                @foreach(preg_split('/\n\s*\n/', $page->body ?? '') as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>

            <div class="inner-card-grid mt-12">
                @foreach($pillars as $pillar)
                    <div class="inner-card">
                        <h3 class="mt-2 font-display text-xl text-espresso">{{ $pillar->label }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-espresso/55">{{ $pillar->text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @include('partials.page-hero', [
            'heroSubtitle' => 'Our Story',
            'heroTitle' => 'About Mithi Melody',
            'heroDescription' => 'Content coming soon.',
        ])
        <div class="page-content">
            <p class="text-espresso/50">Add content in Admin → About & Story.</p>
        </div>
    @endif
</div>
@endsection
