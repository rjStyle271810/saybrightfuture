@extends('layouts.admin')

@section('title', 'Website Settings')
@section('page-title', 'Website Settings')

@section('content')
<div class="settings-heading d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Website settings</h1>
        <p class="text-muted mb-0">Update the core brand details and service area shown across the site.</p>
    </div>
    <a class="btn btn-sm btn-outline-brand" href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <div class="row g-4">
        <div class="col-12">
            <div class="apex-card">
                <div class="apex-card-header">
                    <h6 class="fw-bold m-0">General — Brand &amp; Service Area</h6>
                </div>
                <div class="apex-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="site_name" class="form-label small fw-bold text-uppercase text-secondary">Website / Business Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name', $generalValues['site_name']) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="service_area" class="form-label small fw-bold text-uppercase text-secondary">Primary Service Area</label>
                            <input type="text" class="form-control" id="service_area" name="service_area" value="{{ old('service_area', $generalValues['service_area']) }}">
                        </div>

                        <div class="col-12">
                            <label for="site_tagline" class="form-label small fw-bold text-uppercase text-secondary">Tagline / Motto</label>
                            <input type="text" class="form-control" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $generalValues['site_tagline']) }}">
                            <small class="form-text text-muted">Appears above the introduction in the website footer.</small>
                        </div>

                        <div class="col-12">
                            <label for="site_intro" class="form-label small fw-bold text-uppercase text-secondary">Site Introduction</label>
                            <textarea class="form-control" id="site_intro" name="site_intro" rows="3">{{ old('site_intro', $generalValues['site_intro']) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-brand py-2 px-4 fs-6">Save settings</button>
        </div>
    </div>
</form>
@endsection
