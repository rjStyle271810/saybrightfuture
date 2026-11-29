@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Overview')
@section('main-class', 'dashboard-content')

@section('page-banner')
    <div class="dashboard-banner">
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p>Review website content and incoming inquiries.</p>
    </div>
@endsection

@section('content')
<!-- Metric Cards Row -->
<div class="row g-3 g-xl-4 mb-4 dashboard-metrics">
    <!-- Inquiries Metric -->
    <div class="col-sm-6 col-xl-3">
        <div class="apex-card metric-card h-100">
            <div>
                <div class="metric-title">Customer Inquiries</div>
                <div class="metric-value">{{ $metrics['inquiries_count'] }}</div>
                <span class="metric-badge bg-brand-subtle text-brand">
                    {{ $metrics['new_inquiries'] }} New
                </span>
            </div>
            <div class="metric-icon-box bg-primary-subtle text-primary">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Pages Metric -->
    <div class="col-sm-6 col-xl-3">
        <div class="apex-card metric-card h-100">
            <div>
                <div class="metric-title">Pages</div>
                <div class="metric-value">{{ $metrics['pages_count'] }}</div>
                <span class="metric-badge bg-success-subtle text-success">
                    {{ $metrics['services_count'] }} services
                </span>
            </div>
            <div class="metric-icon-box bg-success-subtle text-success">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>
    </div>

    <!-- ACF Custom Field Groups Metric -->
    <div class="col-sm-6 col-xl-3">
        <div class="apex-card metric-card h-100">
            <div>
                <div class="metric-title">ACF Field Groups</div>
                <div class="metric-value">{{ $metrics['acf_groups_count'] }}</div>
                <span class="metric-badge bg-brand-subtle text-brand">
                    Active groups
                </span>
            </div>
            <div class="metric-icon-box bg-brand-subtle text-brand">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zM9 9h6M9 13h4M9 17h2"></path></svg>
            </div>
        </div>
    </div>

    <!-- FAQs Metric -->
    <div class="col-sm-6 col-xl-3">
        <div class="apex-card metric-card h-100">
            <div>
                <div class="metric-title">FAQs</div>
                <div class="metric-value">{{ $metrics['faqs_count'] }}</div>
                <span class="metric-badge bg-info-subtle text-info">
                    Support questions
                </span>
            </div>
            <div class="metric-icon-box bg-info-subtle text-info">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="row g-4">
    <!-- Activity and content management -->
    <div class="col-lg-8">
        @include('admin.partials.inquiry-activity')

        <!-- Quick Action Card -->
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Quick Management</h6>
            </div>
            <div class="apex-card-body d-grid gap-2">
                <a href="{{ route('admin.pages.index') }}" class="btn btn-light border d-flex align-items-center justify-content-between p-2">
                    <span class="fw-semibold">Edit Pages &amp; ACF Fields</span>
                    <span class="text-muted">→</span>
                </a>
                <a href="{{ route('admin.acf.index') }}" class="btn btn-light border d-flex align-items-center justify-content-between p-2">
                    <span class="fw-semibold">Configure ACF Field Groups</span>
                    <span class="text-muted">→</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="btn btn-light border d-flex align-items-center justify-content-between p-2">
                    <span class="fw-semibold">Manage Services</span>
                    <span class="text-muted">→</span>
                </a>
                <a href="{{ route('admin.faqs.create') }}" class="btn btn-light border d-flex align-items-center justify-content-between p-2">
                    <span class="fw-semibold">Add New FAQ</span>
                    <span class="text-muted">→</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="btn btn-light border d-flex align-items-center justify-content-between p-2">
                    <span class="fw-semibold">Company Info &amp; Settings</span>
                    <span class="text-muted">→</span>
                </a>
            </div>
        </div>

        <!-- ACF summary -->
        <div class="apex-card">
            <div class="apex-card-header">
                <div>
                    <h6 class="fw-bold m-0">ACF Field Groups</h6>
                    <small class="text-muted">Fields and repeaters dynamically rendered on Page &amp; Service edit screens</small>
                </div>
                <a href="{{ route('admin.acf.create') }}" class="btn btn-sm btn-brand">+ Add Field Group</a>
            </div>
            <div class="apex-table-container">
                <table class="table apex-table">
                    <thead>
                        <tr>
                            <th>Group Title</th>
                            <th>Fields</th>
                            <th>Location Rules</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($acfGroups as $group)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.acf.edit', $group) }}" class="fw-bold text-decoration-none text-dark">
                                        {{ $group->title }}
                                    </a>
                                    <small class="text-muted d-block font-monospace"><code>{{ $group->key }}</code></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">
                                        {{ $group->fields_count }} fields
                                    </span>
                                </td>
                                <td>
                                    @if(!empty($group->location_rules[0]))
                                        @foreach($group->location_rules[0] as $rule)
                                            <span class="badge bg-secondary-subtle text-secondary small">
                                                {{ ucfirst($rule['param'] ?? 'Rule') }} == <strong>{{ $rule['value'] ?? '' }}</strong>
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">All Pages</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.acf.edit', $group) }}" class="btn btn-sm btn-outline-secondary">Edit Schema</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent inquiries and organization details -->
    <div class="col-lg-4">
        <!-- Recent Inquiries Table -->
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <div>
                    <h6 class="fw-bold m-0">Recent Leads</h6>
                    <small class="text-muted">Submissions received via website contact &amp; services forms</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.inquiries.export') }}" class="btn btn-sm btn-outline-secondary">Export CSV</a>
                    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-brand">View All ({{ $metrics['inquiries_count'] }})</a>
                </div>
            </div>
            <div class="apex-table-container">
                @if($recentInquiries->isEmpty())
                    <div class="text-center py-5">
                        <p class="text-muted m-0">No inquiries received yet.</p>
                    </div>
                @else
                    <table class="table apex-table dashboard-leads-table">
                        <thead>
                            <tr>
                                <th scope="col">Lead</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentInquiries as $inquiry)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="fw-bold">{{ $inquiry->name }}</a>
                                        <small class="d-block text-muted">{{ $inquiry->email }}</small>
                                        <small class="d-block text-muted">{{ ucfirst($inquiry->service) }}</small>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $inquiry->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}
                                        </span>
                                        <small class="d-block mt-1 text-muted">{{ $inquiry->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <!-- Organization Details -->
        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Organization Details</h6>
            </div>
            <div class="apex-card-body">
                <div class="mb-3">
                    <small class="text-muted text-uppercase fw-bold">Company Name</small>
                    <div class="fw-semibold">{{ \App\Models\Setting::get('site_name') }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted text-uppercase fw-bold">Direct Phone</small>
                    <div><a href="tel:{{ \App\Models\Setting::get('contact_phone_raw') }}" class="text-decoration-none fw-semibold">{{ \App\Models\Setting::get('contact_phone') }}</a></div>
                </div>
                <div class="mb-3">
                    <small class="text-muted text-uppercase fw-bold">Location</small>
                    <div class="fw-semibold">{{ \App\Models\Setting::get('contact_address') }}</div>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-bold">ABN / ACN</small>
                    <div class="small">ABN: {{ \App\Models\Setting::get('abn') }} | ACN: {{ \App\Models\Setting::get('acn') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
