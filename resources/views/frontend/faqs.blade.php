@extends('frontend.layout')

@if($faqs->currentPage() > 1)
  @section('canonical_url', $faqs->url($faqs->currentPage()))
@endif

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

{{-- ═══ Hero Banner ═══ --}}
<section class="page-intro section{{ $bannerImgUrl ? ' has-banner-image' : '' }}" @if($bannerImgUrl) style="background-image: url('{{ $bannerImgUrl }}');" @endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $faqsTitle ?? 'Frequently Asked Questions' }}</span>
    </nav>
    <div class="stack">
      @if(!empty($faqsEyebrow))<p class="eyebrow">{{ $faqsEyebrow }}</p>@endif
      @if(!empty($faqsTitle))<h1>{{ $faqsTitle }}</h1>@endif
      @if(!empty($faqsIntroDesc))<div>{!! \App\Support\RichText::render($faqsIntroDesc) !!}</div>@endif
    </div>
  </div>
</section>

{{-- ═══ FAQs Body ═══ --}}
<section class="section faq-section">
  <div class="faq-layout wrap">

    {{-- Sidebar --}}
    <aside class="faq-sidebar">
      <div class="faq-sidebar-inner">
        @if(!empty($faqsSidebarHeading))<h2>{{ $faqsSidebarHeading }}</h2>@endif
        @if(!empty($faqsSidebarDesc))<p>{{ $faqsSidebarDesc }}</p>@endif
        @if(!empty($faqsSidebarBtn['title']) && !empty($faqsSidebarBtn['url']))
          <a class="button secondary" href="{{ $faqsSidebarBtn['url'] }}" @if(!empty($faqsSidebarBtn['target'])) target="{{ $faqsSidebarBtn['target'] }}" @endif>{{ $faqsSidebarBtn['title'] }}</a>
        @elseif(!empty($data['sections']['faq_button_label']) && !empty($data['sections']['faq_button_url']))
          <a class="button secondary" href="{{ $data['sections']['faq_button_url'] }}">{{ $data['sections']['faq_button_label'] }}</a>
        @endif

        {{-- Pagination summary --}}
        @if($faqs->hasPages())
          <div class="faq-page-info">
            Showing {{ $faqs->firstItem() }}–{{ $faqs->lastItem() }} of {{ $faqs->total() }} questions
          </div>
        @endif
      </div>
    </aside>

    {{-- FAQ Accordion --}}
    <div class="faq faq-cards">
      @forelse($faqs as $index => $faq)
        <details class="faq-card" name="questions">
          <summary>
            <span class="faq-num">{{ str_pad($faqs->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="faq-question">{{ $faq->question }}</span>
            <span class="faq-toggle" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><line x1="10" y1="4" x2="10" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="faq-v"/><line x1="4" y1="10" x2="16" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </span>
          </summary>
          <div class="faq-answer">
            {!! \App\Support\RichText::render($faq->answer) !!}
          </div>
        </details>
      @empty
        <p style="padding: 2rem 0; color: var(--ink); opacity: .6;">No FAQs published yet.</p>
      @endforelse

      {{-- Pagination Nav --}}
      @if($faqs->hasPages())
        <nav class="services-pagination" aria-label="FAQs pagination" style="margin-top: 2rem;">
          @if($faqs->onFirstPage())
            <span class="pagination-btn is-disabled" aria-disabled="true">&larr; Previous</span>
          @else
            <a class="pagination-btn" href="{{ $faqs->previousPageUrl() }}" rel="prev">&larr; Previous</a>
          @endif

          <div class="pagination-pages">
            @foreach($faqs->getUrlRange(1, $faqs->lastPage()) as $pageNumber => $url)
              @if($pageNumber == $faqs->currentPage())
                <span class="pagination-num is-active" aria-current="page">{{ $pageNumber }}</span>
              @else
                <a class="pagination-num" href="{{ $url }}">{{ $pageNumber }}</a>
              @endif
            @endforeach
          </div>

          @if($faqs->hasMorePages())
            <a class="pagination-btn" href="{{ $faqs->nextPageUrl() }}" rel="next">Next &rarr;</a>
          @else
            <span class="pagination-btn is-disabled" aria-disabled="true">Next &rarr;</span>
          @endif
        </nav>
      @endif
    </div>
  </div>
</section>

@include('frontend.shared-cta')
@endsection
