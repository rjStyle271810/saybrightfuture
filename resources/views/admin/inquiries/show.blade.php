@extends('layouts.admin')

@section('title', 'Inquiry Details #' . $inquiry->id)
@section('page-title', 'Inquiry Details #' . $inquiry->id)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Customer Message &amp; Requirements</h6>
                <span class="status-pill {{ $inquiry->status }}">
                    ● {{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}
                </span>
            </div>
            <div class="apex-card-body">
                <div class="p-3 bg-light rounded border mb-4">
                    <p class="m-0 fs-6" style="white-space: pre-wrap;">{{ $inquiry->message }}</p>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Client Name</small>
                        <div class="fw-semibold fs-6">{{ $inquiry->name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Requested Service</small>
                        <div class="fw-semibold fs-6">{{ ucfirst($inquiry->service) }}</div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Email Address</small>
                        <div><a href="mailto:{{ $inquiry->email }}" class="text-decoration-none fw-semibold">{{ $inquiry->email }}</a></div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Phone Number</small>
                        <div>
                            @if($inquiry->phone)
                                <a href="tel:{{ $inquiry->phone }}" class="text-decoration-none fw-semibold">{{ $inquiry->phone }}</a>
                            @else
                                <span class="text-muted">Not provided</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Submission Timestamp</small>
                        <div>{{ $inquiry->created_at->format('l, F j, Y \a\t g:i A') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Originating IP</small>
                        <div><code>{{ $inquiry->ip_address ?? '127.0.0.1' }}</code></div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.back-button', ['url' => route('admin.inquiries.index'), 'label' => 'Back to Inquiries'])
    </div>

    <div class="col-lg-4">
        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Update Status &amp; Admin Notes</h6>
            </div>
            <div class="apex-card-body">
                <form method="POST" action="{{ route('admin.inquiries.update-status', $inquiry) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="status" class="form-label small fw-bold text-uppercase text-secondary">Lead Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New (Pending Action)</option>
                            <option value="in_progress" {{ $inquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>Contacted / Followed Up</option>
                            <option value="closed" {{ $inquiry->status === 'closed' ? 'selected' : '' }}>Closed / Completed</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_notes" class="form-label small fw-bold text-uppercase text-secondary">Internal Staff Notes</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" placeholder="Add follow-up notes, phone call logs, or assigned staff...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-brand w-100">Save Lead Changes</button>
                </form>

                <hr class="my-4">

                <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="event.preventDefault(); showCustomConfirm('Delete Inquiry', 'Are you sure you want to delete this inquiry record?', () => this.submit());">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
