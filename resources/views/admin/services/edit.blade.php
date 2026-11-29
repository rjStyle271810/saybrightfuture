@extends('layouts.admin')

@section('title', $service->title)
@section('page-title', $service->title)

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" id="serviceEditForm">
    @csrf
    @method('PUT')

    <div class="cms-editor-layout">
        <div>
            @include('admin.partials.cms-content-editor', ['record' => $service ?? null, 'isService' => true])
        </div>
        <aside data-editor-sidebar="services">
            <div class="apex-card mb-4 shadow-sm border-0" data-editor-panel="publish" style="border-radius: 12px; overflow: hidden;">
                <div class="apex-card-header d-flex align-items-center justify-content-between py-3 px-4 bg-light border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h6 class="fw-bold m-0 text-dark">Publish</h6>
                    </div>
                    <span class="badge {{ $service->status === 'published' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} rounded-pill px-2.5 py-1 small fw-bold text-capitalize">
                        ● {{ $service->isScheduled() ? 'Scheduled' : $service->status }}
                    </span>
                </div>
                <div class="apex-card-body p-4">
                    <div class="mb-3">
                        <label for="status" class="form-label small fw-bold text-uppercase text-secondary d-flex align-items-center justify-content-between">
                            <span>Status</span>
                            <span class="text-muted fw-normal" style="font-size: 0.72rem;">Visibility</span>
                        </label>
                        <select name="status" id="status" class="form-select" style="border-radius: 8px;">
                            <option value="published" {{ $service->status === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ $service->status === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    @include('admin.partials.publish-dates', ['record' => $service ?? null, 'showTrending' => true])




                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_action" value="save" class="btn btn-brand py-2.5 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Update Service</span>
                        </button>
                    </div>

                    <div class="border-top pt-3 mt-3 text-center">
                        <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 d-inline-flex align-items-center gap-1" onclick="showCustomConfirm('Move to Trash', 'Move this service to Trash? You can restore it later from the Trash tab.', () => document.getElementById('trashServiceForm').submit())">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            <span>Move Service to Trash</span>
                        </button>
                    </div>
                </div>
            </div>
            @if(\App\Support\ModuleManager::enabled('services.categories'))
                @include('admin.partials.service-categories-box', ['record' => $service ?? null])
            @endif
            @if(\App\Support\ModuleManager::enabled('services.featured_image'))
                @include('admin.partials.cms-image', ['imageField' => 'image', 'imageValue' => $service?->image ?? null, 'imageLabel' => 'Featured image'])
            @endif
            @if(\App\Support\ModuleManager::enabled('services.banner_image'))
                @include('admin.partials.cms-image', ['imageField' => 'banner_image', 'imageValue' => $service->banner_image ?? null, 'imageLabel' => 'Banner image'])
            @endif
        </aside>
    </div>
</form>

<form method="POST" action="{{ route('admin.services.destroy', $service) }}" id="trashServiceForm" class="d-none">
    @csrf
    @method('DELETE')
</form>

@include('admin.media.modal')
@endsection
