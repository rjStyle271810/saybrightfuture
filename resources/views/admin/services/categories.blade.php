@extends('layouts.admin')

@section('title', 'Service Categories')
@section('page-title', 'Service Categories')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Add Service Category</h6>
            </div>
            <div class="apex-card-body p-3">
                <p class="text-muted small mb-3">Group your care and maintenance services into distinct searchable categories.</p>
                <form method="GET" action="{{ route('admin.services.index') }}">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-secondary">Category Name</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. In-Home Support" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100 py-2">Add Category Filter</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="apex-card">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0">Active Categories &amp; Assigned Services</h6>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.terms.taxonomy', 'service_category') }}" class="btn btn-sm btn-outline-brand">
                        Manage in Taxonomy Engine (with ACF) →
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-brand">+ Add New Service</a>
                </div>
            </div>
            <div class="apex-card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Category Name</th>
                                <th>Services Count</th>
                                <th>Assigned Services</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $categoryList = $categories->isEmpty() ? collect(['Accommodation', 'Cleaning', 'General Support']) : $categories;
                            @endphp
                            @foreach($categoryList as $cat)
                                @php
                                    $assigned = $services->filter(function($s) use ($cat) {
                                        return in_array(strtolower($cat), array_map('strtolower', $s->categoryNames()), true);
                                    });
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">
                                        <span class="badge bg-brand-subtle text-brand border px-2 py-1">{{ $cat }}</span>
                                    </td>
                                    <td>{{ $assigned->count() }} service(s)</td>
                                    <td>
                                        @forelse($assigned as $srv)
                                            <a href="{{ route('admin.services.edit', $srv) }}" class="badge bg-light text-dark border text-decoration-none me-1 mb-1">{{ $srv->title }}</a>
                                        @empty
                                            <span class="text-muted small">None assigned</span>
                                        @endforelse
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.services.index', ['category' => $cat]) }}" class="btn btn-sm btn-outline-secondary py-1 px-2">Filter Services</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
