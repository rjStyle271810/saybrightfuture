@extends('frontend.layout')
@section('meta_title', $record->title)
@section('content')
<section class="page-intro section">
    <div class="wrap stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $record->title }}</span>
        </nav>
        @if($record->subtitle)<p class="eyebrow">{{ $record->subtitle }}</p>@endif
        <h1>{{ $record->title }}</h1>
        @if($record->short_description)<p>{{ $record->short_description }}</p>@endif
        @if($record->banner_image || $record->image)
            <img class="cms-public-image" src="{{ asset($record->banner_image ?: $record->image) }}" alt="">
        @endif
        <div>{!! \App\Support\RichText::render($record->content ?? $record->full_description ?? '') !!}</div>
    </div>
</section>
@include('frontend.service-gallery')
@endsection
