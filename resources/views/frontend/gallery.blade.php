@extends('frontend.layout')

@php
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $pageTitle = $page?->title ?: 'Gallery';
    $pageSubtitle = get_field('gallery_intro_eyebrow', $page) ?: ($page?->subtitle ?: 'Our Gallery');
    $bannerDesc = $page?->banner_content ?: (get_field('gallery_intro_description', $page) ?: $page?->content);
    $sectionHeading = get_field('gallery_intro_heading', $page) ?: 'Spaces & Moments That Feel Like Home';
@endphp

@section('meta_title', $page?->meta_title ?: 'Gallery')
@section('meta_description', $page?->meta_description ?: 'Explore photos of our accommodation support, cleaning, and community living spaces.')
@section('canonical_url', $canonicalUrl)

@pushOnce('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
@endPushOnce

@section('content')
<section class="page-intro section{{ $bannerImgUrl ? ' has-banner-image' : '' }}" @if($bannerImgUrl) style="background-image: url('{{ $bannerImgUrl }}');" @endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $pageTitle }}</span>
    </nav>
    <div class="stack">
      @if(filled($pageSubtitle))<p class="eyebrow">{{ $pageSubtitle }}</p>@endif
      <h1>{{ $pageTitle }}</h1>
      @if(filled($bannerDesc))
        <div>{!! \App\Support\RichText::render($bannerDesc) !!}</div>
      @endif
    </div>
  </div>
</section>

<section class="section gallery-page-section">
  <div class="wrap stack">
    <div class="gallery-section-top">
      <div class="gallery-section-heading">
        @if(filled($pageSubtitle))<p class="eyebrow">{{ $pageSubtitle }}</p>@endif
        <h2>{{ $sectionHeading }}</h2>
      </div>
      @if($total > 0)
        <div class="gallery-count-pill" id="gallery-count-pill">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          <span>Showing <strong id="gallery-showing-to">{{ $showingTo }}</strong> of <strong>{{ $total }}</strong> photos</span>
        </div>
      @endif
    </div>

    @if($visibleItems->isNotEmpty())
      <div class="gallery-masonry-grid" id="gallery-grid">
        @include('frontend.partials.gallery-items', ['items' => $visibleItems])
      </div>

      @if($hasMore && $nextUrl)
        <div class="gallery-load-more-wrap" id="gallery-load-more-wrap">
          <a href="{{ $nextUrl }}"
             id="gallery-load-more"
             class="button gallery-load-more-btn"
             data-next-page="{{ $currentPage + 1 }}">
            <span class="btn-label">Load More Photos (<span id="gallery-remaining">{{ $remaining }}</span> remaining)</span>
            <span class="btn-spinner" aria-hidden="true"></span>
          </a>
        </div>
      @endif
    @else
      <p style="padding: 2rem 0; opacity: .7;">No gallery images available at the moment. Add images in Admin &rarr; Pages &rarr; Gallery &rarr; Gallery Images.</p>
    @endif
  </div>
</section>

@include('frontend.shared-cta')

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Fancybox !== 'undefined') {
    Fancybox.bind('[data-fancybox="gallery"]', {
      Thumbs: { type: 'classic' },
      Toolbar: {
        display: {
          left: ['infobar'],
          middle: ['zoomIn', 'zoomOut', 'toggle1to1', 'rotateCCW', 'rotateCW', 'flipX', 'flipY'],
          right: ['slideshow', 'fullscreen', 'thumbs', 'close']
        }
      }
    });
  }

  var loadMoreBtn = document.getElementById('gallery-load-more');
  var grid = document.getElementById('gallery-grid');
  var wrap = document.getElementById('gallery-load-more-wrap');
  var showingEl = document.getElementById('gallery-showing-to');
  var remainingEl = document.getElementById('gallery-remaining');

  if (!loadMoreBtn || !grid) return;

  loadMoreBtn.addEventListener('click', async function (e) {
    e.preventDefault();
    if (loadMoreBtn.dataset.loading === 'true') return;

    var nextHref = loadMoreBtn.getAttribute('href');
    if (!nextHref) return;

    loadMoreBtn.dataset.loading = 'true';
    loadMoreBtn.classList.add('is-loading');

    try {
      var ajaxUrl = nextHref + (nextHref.indexOf('?') !== -1 ? '&' : '?') + 'ajax=1';
      var res = await fetch(ajaxUrl, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      var data = await res.json();

      if (data && data.html) {
        grid.insertAdjacentHTML('beforeend', data.html);

        if (showingEl && data.showing_to) {
          showingEl.textContent = data.showing_to;
        }
        if (remainingEl && typeof data.remaining !== 'undefined') {
          remainingEl.textContent = data.remaining;
        }

        // Update browser URL & canonical link without refreshing/jumping to top
        if (data.page_url && window.history && window.history.pushState) {
          window.history.pushState({ page: data.current_page }, '', data.page_url);
        }
        if (data.canonical_url) {
          var canonicalEl = document.querySelector('link[rel="canonical"]');
          if (canonicalEl) canonicalEl.setAttribute('href', data.canonical_url);
        }

        if (data.has_more && data.next_url) {
          loadMoreBtn.setAttribute('href', data.next_url);
          loadMoreBtn.dataset.nextPage = data.current_page + 1;
        } else if (wrap) {
          wrap.remove();
        }
      }
    } catch (err) {
      window.location.href = nextHref;
    } finally {
      loadMoreBtn.dataset.loading = 'false';
      loadMoreBtn.classList.remove('is-loading');
    }
  });
});
</script>
@endsection
