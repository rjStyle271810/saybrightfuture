@extends('layouts.admin')

@section('title', 'Customer Inquiries & Leads')
@section('page-title', 'Customer Inquiries & Leads')

@section('content')
@if($showFormsList ?? false)
    <div class="apex-card">
        <div class="apex-card-header d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold m-0">Lead Forms</h6>
                <small class="text-muted">Click any form below to view its submitted leads.</small>
            </div>
            <a href="{{ route('admin.inquiries.index', ['form' => 'all']) }}" class="btn btn-sm btn-outline-brand">View All Leads ({{ $counts['all'] ?? 0 }})</a>
        </div>
        <div class="apex-table-container">
            @if(($forms ?? collect())->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted m-0">No form submissions recorded yet.</p>
                </div>
            @else
                <table class="table apex-table">
                    <thead>
                        <tr>
                            <th>Form / Enquiry Type</th>
                            <th>Total Leads</th>
                            <th>New / Unread</th>
                            <th>Last Submission</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($forms as $f)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.inquiries.index', ['form' => $f['name']]) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $f['name'] }}
                                    </a>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $f['total'] }}</span></td>
                                <td>
                                    @if($f['new_count'] > 0)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $f['new_count'] }} New</span>
                                    @else
                                        <span class="text-muted small">0</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $f['latest_at'] ? \Illuminate\Support\Carbon::parse($f['latest_at'])->format('M j, Y g:i A') : '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.inquiries.index', ['form' => $f['name']]) }}" class="btn btn-sm btn-brand">Open Leads</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@else
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="d-flex flex-wrap align-items-center gap-2">
        @include('admin.partials.back-button', ['url' => route('admin.inquiries.index'), 'label' => 'All Forms', 'sm' => true])
        @if(filled($selectedForm ?? null) && $selectedForm !== 'all')
            <span class="badge bg-brand-subtle text-brand border px-2 py-1">{{ $selectedForm }}</span>
        @endif
    </div>
</div>
<!-- WordPress Style Filter Tabs -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => 'all'])) }}" 
           class="btn btn-sm {{ ($status ?? 'all') === 'all' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            All <span class="badge bg-white text-dark ms-1">{{ $counts['all'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => 'new'])) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'new' ? 'btn-danger text-white' : 'btn-light border text-danger' }}">
            New <span class="badge {{ ($status ?? '') === 'new' ? 'bg-white text-danger' : 'bg-danger-subtle text-danger' }} ms-1">{{ $counts['new'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => 'contacted'])) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'contacted' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Contacted <span class="badge bg-white text-dark ms-1">{{ $counts['contacted'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => 'closed'])) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'closed' ? 'btn-brand' : 'btn-light border text-secondary' }}">
            Closed <span class="badge bg-white text-dark ms-1">{{ $counts['closed'] ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => 'trash'])) }}" 
           class="btn btn-sm {{ ($status ?? '') === 'trash' ? 'btn-danger text-white' : 'btn-light border text-danger' }}">
            Trash <span class="badge {{ ($status ?? '') === 'trash' ? 'bg-white text-danger' : 'bg-danger-subtle text-danger' }} ms-1">{{ $counts['trash'] ?? 0 }}</span>
        </a>
    </div>

    <div class="d-flex gap-2">
        @if(($status ?? '') === 'trash' && ($counts['trash'] ?? 0) > 0)
            <form method="POST" action="{{ route('admin.inquiries.empty-trash') }}" onsubmit="event.preventDefault(); showCustomConfirm('Empty Trash', 'Permanently delete all inquiries in trash?', () => this.submit());">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Empty Trash</button>
            </form>
        @else
            <a href="{{ route('admin.inquiries.export') }}" class="btn btn-sm btn-outline-secondary">Export CSV</a>
        @endif
    </div>
</div>

<div class="apex-card mb-4">
    <div class="apex-card-body p-3">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="leads-search">
            @if(filled($selectedForm ?? null))<input type="hidden" name="form" value="{{ $selectedForm }}">@endif
            <input type="hidden" name="status" value="{{ $status ?? 'all' }}">
            <input type="search" name="search" class="form-control" aria-label="Search leads"
                   placeholder="Search by name, email, phone or message..." value="{{ request('search') }}">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand px-4">Search</button>
                <a href="{{ route('admin.inquiries.index', array_filter(['form' => $selectedForm, 'status' => $status ?? 'all'])) }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="apex-card">
    <div class="apex-table-container">
        @if($inquiries->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted m-0">No inquiries found matching your filters.</p>
            </div>
        @else
            <table class="table apex-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client Details</th>
                        <th>Phone</th>
                        <th>Service Requested</th>
                        <th>Received</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inquiries as $inquiry)
                        <tr>
                            <td>#{{ $inquiry->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $inquiry->name }}</div>
                                <small class="text-muted">{{ $inquiry->email }}</small>
                            </td>
                            <td>{{ $inquiry->phone ?? '—' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ ucfirst($inquiry->service) }}</span>
                            </td>
                            <td>{{ $inquiry->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                @if($inquiry->trashed())
                                    <span class="status-pill closed">● Trashed</span>
                                @else
                                    <span class="status-pill {{ $inquiry->status }}">
                                        ● {{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="action-btn-group justify-content-end">
                                    @if($inquiry->trashed())
                                        <form method="POST" action="{{ route('admin.inquiries.restore', $inquiry->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn action-btn-restore">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Restore</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.inquiries.force-delete', $inquiry->id) }}" class="d-inline" onsubmit="event.preventDefault(); showCustomConfirm('Delete Inquiry', 'Permanently remove this inquiry from database?', () => this.submit());">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-btn-delete">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="action-btn action-btn-view">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>Details</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="d-inline" onsubmit="event.preventDefault(); showCustomConfirm('Move to Trash', 'Move this inquiry to Trash?', () => this.submit());">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-btn-delete">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Trash</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-3 border-top">
                {{ $inquiries->links('vendor.pagination.admin-compact') }}
            </div>
        @endif
    </div>
</div>
@endif
@endsection
