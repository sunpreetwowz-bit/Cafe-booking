@extends('layouts.site')

@section('title', 'Home')
@section('main-class', 'home-main')

@section('content')
<div class="home-page">
    @include('home.hero')
    @include('home.signature-brews')
    @if($aboutPage) @include('home.about') @endif
    @include('home.menu-preview')
    @include('home.reservation')
    @include('home.offers')
    @if($testimonials->count()) @include('home.testimonials') @endif
    @include('home.membership')
    @include('home.experience')
    @include('home.gallery')
    @include('home.events')
    @include('home.newsletter')
</div>
@endsection
