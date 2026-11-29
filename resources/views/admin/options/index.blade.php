@extends('layouts.admin')

@section('title', $currentOptionsPage->title ?? 'Global Options Page')
@section('page-title', 'Global Options Page')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h4 class="fw-bold mb-1">{{ $currentOptionsPage->title }}</h4>
        <p class="text-muted small mb-0">{{ $currentOptionsPage->description ?: 'Configure global options accessible anywhere on the frontend.' }}</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addOptionsPageModal">
            + Add Options Page
        </button>
        <a href="{{ route('admin.acf.create') }}" class="btn btn-sm btn-outline-secondary">
            + New Field Group
        </a>
        <button type="submit" form="optionsForm" class="btn btn-sm btn-brand">
            Save Changes
        </button>
    </div>
</div>

{{-- Options Pages Tabs --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 border-bottom pb-2">
    <ul class="nav nav-pills gap-1">
        @foreach($optionsPages as $optPage)
            <li class="nav-item">
                <a class="nav-link py-1.5 px-3 small fw-semibold {{ $optPage->id === $currentOptionsPage->id ? 'active btn-brand text-white' : 'text-secondary bg-light border' }}"
                   href="{{ route('admin.options.index', ['slug' => $optPage->slug]) }}">
                    {{ $optPage->menu_title ?: $optPage->title }}
                </a>
            </li>
        @endforeach
    </ul>
    @if($currentOptionsPage->slug !== 'global_options')
        <form method="POST" action="{{ route('admin.options.pages.destroy', $currentOptionsPage) }}" onsubmit="event.preventDefault(); showCustomConfirm('Delete Options Page', 'Delete {{ $currentOptionsPage->title }}?', () => this.submit());">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0 small">Delete this Options Page</button>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form method="POST" action="{{ route('admin.options.update', ['slug' => $currentOptionsPage->slug]) }}" id="optionsForm">
    @csrf

    <div class="row g-4">
        <div class="col-lg-9">
            @if(isset($matchingGroups) && $matchingGroups->isNotEmpty())
                @include('admin.acf.metabox', ['matchingGroups' => $matchingGroups, 'fieldValues' => $fieldValues ?? []])
            @else
                <div class="apex-card p-5 text-center">
                    <h5 class="fw-bold mb-2">No Field Groups Assigned to "{{ $currentOptionsPage->title }}"</h5>
                    <p class="text-muted small mb-4">
                        Create or edit an ACF Field Group and set its <strong>Location Rule</strong> to:
                        <code>Options Page is equal to {{ $currentOptionsPage->title }}</code>.
                    </p>
                    <a href="{{ route('admin.acf.create') }}" class="btn btn-brand btn-sm">+ Create Field Group for {{ $currentOptionsPage->title }}</a>
                </div>
            @endif
        </div>

        <div class="col-lg-3">
            <div class="apex-card mb-4 position-sticky" style="top: 20px;">
                <div class="apex-card-header">
                    <h6 class="fw-bold m-0">Publish Options</h6>
                </div>
                <div class="apex-card-body">
                    <p class="text-muted small mb-3">All saved values are globally accessible across every frontend view.</p>
                    <button type="submit" class="btn btn-brand w-100 py-2 mb-2">Save Changes</button>
                    <a href="{{ route('admin.acf.index') }}" class="btn btn-light border w-100 btn-sm">Manage Field Groups</a>
                </div>
            </div>

            <div class="apex-card">
                <div class="apex-card-header">
                    <h6 class="fw-bold m-0 small text-uppercase">Global Access</h6>
                </div>
                <div class="apex-card-body p-3">
                    <div class="bg-light p-2 rounded mb-2 font-monospace small"><code>get_field('key', 'option')</code></div>
                    <div class="bg-light p-2 rounded mb-2 font-monospace small"><code>option_field('key')</code></div>
                    <div class="bg-light p-2 rounded font-monospace small"><code>@{{ $site_options['key'] ?? '' }}</code></div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Add New Options Page Modal --}}
<div class="modal fade" id="addOptionsPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.options.pages.store') }}" class="modal-content border-0 shadow-lg">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Options Page</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Page Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. SEO Settings" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Menu Label</label>
                    <input type="text" name="menu_title" class="form-control" placeholder="e.g. SEO Settings (optional)">
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Optional description"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-brand">Create Options Page</button>
            </div>
        </form>
    </div>
</div>

@include('admin.media.modal')
@endsection
