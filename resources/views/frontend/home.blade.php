@extends('frontend.layout')

@if(!empty($page?->meta_title))
    @section('meta_title', $page->meta_title)
    @section('og_title', $page->meta_title)
@endif
@if(!empty($page?->meta_description))
    @section('meta_description', $page->meta_description)
    @section('og_description', $page->meta_description)
@endif

@section('content')
@if($banners->isNotEmpty())
    @include('frontend.home-banners')
@else
@php
    $heroEyebrow = get_field('hero_eyebrow', $page) ?: $page?->subtitle;
    $heroCtaPrimary = get_field('hero_cta_primary', $page);
    $heroSecondaryBtn = get_field('hero_secondary_button', $page);
    $heroSecondaryBtn = is_array($heroSecondaryBtn) ? $heroSecondaryBtn : [];
    $heroCaption = get_field('hero_caption', $page);
@endphp
<section class="hero" aria-labelledby="hero-title">
  <div class="hero-layout wrap">
    <div class="hero-content">
      @if(filled($heroEyebrow))<p class="eyebrow">{{ $heroEyebrow }}</p>@endif
      @if(filled($page?->title))<h1 id="hero-title">{{ $page->title }}</h1>@endif
      @if(filled($page?->content))<div class="intro">{!! \App\Support\RichText::render($page->content) !!}</div>@endif
      <div class="actions">
        @if(filled($heroCtaPrimary))<a class="button bright" href="#services">{{ $heroCtaPrimary }}</a>@endif
        @if(!empty($heroSecondaryBtn['title']))<a class="button secondary" href="{{ $heroSecondaryBtn['url'] ?? '#' }}" @if(!empty($heroSecondaryBtn['target'])) target="{{ $heroSecondaryBtn['target'] }}" @endif>{{ $heroSecondaryBtn['title'] }}</a>@endif
      </div>
    </div>
    <figure class="hero-visual">
      @if(filled($page?->banner_image))<img src="{{ asset($page->banner_image) }}" alt="{{ $page->title ?? 'Hero visual' }}" fetchpriority="high">@endif
      @if(filled($heroCaption))
      <figcaption>
        <span class="brand-mark" aria-hidden="true">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M4 13h16M7 13a5 5 0 0 1 10 0M12 3v3m-7.1-.1L7 8m12.1-2.1L17 8M6 17h12m-9 4h6"/>
          </svg>
        </span>
        {{ $heroCaption }}
      </figcaption>
      @endif
    </figure>
  </div>
</section>

@endif

<!-- Quick Strip -->
@php $quickStripItems = get_field('quick_strip_items', $page); @endphp
@if(!empty($quickStripItems) && is_array($quickStripItems))
<div class="quick-strip">
  <div class="quick-row wrap">
    @foreach($quickStripItems as $qsItem)
      @if(!empty($qsItem['label']))
        <a href="{{ !empty($qsItem['url']) ? $qsItem['url'] : '#' }}">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 11 9-7 9 7M5.5 10v10h13V10M10 20v-5h4v5"/></svg>
          {{ $qsItem['label'] }}
        </a>
      @endif
    @endforeach
  </div>
</div>
@endif

<!-- Welcome Section -->
@php
    $welcomeEyebrow = get_field('home_welcome_eyebrow', $page);
    $welcomeImg1 = get_field('welcome_image_1', $page);
    $welcomeImg2 = get_field('welcome_image_2', $page);
    $welcomeTitle = get_field('welcome_title', $page);
    $welcomeContent = get_field('welcome_content', $page);
    $welcomeChecks = get_field('welcome_checks', $page);
    $welcomeBtn = get_field('welcome_button', $page);
    $welcomeBtn = is_array($welcomeBtn) ? $welcomeBtn : [];
@endphp
@if(filled($welcomeTitle) || filled($welcomeContent) || filled($welcomeImg1))
<section class="section">
  <div class="split wrap" data-reveal>
    @if(filled($welcomeImg1) || filled($welcomeImg2))
    <figure class="collage">
      @if(filled($welcomeImg1))<img src="{{ asset($welcomeImg1) }}" alt="{{ strip_tags((string) $welcomeTitle) }}" loading="lazy" decoding="async">@endif
      @if(filled($welcomeImg2))<img src="{{ asset($welcomeImg2) }}" alt="{{ strip_tags((string) $welcomeTitle) }}" loading="lazy" decoding="async">@endif
    </figure>
    @endif
    <div class="stack">
      @if(filled($welcomeEyebrow))<p class="eyebrow">{{ $welcomeEyebrow }}</p>@endif
      @if(filled($welcomeTitle))<h2>{!! $welcomeTitle !!}</h2>@endif
      @if(filled($welcomeContent))<div class="rich-checks">{!! \App\Support\RichText::render($welcomeContent) !!}</div>@endif
      @if(!empty($welcomeBtn['title']))<a class="button secondary" href="{{ $welcomeBtn['url'] ?? '#' }}"@if(!empty($welcomeBtn['target'])) target="{{ $welcomeBtn['target'] }}"@if($welcomeBtn['target'] === '_blank') rel="noopener noreferrer"@endif @endif>{{ $welcomeBtn['title'] }}</a>@endif
    </div>
  </div>
</section>
@endif

<!-- Services Grid Section -->
@php
    $servicesEyebrow = get_field('home_services_eyebrow', $page);
    $servicesTitle = get_field('services_title', $page);
    $servicesDesc = get_field('services_description', $page);
@endphp
@if($services->isNotEmpty() || filled($servicesTitle))
<section class="services section" id="services">
  <div class="wrap">
    <div class="section-head">
      <div class="stack">
        @if(filled($servicesEyebrow))<p class="eyebrow">{{ $servicesEyebrow }}</p>@endif
        @if(filled($servicesTitle))<h2>{{ $servicesTitle }}</h2>@endif
      </div>
      @if(filled($servicesDesc))<p>{{ $servicesDesc }}</p>@endif
    </div>
    <div class="service-grid">
      @foreach($services as $service)
        <article class="service-card" data-reveal>
          <div class="service-photo">
            @if(filled($service->image))
              <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" loading="lazy" decoding="async">
            @endif
          </div>
          <div class="service-content">
            <span class="service-icon">
              @if($service->category === 'cleaning')
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2v5m0 10v5M2 12h5m10 0h5M5 5l3 3m8 8 3 3M5 19l3-3m8-8 3-3"/></svg>
              @else
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 11 9-7 9 7M5.5 10v10h13V10M10 20v-5h4v5"/></svg>
              @endif
            </span>
            <h3>{{ $service->title }}</h3>
            <p>{{ $service->short_description }}</p>
            <a class="button secondary" href="{{ url('services/' . $service->slug) }}">Explore {{ $service->title }}</a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Why Choose Us (from General Settings) -->
@php
    $whyEyebrow = option_field('why_eyebrow') ?: ($data['sections']['why_eyebrow'] ?? null);
    $whyTitle = option_field('why_title') ?: ($data['sections']['why_title'] ?? null);
    $whyImage = option_field('why_image') ?: ($data['sections']['why_image'] ?? null);
    $whyOptionHighlights = option_field('why_highlights');
    $whyLegacyHighlights = get_field('why_choose_highlights', $page);
@endphp
<section class="section">
  <div class="split wrap" data-reveal>
    <div class="benefit-photo">
      @if(!empty($whyImage))
        <img src="{{ asset($whyImage) }}" alt="{{ $whyTitle }}" loading="lazy" decoding="async">
      @endif
    </div>
    <div class="stack">
      @if(!empty($whyEyebrow))<p class="eyebrow">{{ $whyEyebrow }}</p>@endif
      @if(!empty($whyTitle))<h2>{{ $whyTitle }}</h2>@endif
      <ol class="benefits">
        @if(!empty($whyLegacyHighlights) && is_array($whyLegacyHighlights))
          @foreach($whyLegacyHighlights as $item)
            <li><span><strong>{{ $item['title'] ?? '' }}</strong> {{ $item['description'] ?? '' }}</span></li>
          @endforeach
        @elseif(!empty($whyOptionHighlights) && is_array($whyOptionHighlights))
          @foreach($whyOptionHighlights as $item)
            <li><span><strong>{{ $item['title'] ?? '' }}</strong> {{ $item['description'] ?? '' }}</span></li>
          @endforeach
        @elseif(!empty($data['sections']['why_content']))
          @foreach(preg_split('/\R+/', trim($data['sections']['why_content'])) as $highlight)
            <li><span>{{ $highlight }}</span></li>
          @endforeach
        @endif
      </ol>
    </div>
  </div>
</section>

<!-- Approach Step Summary (from General Settings) -->
@php
    $processEyebrow = option_field('process_eyebrow') ?: ($data['sections']['process_eyebrow'] ?? null);
    $processTitle = option_field('process_title') ?: ($data['sections']['process_title'] ?? null);
    $processBtnLabel = option_field('process_button_label') ?: ($data['sections']['process_button_label'] ?? null);
    $processBtnUrl = option_field('process_button_url') ?: ($data['sections']['process_button_url'] ?? route('approach'));
    $optionProcessSteps = option_field('process_steps');
    $steps = (!empty($optionProcessSteps) && is_array($optionProcessSteps))
        ? $optionProcessSteps
        : \App\Support\ProcessSteps::fromSettings($data['sections']);
@endphp
<section class="approach section">
  <div class="wrap stack" data-reveal>
    @if(!empty($processEyebrow))<p class="eyebrow">{{ $processEyebrow }}</p>@endif
    @if(!empty($processTitle))<h2>{{ $processTitle }}</h2>@endif
    @if(!empty($steps))
      <ol class="process">
        @foreach($steps as $step)
          <li>
            <h3>{{ $step['title'] ?? '' }}</h3>
            @if(filled($step['content'] ?? null))<p>{{ $step['content'] }}</p>@endif
          </li>
        @endforeach
      </ol>
    @endif
    @if(!empty($processBtnLabel))
      <a class="text-link" href="{{ $processBtnUrl }}">{{ $processBtnLabel }} &rarr;</a>
    @endif
  </div>
</section>

<!-- Feature Banner -->
@php
    $featureImage = get_field('feature_image', $page);
    $featureTitle = get_field('feature_title', $page);
    $featureDesc = get_field('feature_description', $page);
    $featureBtn = get_field('feature_button', $page);
    $featureBtn = is_array($featureBtn) ? $featureBtn : [];
@endphp
@if(filled($featureTitle) || filled($featureDesc))
<section class="feature">
  @if(filled($featureImage))<img src="{{ asset($featureImage) }}" alt="{{ $featureTitle ?? 'Feature' }}" loading="lazy" decoding="async">@endif
  <div class="wrap">
    <div class="stack">
      @if(filled($featureTitle))<h2>{{ $featureTitle }}</h2>@endif
      @if(filled($featureDesc))<p>{{ $featureDesc }}</p>@endif
      @if(!empty($featureBtn['title']))<a class="button bright" href="{{ $featureBtn['url'] ?? '#' }}" @if(!empty($featureBtn['target'])) target="{{ $featureBtn['target'] }}" @endif>{{ $featureBtn['title'] }}</a>@endif
    </div>
  </div>
</section>
@endif

<!-- Service Area -->
@php
    $serviceAreaEyebrow = get_field('home_service_area_eyebrow', $page);
    $serviceAreaTitle = get_field('service_area_title', $page);
    $serviceAreaDesc = get_field('service_area_description', $page);
    $serviceAreaBtn = get_field('service_area_button', $page);
    $serviceAreaBtn = is_array($serviceAreaBtn) ? $serviceAreaBtn : [];
@endphp
@if(filled($serviceAreaTitle) || filled($serviceAreaDesc))
<section class="service-area section" id="service-area">
  <div class="split wrap">
    <div class="stack">
      @if(filled($serviceAreaEyebrow))<p class="eyebrow">{{ $serviceAreaEyebrow }}</p>@endif
      @if(filled($serviceAreaTitle))<h2>{{ $serviceAreaTitle }}</h2>@endif
      @if(filled($serviceAreaDesc))<p>{{ $serviceAreaDesc }}</p>@endif
      @if(!empty($serviceAreaBtn['title']))<a class="button secondary" href="{{ $serviceAreaBtn['url'] ?? '#' }}" @if(!empty($serviceAreaBtn['target'])) target="{{ $serviceAreaBtn['target'] }}" @endif>{{ $serviceAreaBtn['title'] }}</a>@endif
    </div>
    <div class="location-card">
      <address>
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 10c0 5-7 10-7 10s-7-5-7-10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.3"/></svg>
        <strong>{{ $data['contact_address'] }}</strong>
        <a href="{{ 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => $data['contact_address']]) }}" target="_blank" rel="noopener">View area on map</a>
      </address>
    </div>
  </div>
</section>
@endif

@includeWhen($faqs->isNotEmpty(), 'frontend.home-faqs')

<!-- CTA Section -->
@include('frontend.shared-cta')
@endsection
