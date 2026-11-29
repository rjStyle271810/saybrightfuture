@extends('frontend.layout')

@php
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $eyebrow = $page?->subtitle ?: 'Enquiry Received';
    $heading = $page?->title ?: 'Thank You for Reaching Out';
    $bodyContent = $page?->content ?: 'We have received your message and a member of our team will get back to you shortly.';
@endphp

@section('meta_title', $page?->meta_title ?: $heading)
@section('meta_description', $page?->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($bodyContent), 155))

@section('content')
<section class="thank-you-section section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <div class="thank-you-card">
      <div class="thank-you-icon" aria-hidden="true">
        <i class="fa-solid fa-check" aria-hidden="true"></i>
      </div>
      @if(filled($eyebrow))<p class="eyebrow">{{ $eyebrow }}</p>@endif
      <h1>{{ $heading }}</h1>
      <div class="thank-you-copy prose">
        {!! \App\Support\RichText::render($bodyContent) !!}
      </div>
      <div class="thank-you-actions">
        <a class="button" href="{{ route('home') }}"><i class="fa-solid fa-house" aria-hidden="true"></i> Back to Home</a>
        @if(\App\Support\ModuleManager::enabled('services'))
          <a class="button secondary" href="{{ route('services.index') }}"><i class="fa-solid fa-briefcase" aria-hidden="true"></i> Explore Our Services</a>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
