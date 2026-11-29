@extends('frontend.layout')

@section('content')
@php
  $bannerImg = $page?->banner_image ?: option_field('common_banner');
@endphp
<section class="page-intro section">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page->title }}</span>
    </nav>
    <div class="stack">
      @if($page?->subtitle)
        <p class="eyebrow">{{ $page->subtitle }}</p>
      @endif
      <h1>{{ $page->title }}</h1>
      @if($bannerImg)
        <img class="cms-public-image" src="{{ asset($bannerImg) }}" alt="{{ $page->title }}" loading="lazy">
      @endif
      @if($page?->content)
        <div class="prose stack">{!! \App\Support\RichText::render($page->content) !!}</div>
      @endif
    </div>
  </div>
</section>

@include('frontend.shared-cta')
@endsection
