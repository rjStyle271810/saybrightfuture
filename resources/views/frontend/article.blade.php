@extends('frontend.layout')

@php
    $bannerImg = $article->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $pubDate = ($article->published_at ?? $article->created_at)->format('M j, Y');
    $authorName = $article->author?->display_name ?? 'Sayo Bright Future Team';
    $wordCount = str_word_count(strip_tags((string) $article->content));
    $readMinutes = max(1, (int) ceil($wordCount / 200));

    // Collect article images (ACF/gallery + featured image) for Swiper slider if multiple
    $rawGallery = [];
    if (method_exists($article, 'get_field')) {
        $rawGallery = $article->get_field('blog_gallery') ?: $article->get_field('gallery') ?: [];
    }
    if (empty($rawGallery) && !empty($article->gallery)) {
        $rawGallery = $article->gallery;
    }
    if (is_string($rawGallery)) {
        $decoded = json_decode($rawGallery, true);
        $rawGallery = is_array($decoded) ? $decoded : array_filter([$rawGallery]);
    }
    $rawGallery = is_array($rawGallery) ? array_values(array_filter($rawGallery)) : [];

    $sliderImages = [];
    if (filled($article->image)) {
        $sliderImages[] = $article->image;
    }
    foreach ($rawGallery as $gImg) {
        if (filled($gImg) && !in_array($gImg, $sliderImages, true)) {
            $sliderImages[] = $gImg;
        }
    }
    $hasSlider = count($sliderImages) > 1;
@endphp

@section('meta_title', $article->meta_title ?: $article->title)
@section('meta_description', $article->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->content), 155))

@if($hasSlider)
  @pushOnce('styles')
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
  @endPushOnce
@endif

@section('content')
{{-- ═══ Hero Banner ═══ --}}
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}" @if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');" @endif>
  <div class="wrap stack">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('blog.index') }}">Blog</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ \Illuminate\Support\Str::limit($article->title, 48) }}</span>
    </nav>
    @if(\App\Support\ModuleManager::enabled('blog.categories') && !empty($article->categoryNames()))
      <p class="eyebrow">{{ implode(', ', $article->categoryNames()) }}</p>
    @endif
    <h1>{{ $article->title }}</h1>
    @if($article->excerpt)
      <p>{{ $article->excerpt }}</p>
    @endif
  </div>
</section>

{{-- ═══ Single Blog 2-Column Sticky Layout ═══ --}}
<section class="section blog-single-section">
  <div class="wrap blog-single-layout">

    {{-- Left Main Article Column --}}
    <article class="blog-article-main">
      <div class="blog-article-card">
        {{-- Sticky/Top Article Header: Title + Author + Publish Date --}}
        <header class="blog-article-header">
          <h2 class="blog-article-title">{{ $article->title }}</h2>
          <div class="blog-article-meta">
            <span class="blog-meta-item">
              <span class="blog-author-avatar" aria-hidden="true">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
              <span>By <strong>{{ $authorName }}</strong></span>
            </span>
            <span class="blog-meta-sep" aria-hidden="true">&middot;</span>
            <span class="blog-meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              <time datetime="{{ ($article->published_at ?? $article->created_at)->toDateString() }}">{{ $pubDate }}</time>
            </span>
            <span class="blog-meta-sep" aria-hidden="true">&middot;</span>
            <span class="blog-meta-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>{{ $readMinutes }} min read</span>
            </span>
          </div>
        </header>

        {{-- Featured Image OR Multiple-Images Swiper Slider --}}
        @if(!empty($sliderImages))
          <div class="blog-article-media">
            @if($hasSlider)
              <div class="swiper blog-article-swiper" data-blog-swiper>
                <div class="swiper-wrapper">
                  @foreach($sliderImages as $img)
                    <div class="swiper-slide">
                      <img src="{{ \Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset($img) }}" alt="{{ $article->title }} — Image {{ $loop->iteration }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </div>
                  @endforeach
                </div>
                <button type="button" class="overview-swiper-btn overview-swiper-prev" aria-label="Previous image">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" class="overview-swiper-btn overview-swiper-next" aria-label="Next image">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
                <div class="swiper-pagination overview-swiper-pagination"></div>
              </div>
            @else
              <img class="blog-single-image" src="{{ \Illuminate\Support\Str::startsWith($sliderImages[0], ['http://', 'https://']) ? $sliderImages[0] : asset($sliderImages[0]) }}" alt="{{ $article->title }}" fetchpriority="high">
            @endif
          </div>
        @endif

        {{-- Article Body Content --}}
        <div class="blog-article-body prose">
          {!! \App\Support\RichText::render($article->content) !!}
        </div>

        {{-- Article Tags Footer --}}
        @if(!empty($article->tags))
          <footer class="blog-article-footer">
            <span class="blog-tags-label">Tags:</span>
            <nav class="blog-tag-pills" aria-label="Article tags">
              @foreach($article->tags as $tag)
                <a class="blog-tag-pill" href="{{ route('blog.index', ['tag' => $tag]) }}">#{{ $tag }}</a>
              @endforeach
            </nav>
          </footer>
        @endif
      </div>
    </article>

    {{-- Right Sticky Sidebar --}}
    <aside class="blog-sidebar" aria-label="Blog sidebar">
      <div class="blog-sidebar-sticky">

        {{-- 1. Search Widget --}}
        <div class="blog-widget">
          <h3 class="blog-widget-title">Search Articles</h3>
          <form class="blog-search-form" method="get" action="{{ route('blog.index') }}" role="search">
            <input type="search" name="q" placeholder="Search articles…" aria-label="Search blog articles" value="{{ request('q') }}">
            <button type="submit" aria-label="Search">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
          </form>
        </div>

        {{-- 2. Related Articles (5) --}}
        @if($relatedArticles->isNotEmpty())
          <div class="blog-widget">
            <h3 class="blog-widget-title">Related Articles</h3>
            <ul class="blog-related-list">
              @foreach($relatedArticles as $rel)
                @php
                  $relCats = $rel->categoryNames();
                  $relUrl = (\App\Support\ModuleManager::enabled('blog.categories') && !empty($relCats))
                      ? url('/blog/' . \Illuminate\Support\Str::slug($relCats[0]) . '/' . $rel->slug)
                      : url('/blog/' . $rel->slug);
                @endphp
                <li>
                  <a href="{{ $relUrl }}" class="blog-related-item">
                    @if(filled($rel->image))
                      <img src="{{ \Illuminate\Support\Str::startsWith($rel->image, ['http://', 'https://']) ? $rel->image : asset($rel->image) }}" alt="{{ $rel->title }}" loading="lazy">
                    @else
                      <span class="blog-related-thumb-placeholder" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                      </span>
                    @endif
                    <div class="blog-related-info">
                      <strong>{{ $rel->title }}</strong>
                      <span>{{ ($rel->published_at ?? $rel->created_at)->format('M j, Y') }}</span>
                    </div>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- 3. Categories --}}
        @if(!empty($blogCategories))
          <div class="blog-widget">
            <h3 class="blog-widget-title">Categories</h3>
            <ul class="blog-cat-list">
              @foreach($blogCategories as $catSlug => $catLabel)
                @php
                  $isCurrentCat = in_array(strtolower($catLabel), array_map('strtolower', $article->categoryNames()), true);
                @endphp
                <li>
                  <a href="{{ route('blog.index', ['category' => $catSlug]) }}" class="blog-cat-link {{ $isCurrentCat ? 'is-active' : '' }}">
                    <span>{{ $catLabel }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- 4. Tags --}}
        @if($blogTags->isNotEmpty())
          <div class="blog-widget">
            <h3 class="blog-widget-title">Tags</h3>
            <div class="blog-tag-pills">
              @foreach($blogTags as $t)
                <a href="{{ route('blog.index', ['tag' => $t]) }}" class="blog-tag-pill">{{ $t }}</a>
              @endforeach
            </div>
          </div>
        @endif

      </div>
    </aside>
  </div>
</section>

@include('frontend.shared-cta')

@if($hasSlider)
@once
<script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}" defer></script>
@endonce
<script>
document.addEventListener('DOMContentLoaded', function () {
  var el = document.querySelector('[data-blog-swiper]');
  if (!el || typeof Swiper === 'undefined') return;
  new Swiper(el, {
    loop: true,
    grabCursor: true,
    autoplay: { delay: 4500, disableOnInteraction: true },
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
