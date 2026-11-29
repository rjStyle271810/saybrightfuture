@extends('frontend.layout')
@section('content')
<section class="page-intro section">
    <div class="wrap stack">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('blog.index') }}">Blog</a></nav>
        <p class="eyebrow">{{ implode(', ', $article->categoryNames()) }}</p>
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
@endsection
