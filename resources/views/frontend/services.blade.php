@extends('frontend.layout')

@php
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $eyebrow = $page?->subtitle ?: 'Our Services';
    $heading = $page?->title ?: 'Support & Cleaning Services';
    $shortContent = $page?->content ?: 'Thoughtful accommodation support and reliable home cleaning tailored to your routines, comfort, and everyday independence.';
@endphp

@section('meta_title', $page?->meta_title ?: 'Our Services')
@section('meta_description', $page?->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($shortContent), 155))
@if($services->currentPage() > 1)
  @section('canonical_url', $services->url($services->currentPage()))
@endif

@section('content')
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $heading }}</span>
    </nav>
    <div class="stack">
      @if(filled($eyebrow))<p class="eyebrow">{{ $eyebrow }}</p>@endif
      <h1>{{ $heading }}</h1>
      @if(filled($shortContent))<div class="lead">{!! \App\Support\RichText::render($shortContent) !!}</div>@endif
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap stack">
    <div class="services-listing-grid">
      @forelse($services as $service)
        @php
            $serviceUrl = \App\Support\ContentPermalink::url($service);
        @endphp
        <article class="service-listing-card" data-reveal>
          @if(filled($service->image))
            <a class="service-listing-media" href="{{ $serviceUrl }}">
              <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" loading="lazy" decoding="async">
            </a>
          @endif
          <div class="service-listing-body">
            @if(\App\Support\ModuleManager::enabled('services.categories') && filled($service->category))
              <p class="eyebrow service-listing-eyebrow">{{ ucfirst($service->category) }}</p>
            @endif
            <h2><a href="{{ $serviceUrl }}">{{ $service->title }}</a></h2>
            @if(filled($service->short_description))
              <p class="service-listing-excerpt">{{ $service->short_description }}</p>
            @endif
            <div class="service-listing-footer">
              <a class="text-link" href="{{ $serviceUrl }}">Explore Service &rarr;</a>
            </div>
          </div>
        </article>
      @empty
        <p class="lead">No services are currently published.</p>
      @endforelse
    </div>

    @if($services->hasPages())
      <nav class="services-pagination" aria-label="Services pagination">
        @if($services->onFirstPage())
          <span class="pagination-btn is-disabled" aria-disabled="true">&larr; Previous</span>
        @else
          <a class="pagination-btn" href="{{ $services->previousPageUrl() }}" rel="prev">&larr; Previous</a>
        @endif

        <div class="pagination-pages">
          @foreach($services->getUrlRange(1, $services->lastPage()) as $pageNumber => $url)
            @if($pageNumber == $services->currentPage())
              <span class="pagination-num is-active" aria-current="page">{{ $pageNumber }}</span>
            @else
              <a class="pagination-num" href="{{ $url }}">{{ $pageNumber }}</a>
            @endif
          @endforeach
        </div>

        @if($services->hasMorePages())
          <a class="pagination-btn" href="{{ $services->nextPageUrl() }}" rel="next">Next &rarr;</a>
        @else
          <span class="pagination-btn is-disabled" aria-disabled="true">Next &rarr;</span>
        @endif
      </nav>
    @endif
  </div>
</section>

<section class="cta section">
  <div class="wrap">
    <div class="stack">
      <p class="eyebrow">Get Started</p>
      <h2>Looking for tailored support or home cleaning?</h2>
      <p>Tell us what matters most for your home and routine, and our team will talk through the options with you.</p>
    </div>
    <a class="button" href="{{ route('contact') }}">Get in Touch</a>
  </div>
</section>
@endsection
