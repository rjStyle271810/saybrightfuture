@extends('layouts.admin')

@section('title', 'Manage FAQs')
@section('page-title', 'Frequently Asked Questions')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <!-- Filter Tabs -->
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.faqs.index', ['status' => 'all']) }}" 
           class="btn btn-sm {{ ($status ?? 'all') === 'all' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            All <span class="badge bg-white text-dark ms-1">{{ $counts['all'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.faqs.index', ['status' => 'published']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'published' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Published <span class="badge bg-white text-dark ms-1">{{ $counts['published'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.faqs.index', ['status' => 'scheduled']) }}"
           class="btn btn-sm {{ ($status ?? '') === 'scheduled' ? 'btn-brand' : 'btn-light border text-secondary' }}">Scheduled</a>
        <a href="{{ route('admin.faqs.index', ['status' => 'draft']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'draft' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Drafts <span class="badge bg-white text-dark ms-1">{{ $counts['draft'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.faqs.index', ['status' => 'trash']) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'trash' ? 'btn-danger text-white' : 'btn-light border text-danger' }}">
            Trash <span class="badge {{ ($status ?? '') === 'trash' ? 'bg-white text-danger' : 'bg-danger-subtle text-danger' }} ms-1">{{ $counts['trash'] ?? 0 }}</span>
        </a>
    </div>

    <div class="d-flex gap-2">
        @if(($status ?? '') === 'trash' && ($counts['trash'] ?? 0) > 0)
            <form method="POST" action="{{ route('admin.faqs.empty-trash') }}" onsubmit="event.preventDefault(); showCustomConfirm('Empty Trash', 'Permanently delete all FAQs in trash?', () => this.submit());">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Empty Trash</button>
            </form>
        @else
            
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-brand">+ Add New FAQ</a>
        @endif
    </div>
</div>

<div class="apex-card">
    @include('admin.partials.cms-post-table', ['module' => 'faqs', 'records' => $faqs])
</div>
@endsection
