@extends('frontend.layout')
@section('content')
@php
    $bannerImg = $article->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
@endphp
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
    <div class="wrap stack">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('blog.index') }}">Blog</a></nav>
        @if(\App\Support\ModuleManager::enabled('blog.categories'))<p class="eyebrow">{{ implode(', ', $article->categoryNames()) }}</p>@endif
        <h1>{{ $article->title }}</h1>
        @if($article->excerpt)<p>{{ $article->excerpt }}</p>@endif
        <p>
            @if($article->author) By {{ $article->author->display_name }} &middot; @endif
            {{ ($article->published_at ?? $article->created_at)->format('M j, Y') }}
        </p>
        @if($article->image)<img class="cms-public-image" src="{{ asset($article->image) }}" alt="">@endif
    </div>
</section>
<article class="section">
    <div class="wrap prose stack">
        {!! \App\Support\RichText::render($article->content) !!}
        @if($article->tags)
            <nav class="actions" aria-label="Article tags">
                @foreach($article->tags as $tag)
                    <a class="button secondary" href="{{ route('blog.index', ['tag' => $tag]) }}">{{ $tag }}</a>
                @endforeach
            </nav>
        @endif
    </div>
</article>
@include('frontend.service-gallery', ['galleryRecord' => $article])
@endsection
