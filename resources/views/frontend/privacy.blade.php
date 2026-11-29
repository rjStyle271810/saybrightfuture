@extends('frontend.layout')

@section('content')
@php
  $bannerImg = $page?->banner_image ?: option_field('common_banner');
  $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
@endphp
<section class="page-intro section{{ $bannerImgUrl ? ' has-banner-image' : '' }}"@if($bannerImgUrl) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page?->title ?: 'Privacy Policy' }}</span>
    </nav>
    <div class="stack">
      @if($page?->subtitle)
        <p class="eyebrow">{{ $page->subtitle }}</p>
      @endif
      <h1>{{ $page?->title ?: 'Privacy Policy' }}</h1>
      @if(filled($page?->banner_content))
        <p>{{ $page->banner_content }}</p>
      @else
        <p>Privacy information for website visitors and people making an enquiry.</p>
      @endif
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="prose stack">
      @if(filled($page?->content))
        {!! \App\Support\RichText::render($page->content) !!}
      @else
        <h2>Enquiry details</h2>
        <p>When you contact us, you may choose to share your name, contact details and what you need help with. Share only what is needed for the enquiry. Contact us by phone if you need to discuss sensitive information.</p>

        <h2>Website services</h2>
        <p>This site uses Google Fonts. If you follow the map link, you will open Google Maps, where Google’s privacy practices apply.</p>

        @if(!empty($site_brand['phone']))
          <h2>Privacy questions</h2>
          <p>For questions about your enquiry or how your information is handled, call <a href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}">{{ $site_brand['phone'] }}</a>.</p>
        @endif
      @endif
    </div>
  </div>
</section>
@endsection
