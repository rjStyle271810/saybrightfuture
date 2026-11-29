@extends('frontend.layout')

@section('meta_title', '404 — Page Not Found')
@section('meta_description', 'The page you are looking for could not be found.')

@section('content')
<section class="error-404 section">
  <div class="wrap">
    <div class="error-404-card">
      <div class="error-404-badge" aria-hidden="true">
        <span class="error-404-code">404</span>
      </div>
      <p class="eyebrow">Page Not Found</p>
      <h1>We couldn’t find the page you’re looking for.</h1>
      <p class="error-404-copy">
        The link may have moved, been renamed, or is no longer available. Let’s get you back to a helpful place.
      </p>
      <div class="error-404-actions">
        <a class="button" href="{{ route('home') }}"><i class="fa-solid fa-house" aria-hidden="true"></i> Back to Home</a>
        <a class="button secondary" href="{{ route('contact') }}"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact Support</a>
      </div>
      <nav class="error-404-links" aria-label="Helpful pages">
        <a href="{{ route('about') }}">About Us</a>
        @if(\App\Support\ModuleManager::enabled('services'))
          <a href="{{ route('services.index') }}">Our Services</a>
        @endif
        <a href="{{ route('approach') }}">Our Approach</a>
        @if(\App\Support\ModuleManager::enabled('faqs'))
          <a href="{{ route('faqs') }}">FAQs</a>
        @endif
      </nav>
    </div>
  </div>
</section>
@endsection
