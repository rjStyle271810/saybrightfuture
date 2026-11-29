@extends('frontend.layout')

@section('meta_title', 'Blog — Guides & Insights')
@section('meta_description', 'Practical guides for a comfortable home, accommodation support, and everyday living.')

@section('content')
@php
    $bannerImg = option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
@endphp

<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Blog</span>
        </nav>
        <div class="stack">
            <p class="eyebrow">Insights &amp; Guides</p>
            <h1>Blog</h1>
            <p class="lead">Practical guides for a comfortable home, supported living, and everyday independence.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap stack">
        @if(\App\Support\ModuleManager::enabled('blog.categories') && !empty($categories))
            <nav class="blog-filter-pills" aria-label="Article categories">
                <a class="blog-filter-pill{{ empty($category) ? ' is-active' : '' }}" href="{{ route('blog.index') }}" @if(empty($category)) aria-current="page" @endif>All Articles</a>
                @foreach($categories as $key => $label)
                    <a class="blog-filter-pill{{ $category === $key ? ' is-active' : '' }}" href="{{ route('blog.index', ['category' => $key]) }}" @if($category === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        <div class="blog-article-grid">
            @forelse($articles as $article)
                @php
                    $articleUrl = \App\Support\ContentPermalink::blogUrl($article);
                    $catNames = $article->categoryNames();
                @endphp
                <article class="blog-article-card" data-reveal>
                    @if(filled($article->image))
                        <a class="blog-article-media" href="{{ $articleUrl }}">
                            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                        </a>
                    @endif
                    <div class="blog-article-body">
                        @if(\App\Support\ModuleManager::enabled('blog.categories') && !empty($catNames))
                            <p class="eyebrow blog-article-eyebrow">{{ implode(' • ', $catNames) }}</p>
                        @endif
                        <h2><a href="{{ $articleUrl }}">{{ $article->title }}</a></h2>
                        @if(filled($article->excerpt))
                            <p class="blog-article-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt, 140) }}</p>
                        @endif
                        <div class="blog-article-meta">
                            <span>{{ ($article->published_at ?? $article->created_at)->format('M j, Y') }}</span>
                            <a class="text-link" href="{{ $articleUrl }}">Read Article &rarr;</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="lead">No articles found.</p>
            @endforelse
        </div>

        @if($articles->hasPages())
            <nav class="services-pagination" aria-label="Article pages">
                @if($articles->onFirstPage())
                    <span class="pagination-btn is-disabled" aria-disabled="true">&larr; Previous</span>
                @else
                    <a class="pagination-btn" href="{{ $articles->previousPageUrl() }}" rel="prev">&larr; Previous</a>
                @endif

                <div class="pagination-pages">
                    @foreach($articles->getUrlRange(1, $articles->lastPage()) as $pageNumber => $url)
                        @if($pageNumber == $articles->currentPage())
                            <span class="pagination-num is-active" aria-current="page">{{ $pageNumber }}</span>
                        @else
                            <a class="pagination-num" href="{{ $url }}">{{ $pageNumber }}</a>
                        @endif
                    @endforeach
                </div>

                @if($articles->hasMorePages())
                    <a class="pagination-btn" href="{{ $articles->nextPageUrl() }}" rel="next">Next &rarr;</a>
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
            <p class="eyebrow">Have a Question?</p>
            <h2>Need support or practical home cleaning?</h2>
            <p>Reach out to our friendly team and we’ll talk through the right options for your home.</p>
        </div>
        <a class="button bright" href="{{ route('contact') }}" data-open-inquiry-modal data-form-name="Get In Touch Form">Get in Touch</a>
    </div>
</section>
@endsection
