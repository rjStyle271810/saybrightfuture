@extends('frontend.layout')
@section('content')
<section class="page-intro section">
    <div class="wrap stack">
        <h1>Blog</h1>
        <p>Practical guides for a comfortable home and everyday living.</p>
        <nav class="actions" aria-label="Article categories">
            <a class="button secondary" href="{{ route('blog.index') }}">All articles</a>
            @foreach($categories as $key => $label)
                <a class="button secondary" href="{{ route('blog.index', ['category' => $key]) }}" @if($category === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</section>
<section class="section">
    <div class="wrap blog-article-grid">
        @forelse($articles as $article)
            <article class="blog-article-card">
                @if($article->image)<img src="{{ asset($article->image) }}" alt="" loading="lazy">@endif
                <div class="stack">
                    <p class="eyebrow">{{ implode(', ', $article->categoryNames()) }}</p>
                    <h2><a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a></h2>
                    @if($article->excerpt)<p>{{ $article->excerpt }}</p>@endif
                </div>
            </article>
        @empty
            <p>No articles found.</p>
        @endforelse
    </div>
    @if($articles->hasPages())
        <nav class="wrap actions" aria-label="Article pages">
            @if($articles->previousPageUrl())<a class="button secondary" href="{{ $articles->previousPageUrl() }}">Previous</a>@endif
            @if($articles->nextPageUrl())<a class="button secondary" href="{{ $articles->nextPageUrl() }}">Next</a>@endif
        </nav>
    @endif
</section>
@endsection
