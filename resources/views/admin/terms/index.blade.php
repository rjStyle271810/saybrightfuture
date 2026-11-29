@extends('layouts.admin')

@section('title', 'Categories & Tags')
@section('page-title', 'Categories &amp; Tags')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1">Categories &amp; Tags</h4>
        <p class="text-muted small mb-0">Unified taxonomy management across blog, services, and FAQs with dynamic ACF custom fields.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.acf.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zM9 9h6M9 13h4M9 17h2"></path></svg>
            <span>ACF Field Groups</span>
        </a>
    </div>
</div>

{{-- Taxonomy Filter Tabs --}}
<div class="apex-card mb-4">
    <div class="apex-card-body p-2 d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small {{ $currentTaxonomy === 'all' ? 'active bg-brand text-white' : 'text-secondary' }}" 
                   href="{{ route('admin.terms.index') }}">
                    All <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $counts['all'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small {{ $currentTaxonomy === 'blog_category' ? 'active bg-brand text-white' : 'text-secondary' }}" 
                   href="{{ route('admin.terms.taxonomy', 'blog_category') }}">
                    Blog Categories <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $counts['blog_category'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small {{ $currentTaxonomy === 'service_category' ? 'active bg-brand text-white' : 'text-secondary' }}" 
                   href="{{ route('admin.terms.taxonomy', 'service_category') }}">
                    Service Categories <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $counts['service_category'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small {{ $currentTaxonomy === 'faq_category' ? 'active bg-brand text-white' : 'text-secondary' }}" 
                   href="{{ route('admin.terms.taxonomy', 'faq_category') }}">
                    FAQ Categories <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $counts['faq_category'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small {{ $currentTaxonomy === 'blog_tag' ? 'active bg-brand text-white' : 'text-secondary' }}" 
                   href="{{ route('admin.terms.taxonomy', 'blog_tag') }}">
                    Blog Tags <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $counts['blog_tag'] ?? 0 }}</span>
                </a>
            </li>
        </ul>

        {{-- Search Input --}}
        <form method="GET" action="{{ $currentTaxonomy !== 'all' ? route('admin.terms.taxonomy', $currentTaxonomy) : route('admin.terms.index') }}" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="max-width: 250px;">
                <input type="text" name="search" class="form-control" placeholder="Search terms..." value="{{ $search ?? '' }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
            @if(!empty($search))
                <a href="{{ $currentTaxonomy !== 'all' ? route('admin.terms.taxonomy', $currentTaxonomy) : route('admin.terms.index') }}" class="btn btn-sm btn-link text-muted p-0 text-decoration-none">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="row g-4">
    {{-- Left Side: Add New Term Form --}}
    <div class="col-lg-4">
        <div class="apex-card sticky-top" style="top: 80px; z-index: 10;">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Add New Category / Tag</h6>
                <small class="text-muted">Create a new taxonomy term</small>
            </div>
            <div class="apex-card-body p-4">
                <form method="POST" action="{{ route('admin.terms.store') }}">
                    @csrf

                    {{-- Taxonomy Selector --}}
                    <div class="mb-3">
                        <label for="new_taxonomy" class="form-label small fw-bold text-uppercase text-secondary">Taxonomy Type *</label>
                        <select name="taxonomy" id="new_taxonomy" class="form-select form-select-sm" required>
                            <option value="blog_category" {{ ($currentTaxonomy === 'blog_category' || $currentTaxonomy === 'all') ? 'selected' : '' }}>Blog Category</option>
                            <option value="service_category" {{ $currentTaxonomy === 'service_category' ? 'selected' : '' }}>Service Category</option>
                            <option value="faq_category" {{ $currentTaxonomy === 'faq_category' ? 'selected' : '' }}>FAQ Category</option>
                            <option value="blog_tag" {{ $currentTaxonomy === 'blog_tag' ? 'selected' : '' }}>Blog Tag</option>
                            <option value="category" {{ $currentTaxonomy === 'category' ? 'selected' : '' }}>General Category</option>
                            <option value="tag" {{ $currentTaxonomy === 'tag' ? 'selected' : '' }}>General Tag</option>
                        </select>
                        <div class="form-text small">Select which content type this taxonomy classifies.</div>
                    </div>

                    {{-- Name Input --}}
                    <div class="mb-3">
                        <label for="new_name" class="form-label small fw-bold text-uppercase text-secondary">Name *</label>
                        <input type="text" name="name" id="new_name" class="form-control" placeholder="e.g. Disability Support" required>
                        <div class="form-text small">The name is how it appears on your site.</div>
                    </div>

                    {{-- Slug Input --}}
                    <div class="mb-3">
                        <label for="new_slug" class="form-label small fw-bold text-uppercase text-secondary">Slug</label>
                        <input type="text" name="slug" id="new_slug" class="form-control" placeholder="e.g. disability-support">
                        <div class="form-text small">URL-friendly slug (auto-generated if empty).</div>
                    </div>

                    {{-- Parent Term --}}
                    <div class="mb-3">
                        <label for="new_parent_id" class="form-label small fw-bold text-uppercase text-secondary">Parent Term</label>
                        <select name="parent_id" id="new_parent_id" class="form-select form-select-sm">
                            <option value="">None (Top Level)</option>
                            @foreach($parentTerms as $pTerm)
                                <option value="{{ $pTerm->id }}">{{ $pTerm->name }} ({{ $pTerm->taxonomy_label }})</option>
                            @endforeach
                        </select>
                        <div class="form-text small">Assign a parent term to create a hierarchy.</div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="new_description" class="form-label small fw-bold text-uppercase text-secondary">Description</label>
                        <textarea name="description" id="new_description" class="form-control" rows="3" placeholder="Brief summary of this taxonomy term..."></textarea>
                        <div class="form-text small">Optional description for archive pages or SEO meta.</div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold">
                        + Add New Term
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right Side: Terms Table --}}
    <div class="col-lg-8">
        <div class="apex-card">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="fw-bold m-0">
                        @if($currentTaxonomy === 'all')
                            All Categories &amp; Tags
                        @elseif($currentTaxonomy === 'blog_category')
                            Blog Categories
                        @elseif($currentTaxonomy === 'service_category')
                            Service Categories
                        @elseif($currentTaxonomy === 'faq_category')
                            FAQ Categories
                        @elseif($currentTaxonomy === 'blog_tag')
                            Blog Tags
                        @else
                            {{ ucwords(str_replace('_', ' ', $currentTaxonomy)) }}
                        @endif
                    </h6>
                    <span class="badge bg-light text-secondary border rounded-pill">{{ $terms->total() }}</span>
                </div>
            </div>

            <div class="apex-card-body p-0">
                @if($terms->isEmpty())
                    <div class="text-center py-5">
                        <svg class="text-muted mb-3" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <h6 class="text-secondary fw-semibold">No taxonomy terms found</h6>
                        <p class="text-muted small">Use the form on the left to create your first category or tag.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Slug</th>
                                    <th>Taxonomy</th>
                                    <th>Description</th>
                                    <th class="text-center">Count</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($terms as $term)
                                    <tr>
                                        <td class="ps-4">
                                            <a href="{{ route('admin.terms.edit', $term) }}" class="fw-bold text-dark text-decoration-none d-block">
                                                {{ $term->name }}
                                            </a>
                                            @if($term->parent)
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                    ↳ Parent: {{ $term->parent->name }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <code class="text-muted small">{{ $term->slug }}</code>
                                        </td>
                                        <td>
                                            <span class="badge {{ $term->taxonomy_badge_class }} rounded-pill px-2.5 py-1 small">
                                                {{ $term->taxonomy_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted small text-truncate d-inline-block" style="max-width: 220px;" title="{{ $term->description }}">
                                                {{ $term->description ?: '—' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 small">
                                                {{ $term->count }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <a href="{{ route('admin.terms.edit', $term) }}" class="btn btn-sm btn-light border px-2 py-1 text-primary" title="Edit Term & ACF Custom Fields">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ route('admin.terms.destroy', $term) }}" onsubmit="return confirm('Delete taxonomy term &quot;{{ $term->name }}&quot;?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light border px-2 py-1 text-danger" title="Delete">
                                                        ✕
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($terms->hasPages())
                        <div class="p-3 border-top d-flex justify-content-center">
                            {{ $terms->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
