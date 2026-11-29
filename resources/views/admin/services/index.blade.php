@extends('layouts.admin')

@section('title', 'Manage Services')
@section('page-title', 'Services Offered')

@section('content')
<!-- WordPress Style Filter Tabs -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.services.index', ['status' => 'all']) }}" 
           class="btn btn-sm {{ ($status ?? 'all') === 'all' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            All <span class="badge bg-white text-dark ms-1">{{ $counts['all'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.services.index', ['status' => 'published']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'published' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Published <span class="badge bg-white text-dark ms-1">{{ $counts['published'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.services.index', ['status' => 'scheduled']) }}"
           class="btn btn-sm {{ ($status ?? '') === 'scheduled' ? 'btn-brand' : 'btn-light border text-secondary' }}">Scheduled</a>
        <a href="{{ route('admin.services.index', ['status' => 'draft']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'draft' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Drafts <span class="badge bg-white text-dark ms-1">{{ $counts['draft'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.services.index', ['status' => 'trash']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'trash' ? 'btn-danger text-white' : 'btn-light border text-danger' }}">
            Trash <span class="badge {{ ($status ?? '') === 'trash' ? 'bg-white text-danger' : 'bg-danger-subtle text-danger' }} ms-1">{{ $counts['trash'] ?? 0 }}</span>
        </a>
    </div>

    @if(($status ?? '') === 'trash' && ($counts['trash'] ?? 0) > 0)
        <form method="POST" action="{{ route('admin.services.empty-trash') }}" onsubmit="event.preventDefault(); showCustomConfirm('Empty Trash', 'Permanently delete all services in trash? This cannot be undone.', () => this.submit());">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">
                Empty Trash
            </button>
        </form>
    @endif
</div>

<div class="apex-card">
    <div class="apex-card-header d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold m-0">
                @if(($status ?? '') === 'trash')
                    Trashed Services
                @else
                    Core Services
                @endif
            </h6>
            <small class="text-muted">
                @if(($status ?? '') === 'trash')
                    Items in trash can be restored or permanently removed from database
                @else
                    Manage Accommodation Support and Cleaning Services content &amp; custom fields
                @endif
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.services.categories') }}" class="btn btn-sm btn-outline-secondary">
                🏷️ Categories
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-brand px-3">
                + Add New Service
            </a>
        </div>
    </div>
    @include('admin.partials.cms-post-table', ['module' => 'services', 'records' => $services])
</div>
@endsection
