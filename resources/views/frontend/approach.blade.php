@extends('frontend.layout')

@section('content')
@php
    $introEyebrow = $page?->get_field('approach_intro_eyebrow', $page?->subtitle);
    $introDesc = get_field('approach_intro_description', $page) ?: $page?->content;
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $detailsImg = get_field('approach_details_image', $page);
    $detailsImgUrl = $detailsImg ? (\Illuminate\Support\Str::startsWith($detailsImg, ['http://', 'https://']) ? $detailsImg : asset($detailsImg)) : null;
    $detailsHeading = get_field('approach_details_heading', $page);
    $benefits = get_field('approach_benefits', $page);
    $processHeading = get_field('approach_process_heading', $page);
    $steps = get_field('approach_process_steps', $page);
@endphp

<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page?->title ?? 'Our Approach' }}</span>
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
    @if($detailsImgUrl)
      <div class="benefit-photo">
        <img src="{{ $detailsImgUrl }}" alt="{{ $page?->title ?? '' }}" fetchpriority="high">
      </div>
    @endif
    <div class="stack">
      @if(!empty($detailsHeading))<h2>{{ $detailsHeading }}</h2>@endif
      @if(!empty($benefits) && is_array($benefits))
        <ol class="benefits">
          @foreach($benefits as $b)
            <li><span><strong>{{ $b['title'] ?? '' }}</strong> {{ $b['description'] ?? '' }}</span></li>
          @endforeach
        </ol>
      @endif
    </div>
  </div>
</section>

@if(!empty($processHeading) || (!empty($steps) && is_array($steps)))
<section class="approach section">
  <div class="wrap stack">
    @if(!empty($processHeading))<h2>{{ $processHeading }}</h2>@endif
    @if(!empty($steps) && is_array($steps))
      <ol class="process">
        @foreach($steps as $s)
          <li><h3>{{ $s['title'] ?? '' }}</h3><p>{{ $s['description'] ?? '' }}</p></li>
        @endforeach
      </ol>
    @endif
  </div>
</section>
@endif

@include('frontend.shared-cta')
@endsection
