@extends('frontend.layout')

@section('content')
@php
    $bannerImg = $service?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
@endphp
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $service->title ?? 'Accommodation Support' }}</span>
    </nav>
    <div class="stack">
      <h1>{{ $service->title ?? 'Accommodation Support' }}</h1>
      <p>{{ $service->short_description ?? 'Practical assistance with accommodation-related enquiries, guided by your needs, preferences and what helps you feel comfortable.' }}</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="split wrap">
    <div class="stack prose">
      <h2>A conversation about your living needs.</h2>
      <div>{!! \App\Support\RichText::render($service->full_description ?? 'Tell us about your current situation and what you’re hoping to arrange. We’ll discuss your priorities and explain the next steps we can help with.') !!}</div>
      <ul>
        @if(!empty($service->features))
          @foreach($service->features as $feature)
            <li>{{ $feature }}</li>
          @endforeach
        @else
          <li>Accommodation-related questions and practical assistance</li>
          <li>Preferences for a comfortable living environment</li>
          <li>Individual needs and priorities</li>
          <li>Enquiries and coordination of next steps</li>
        @endif
      </ul>
      <a class="button" href="{{ route('contact') }}?service=accommodation">Enquire About Accommodation</a>
    </div>
    <div class="interior-photo">
      @if(filled($service?->image))
        <img src="{{ asset($service->image) }}" alt="{{ $service?->title ?? 'Accommodation Support' }}" fetchpriority="high">
      @endif
    </div>
  </div>
</section>

<section class="approach section">
  <div class="wrap stack">
    <h2>How to get started.</h2>
    <ol class="process">
      <li><h3>Connect With Us</h3><p>Tell us about your accommodation or cleaning needs.</p></li>
      <li><h3>Discuss Your Requirements</h3><p>We take time to understand what support you are looking for.</p></li>
      <li><h3>Plan the Next Steps</h3><p>Our team explains the available options and how to proceed.</p></li>
    </ol>
  </div>
</section>

@include('frontend.service-gallery')

@include('frontend.shared-cta', ['contactParameters' => ['service' => 'accommodation']])
@endsection
