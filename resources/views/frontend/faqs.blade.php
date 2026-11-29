@extends('frontend.layout')

@section('content')
@php
    $faqsEyebrow = get_field('faqs_intro_eyebrow', $page) ?: ($data['sections']['faq_eyebrow'] ?? null);
    $faqsTitle = ($data['sections']['faq_title'] ?? null) ?: $page?->title;
    $faqsIntroDesc = get_field('faqs_intro_description', $page) ?: ($page?->content ?: ($data['sections']['faq_content'] ?? null));
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $faqsSidebarHeading = get_field('faqs_sidebar_heading', $page);
    $faqsSidebarDesc = get_field('faqs_sidebar_description', $page);
    $faqsSidebarBtn = get_field('faqs_sidebar_button', $page);
    $faqsSidebarBtn = is_array($faqsSidebarBtn) ? $faqsSidebarBtn : [];
@endphp

<section class="page-intro section">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $faqsTitle ?? 'Frequently Asked Questions' }}</span>
    </nav>
    <div class="stack">
      @if(!empty($faqsEyebrow))<p class="eyebrow">{{ $faqsEyebrow }}</p>@endif
      @if(!empty($faqsTitle))<h1>{{ $faqsTitle }}</h1>@endif
      @if($bannerImgUrl)
        <img class="cms-public-image" src="{{ $bannerImgUrl }}" alt="{{ $faqsTitle ?? '' }}" loading="lazy">
      @endif
      @if(!empty($faqsIntroDesc))<div>{!! \App\Support\RichText::render($faqsIntroDesc) !!}</div>@endif
    </div>
  </div>
</section>

<section class="section">
  <div class="faq-layout wrap">
    <div class="stack">
      @if(!empty($faqsSidebarHeading))<h2>{{ $faqsSidebarHeading }}</h2>@endif
      @if(!empty($faqsSidebarDesc))<p>{{ $faqsSidebarDesc }}</p>@endif
      @if(!empty($faqsSidebarBtn['title']) && !empty($faqsSidebarBtn['url']))
        <a class="button secondary" href="{{ $faqsSidebarBtn['url'] }}" @if(!empty($faqsSidebarBtn['target'])) target="{{ $faqsSidebarBtn['target'] }}" @endif>{{ $faqsSidebarBtn['title'] }}</a>
      @elseif(!empty($data['sections']['faq_button_label']) && !empty($data['sections']['faq_button_url']))
        <a class="button secondary" href="{{ $data['sections']['faq_button_url'] }}">{{ $data['sections']['faq_button_label'] }}</a>
      @endif
    </div>
    <div class="faq">
      @foreach($faqs as $faq)
        <details name="questions">
          <summary>{{ $faq->question }}</summary>
          <div>{!! \App\Support\RichText::render($faq->answer) !!}</div>
        </details>
      @endforeach
    </div>
  </div>
</section>

@include('frontend.shared-cta')
@endsection
