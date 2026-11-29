@extends('frontend.layout')

@section('content')
@php
    $introEyebrow = $page?->get_field('about_intro_eyebrow', $page?->subtitle);
    $introDesc = get_field('about_intro_description', $page) ?: $page?->content;
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $aboutImg1 = get_field('about_image_1', $page);
    $aboutImg1Url = $aboutImg1 ? (\Illuminate\Support\Str::startsWith($aboutImg1, ['http://', 'https://']) ? $aboutImg1 : asset($aboutImg1)) : null;
    $aboutImg2 = get_field('about_image_2', $page);
    $aboutImg2Url = $aboutImg2 ? (\Illuminate\Support\Str::startsWith($aboutImg2, ['http://', 'https://']) ? $aboutImg2 : asset($aboutImg2)) : null;
    $sectionHeading = get_field('about_section_heading', $page);
    $sectionBody = get_field('about_section_body', $page);
    $aboutBtn = get_field('about_button', $page);
    $aboutBtn = is_array($aboutBtn) ? $aboutBtn : [];
    $wwdHeading = get_field('about_services_heading', $page);
    $wwdDesc = get_field('about_services_description', $page);
@endphp

<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page?->title ?? 'About Us' }}</span>
    </nav>
    <div class="stack">
      @if(!empty($introEyebrow))<p class="eyebrow">{{ $introEyebrow }}</p>@endif
      @if(!empty($page?->title))<h1>{{ $page->title }}</h1>@endif
      @if(!empty($introDesc))<div>{!! \App\Support\RichText::render($introDesc) !!}</div>@endif
    </div>
  </div>
</section>

<section class="section">
  <div class="split wrap">
    @if($aboutImg1Url || $aboutImg2Url)
      <figure class="collage">
        @if($aboutImg1Url)<img src="{{ $aboutImg1Url }}" alt="{{ $page?->title ?? '' }}" loading="lazy" decoding="async">@endif
        @if($aboutImg2Url)<img src="{{ $aboutImg2Url }}" alt="{{ $page?->title ?? '' }}" loading="lazy" decoding="async">@endif
      </figure>
    @endif
    <div class="stack">
      @if(!empty($sectionHeading))<h2>{{ $sectionHeading }}</h2>@endif
      @if(!empty($sectionBody))
        <div class="rich-checks">{!! \App\Support\RichText::render($sectionBody) !!}</div>
      @endif
      @if(!empty($aboutBtn['title']) && !empty($aboutBtn['url']))
        <a class="button secondary" href="{{ $aboutBtn['url'] }}" @if(!empty($aboutBtn['target'])) target="{{ $aboutBtn['target'] }}" @endif>{{ $aboutBtn['title'] }}</a>
      @endif
    </div>
  </div>
</section>

<section class="approach section">
  <div class="wrap stack">
    @if(!empty($wwdHeading))<h2>{{ $wwdHeading }}</h2>@endif
    @if(!empty($wwdDesc))<p>{{ $wwdDesc }}</p>@endif
    <div class="actions">
      <a class="button" href="{{ route('services.accommodation') }}">Accommodation Support</a>
      <a class="button secondary" href="{{ route('services.cleaning') }}">Cleaning Services</a>
    </div>
  </div>
</section>

@include('frontend.shared-cta')
@endsection
