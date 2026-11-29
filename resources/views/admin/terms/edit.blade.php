@extends('layouts.admin')

@section('title', 'Edit ' . $term->taxonomy_label . ': ' . $term->name)
@section('page-title', 'Edit ' . $term->taxonomy_label)

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="{{ route('admin.terms.taxonomy', $term->taxonomy) }}" class="text-secondary text-decoration-none small">
                ← Back to {{ $term->taxonomy_label }}s
            </a>
            <span class="text-muted">/</span>
            <span class="badge {{ $term->taxonomy_badge_class }} rounded-pill small">{{ $term->taxonomy_label }}</span>
        </div>
        <h4 class="fw-bold mb-0">Edit: {{ $term->name }}</h4>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.terms.taxonomy', $term->taxonomy) }}" class="btn btn-sm btn-light border">
            Cancel
        </a>
        <button type="submit" form="termEditForm" class="btn btn-sm btn-brand px-3">
            Update {{ $term->taxonomy_label }}
        </button>
    </div>
</div>

<form method="POST" action="{{ route('admin.terms.update', $term) }}" id="termEditForm">
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- Main Column: Term Core Details + ACF Custom Fields --}}
        <div class="col-lg-8">
            <div class="apex-card mb-4">
                <div class="apex-card-header d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold m-0">Term Details</h6>
                    <span class="text-muted small">ID: #{{ $term->id }}</span>
                </div>
                <div class="apex-card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-bold text-uppercase text-secondary">Name *</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $term->name) }}" required>
                            <div class="form-text small">How it appears across your site.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label small fw-bold text-uppercase text-secondary">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $term->slug) }}">
                            <div class="form-text small">The URL-friendly identifier.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="taxonomy" class="form-label small fw-bold text-uppercase text-secondary">Taxonomy Type *</label>
                            <select name="taxonomy" id="taxonomy" class="form-select" required>
                                <option value="blog_category" {{ $term->taxonomy === 'blog_category' ? 'selected' : '' }}>Blog Category</option>
                                <option value="service_category" {{ $term->taxonomy === 'service_category' ? 'selected' : '' }}>Service Category</option>
                                <option value="faq_category" {{ $term->taxonomy === 'faq_category' ? 'selected' : '' }}>FAQ Category</option>
                                <option value="blog_tag" {{ $term->taxonomy === 'blog_tag' ? 'selected' : '' }}>Blog Tag</option>
                                <option value="category" {{ $term->taxonomy === 'category' ? 'selected' : '' }}>General Category</option>
                                <option value="tag" {{ $term->taxonomy === 'tag' ? 'selected' : '' }}>General Tag</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="parent_id" class="form-label small fw-bold text-uppercase text-secondary">Parent Term</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="">None (Top Level)</option>
                                @foreach($parentTerms as $pTerm)
                                    <option value="{{ $pTerm->id }}" {{ $term->parent_id == $pTerm->id ? 'selected' : '' }}>
                                        {{ $pTerm->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label small fw-bold text-uppercase text-secondary">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $term->description) }}</textarea>
                            <div class="form-text small">Detailed explanation or summary for this category/tag.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACF Custom Fields Metabox Section --}}
            @if(isset($matchingGroups) && $matchingGroups->isNotEmpty())
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-brand text-white fw-bold px-2 py-1 rounded">ACF</span>
                            <h6 class="fw-bold m-0 text-dark">Taxonomy Custom Fields</h6>
                        </div>
                        <span class="badge bg-light text-secondary border small">{{ $matchingGroups->count() }} Group(s) Matching</span>
                    </div>

                    @include('admin.acf.metabox', ['matchingGroups' => $matchingGroups, 'fieldValues' => $fieldValues])
                </div>
            @else
                <div class="apex-card mb-4 border-dashed bg-light">
                    <div class="apex-card-body p-4 text-center">
                        <div class="d-flex justify-content-center mb-2">
                            <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 rounded">ACF Custom Fields</span>
                        </div>
                        <h6 class="fw-semibold text-secondary mb-1">No Custom Fields Assigned to this {{ $term->taxonomy_label }}</h6>
                        <p class="text-muted small mb-3">
                            You can easily attach custom fields (such as Banner Image, Accent Color, Icon, or SEO Overrides) to this taxonomy by adding an ACF Field Group with Location Rule <code>Taxonomy == {{ $term->taxonomy }}</code> or <code>Taxonomy == All</code>.
                        </p>
                        <a href="{{ route('admin.acf.create') }}" class="btn btn-sm btn-outline-secondary">
                            + Create ACF Field Group for Taxonomies
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar Column: Meta Info, Actions & Delete --}}
        <div class="col-lg-4">
            <div class="apex-card mb-4">
                <div class="apex-card-header">
                    <h6 class="fw-bold m-0">Publish &amp; Actions</h6>
                </div>
                <div class="apex-card-body p-4">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Taxonomy:</span>
                        <span class="badge {{ $term->taxonomy_badge_class }} rounded-pill px-2.5 py-1 small">
                            {{ $term->taxonomy_label }}
                        </span>
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Assigned Items:</span>
                        <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 small fw-bold">
                            {{ $term->count }}
                        </span>
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Created:</span>
                        <span class="text-dark small">{{ $term->created_at ? $term->created_at->format('M d, Y') : '—' }}</span>
                    </div>

                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Last Updated:</span>
                        <span class="text-dark small">{{ $term->updated_at ? $term->updated_at->format('M d, Y H:i') : '—' }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" form="termEditForm" class="btn btn-brand py-2 fw-semibold">
                            Update {{ $term->taxonomy_label }}
                        </button>
                        <a href="{{ route('admin.terms.taxonomy', $term->taxonomy) }}" class="btn btn-light border py-2">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>

            <div class="apex-card border-danger-subtle">
                <div class="apex-card-header bg-danger-subtle text-danger py-2 px-3">
                    <h6 class="fw-bold m-0 small">Danger Zone</h6>
                </div>
                <div class="apex-card-body p-3">
                    <p class="text-muted small mb-3">Deleting this taxonomy term will unassign it from associated posts or services.</p>
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="if(confirm('Are you sure you want to delete this taxonomy term?')) document.getElementById('deleteTermForm').submit();">
                        Delete this Term
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<form method="POST" action="{{ route('admin.terms.destroy', $term) }}" id="deleteTermForm" class="d-none">
    @csrf
    @method('DELETE')
</form>

@include('admin.media.modal')
@endsection
