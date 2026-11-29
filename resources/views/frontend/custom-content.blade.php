@extends('frontend.layout')
@section('meta_title', $record->title)
@section('content')
@php
    $bannerImg = $record->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
@endphp
<section class="page-intro section{{ !empty($bannerImgUrl) ? ' has-banner-image' : '' }}"@if(!empty($bannerImgUrl)) style="background-image: url('{{ $bannerImgUrl }}');"@endif>
    <div class="wrap stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $record->title }}</span>
        </nav>
        @if($record->subtitle)<p class="eyebrow">{{ $record->subtitle }}</p>@endif
        <h1>{{ $record->title }}</h1>
        @if($record->short_description)<p>{{ $record->short_description }}</p>@endif
    </div>
</section>
<section class="section">
    <div class="wrap stack">
        @if($record->image)
            <img class="cms-public-image" src="{{ asset($record->image) }}" alt="{{ $record->title }}">
        @endif
        <div>{!! \App\Support\RichText::render($record->content ?? $record->full_description ?? '') !!}</div>
    </div>
</section>
@include('frontend.service-gallery')
@endsection
