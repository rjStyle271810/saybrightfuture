@extends('frontend.layout')

@php
    $bannerImg = $service->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $eyebrow = $service->get_field('service_eyebrow') ?: ($service->category ? ucwords(str_replace('-', ' ', $service->category)) : 'Our Services');
    $highlights = $service->get_field('service_highlights');
    $processSteps = option_field('process_steps');

    $overviewGallery = $service->get_field('service_gallery') ?: $service->gallery ?: [];
    if (is_string($overviewGallery)) {
        $decodedGallery = json_decode($overviewGallery, true);
        $overviewGallery = is_array($decodedGallery) ? $decodedGallery : array_filter([$overviewGallery]);
    }
    $overviewGallery = is_array($overviewGallery) ? array_values(array_filter($overviewGallery)) : [];
@endphp

@section('meta_title', $service->meta_title ?: $service->title)
@section('meta_description', $service->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($service->short_description ?: $service->full_description), 155))

@if(!empty($overviewGallery))
  @pushOnce('styles')
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
  @endPushOnce
@endif

@section('content')
{{-- Section 1: 1920x480 Hero Banner & Breadcrumb --}}
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('services.index') }}">Services</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $service->title }}</span>
    </nav>
    <div class="stack">
      @if(filled($eyebrow))<p class="eyebrow">{{ $eyebrow }}</p>@endif
      <h1>{{ $service->title }}</h1>
      @if(filled($service->short_description))
        <p>{{ $service->short_description }}</p>
      @endif
    </div>
  </div>
</section>

{{-- Section 2: Service Overview, Multi-Image Carousel or Single Thumbnail & Key Inclusions --}}
<section class="section">
  <div class="split wrap">
    <div class="stack prose">
      <h2>Tailored {{ $service->title }} built around your goals.</h2>
      <div>{!! \App\Support\RichText::render($service->full_description ?? $service->short_description ?? '') !!}</div>

      @if(!empty($service->features))
        <h3>What&rsquo;s included in this service</h3>
        <ul>
          @foreach($service->features as $feature)
            <li>{{ $feature }}</li>
          @endforeach
        </ul>
      @endif

      @if(!empty($highlights) && is_array($highlights))
        <ul>
          @foreach($highlights as $item)
            @if(!empty($item['text'] ?? $item['title'] ?? null))
              <li>{{ $item['text'] ?? $item['title'] }}</li>
            @endif
          @endforeach
        </ul>
      @endif

      <div>
        <button type="button" class="button" data-open-inquiry-modal data-service-slug="{{ $service->slug }}" data-form-name="Service Inquiry Form">
          Enquire About {{ $service->title }}
        </button>
      </div>
    </div>

    <div class="interior-photo">
      @if(!empty($overviewGallery))
        <div class="swiper service-overview-swiper" data-overview-swiper>
          <div class="swiper-wrapper">
            @foreach($overviewGallery as $img)
              <div class="swiper-slide">
                <img src="{{ \Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset($img) }}" alt="{{ $service->title }} — Photo {{ $loop->iteration }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
              </div>
            @endforeach
          </div>
          @if(count($overviewGallery) > 1)
            <button type="button" class="overview-swiper-btn overview-swiper-prev" aria-label="Previous image">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="overview-swiper-btn overview-swiper-next" aria-label="Next image">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <div class="swiper-pagination overview-swiper-pagination"></div>
          @endif
        </div>
      @elseif(filled($service->image))
        <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" fetchpriority="high">
      @endif
    </div>
  </div>
</section>

{{-- Section 3: How to Get Started (3-Step Process) --}}
<section class="approach section">
  <div class="wrap stack">
    <p class="eyebrow">{{ option_field('process_eyebrow') ?: 'How It Works' }}</p>
    <h2>{{ option_field('process_title') ?: 'How to get started.' }}</h2>
    <ol class="process">
      @if(!empty($processSteps) && is_array($processSteps))
        @foreach(array_slice($processSteps, 0, 3) as $step)
          <li>
            <h3>{{ $step['title'] ?? ('Step ' . $loop->iteration) }}</h3>
            <p>{{ $step['description'] ?? $step['text'] ?? '' }}</p>
          </li>
        @endforeach
      @else
        <li><h3>Connect With Us</h3><p>Tell us about your support goals, schedule, and living environment.</p></li>
        <li><h3>Personalised Planning</h3><p>We take time to match the right support worker and routine to your needs.</p></li>
        <li><h3>Ongoing Support</h3><p>Consistent, reliable assistance with regular check-ins as your needs evolve.</p></li>
      @endif
    </ol>
  </div>
</section>

{{-- Section 4: Multi-Image Service Gallery --}}
@include('frontend.service-gallery')

{{-- Section 5: Shared Call to Action --}}
@include('frontend.shared-cta', ['contactParameters' => ['service' => $service->slug]])

@if(!empty($overviewGallery))
@once
<script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}" defer></script>
@endonce
<script>
document.addEventListener('DOMContentLoaded', function () {
  var el = document.querySelector('[data-overview-swiper]');
  if (!el || typeof Swiper === 'undefined') return;
  new Swiper(el, {
    loop: {{ count($overviewGallery) > 1 ? 'true' : 'false' }},
    grabCursor: true,
    autoplay: {{ count($overviewGallery) > 1 ? '{ delay: 4500, disableOnInteraction: true }' : 'false' }},
    pagination: {
      el: el.querySelector('.overview-swiper-pagination'),
      clickable: true
    },
    navigation: {
      prevEl: el.querySelector('.overview-swiper-prev'),
      nextEl: el.querySelector('.overview-swiper-next')
    }
  });
});
</script>
@endif
@endsection
