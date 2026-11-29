@extends('layouts.admin')

@section('title', 'Edit Tag: ' . $tag->name)
@section('page-title', 'Edit Tag')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="apex-card">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Edit Tag: {{ $tag->name }}</h2>
                @include('admin.partials.back-button', ['url' => route('admin.blog.tags'), 'label' => 'Back to Tags', 'sm' => true])
            </div>
            <div class="apex-card-body p-4">
                <form method="POST" action="{{ route('admin.blog.tags.update', $tag) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-name">Name</label>
                        <input type="text" id="tag-name" name="name" class="form-control" value="{{ old('name', $tag->name) }}" required maxlength="191">
                        <small class="text-muted d-block mt-1">The name is how it appears on your site.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-slug">Slug</label>
                        <input type="text" id="tag-slug" name="slug" class="form-control" value="{{ old('slug', $tag->slug) }}" required maxlength="191">
                        <small class="text-muted d-block mt-1">The &ldquo;slug&rdquo; is the URL-friendly version of the name. It is usually all lowercase and contains only letters, numbers, and hyphens.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-description">Description</label>
                        <textarea id="tag-description" name="description" class="form-control" rows="4">{{ old('description', $tag->description) }}</textarea>
                        <small class="text-muted d-block mt-1">The description is not prominent by default; however, some themes may show it.</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand">Update Tag</button>
                        <a href="{{ route('admin.blog.tags') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
