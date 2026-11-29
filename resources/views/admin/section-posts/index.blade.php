@extends('layouts.admin')
@php
    $moduleLabel = match ($kind) { 'banners' => 'Banners', 'blog' => 'Blog', default => 'Testimonials' };
@endphp
@section('title', $moduleLabel)
@section('page-title', $moduleLabel)

@section('content')
<div class="apex-card">
    <div class="apex-card-header flex-wrap gap-2">
        <nav class="d-flex flex-wrap gap-2" aria-label="Filter status">
            @foreach(['all' => 'All', 'published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Drafts', 'trash' => 'Trash'] as $key => $label)
                <a class="btn btn-sm {{ $status === $key ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('admin.'.$kind.'.index', ['status' => $key]) }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ route('admin.'.$kind.'.create') }}" class="btn btn-brand">Add new</a>
    </div>
    @if($kind === 'blog' && (!empty($tag) || !empty($category)))
        @php
            $blogCategoryOptions = \App\Models\BlogCategory::listForOptions();
        @endphp
        <div class="px-3 py-2 bg-light border-bottom d-flex align-items-center justify-content-between">
            <div>
                @if(!empty($tag))
                    <span class="small text-muted me-1">Filtered by tag:</span>
                    <span class="badge bg-brand-subtle text-brand border px-2 py-1">{{ $tag }}</span>
                @endif
                @if(!empty($category))
                    <span class="small text-muted me-1 ms-2">Filtered by category:</span>
                    <span class="badge bg-brand-subtle text-brand border px-2 py-1">{{ $blogCategoryOptions[$category] ?? $category }}</span>
                @endif
            </div>
            <a href="{{ route('admin.blog.index', ['status' => $status]) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;">Show all posts</a>
        </div>
    @endif
    @include('admin.partials.cms-post-table', ['module' => $kind, 'records' => $posts])
</div>
@endsection
