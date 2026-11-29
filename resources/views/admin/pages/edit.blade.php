@extends('layouts.admin')

@section('title', $page->title)
@section('page-title', $page->title)

@section('content')
<form method="POST" action="{{ route('admin.pages.update', $page) }}" id="pageEditForm">
    @csrf
    @method('PUT')

    <div class="cms-editor-layout">
        <div>
            @include('admin.partials.cms-content-editor', ['record' => $page ?? null, 'isService' => false])
        </div>
        <aside data-editor-sidebar="pages">
            <div class="apex-card mb-4 shadow-sm border-0" data-editor-panel="publish" style="border-radius: 12px; overflow: hidden;">
                <!-- Header with Status Pill -->
                <div class="apex-card-header d-flex align-items-center justify-content-between py-3 px-4 bg-light border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h6 class="fw-bold m-0 text-dark">Publish</h6>
                    </div>
                    <span class="badge {{ $page->status === 'published' ? 'bg-success-subtle text-success' : ($page->status === 'draft' ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary') }} rounded-pill px-2.5 py-1 small fw-bold text-capitalize">
                        ● {{ $page->isScheduled() ? 'Scheduled' : $page->status }}
                    </span>
                </div>

                <div class="apex-card-body p-4">
                    <!-- 1. Publication Status to Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label small fw-bold text-uppercase text-secondary d-flex align-items-center justify-content-between">
                            <span>Status</span>
                            <span class="text-muted fw-normal" style="font-size: 0.72rem;">Visibility</span>
                        </label>
                        <select name="status" id="status" class="form-select" style="border-radius: 8px;">
                            <option value="published" {{ $page->status === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ $page->status === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="archived" {{ $page->status === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <!-- 2. Page Template -->
                    <div class="mb-3">
                        <label for="template" class="form-label small fw-bold text-uppercase text-secondary d-flex align-items-center justify-content-between">
                            <span>Page Template</span>
                            <span class="text-muted fw-normal" style="font-size: 0.72rem;">Layout</span>
                        </label>
                        <select name="template" id="template" class="form-select" style="border-radius: 8px;">
                            <option value="home" {{ $page->template === 'home' ? 'selected' : '' }}>Home Page Template</option>
                            <option value="about" {{ $page->template === 'about' ? 'selected' : '' }}>About Us Template</option>
                            <option value="approach" {{ $page->template === 'approach' ? 'selected' : '' }}>Our Approach Template</option>
                            <option value="contact" {{ $page->template === 'contact' ? 'selected' : '' }}>Contact Page Template</option>
                            <option value="faqs" {{ $page->template === 'faqs' ? 'selected' : '' }}>FAQs Template</option>
                            <option value="privacy" {{ $page->template === 'privacy' ? 'selected' : '' }}>Privacy / Legal Template</option>
                            <option value="service" {{ $page->template === 'service' ? 'selected' : '' }}>Service Detail Template</option>
                            <option value="services" {{ $page->template === 'services' ? 'selected' : '' }}>Services Listing Template</option>
                            <option value="thank-you" {{ $page->template === 'thank-you' ? 'selected' : '' }}>Thank You Template</option>
                            <option value="default" {{ $page->template === 'default' ? 'selected' : '' }}>Standard Default Template</option>
                        </select>
                    </div>

                    @include('admin.partials.publish-dates', ['record' => $page ?? null])


                    <!-- 4. Update Button & Action Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_action" value="save" class="btn btn-brand py-2.5 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Update Page</span>
                        </button>
                    </div>

                    @if($page->slug !== 'home')
                        <div class="border-top pt-3 mt-3 text-center">
                            <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 d-inline-flex align-items-center gap-1" onclick="showCustomConfirm('Move to Trash', 'Move this page to Trash? You can restore it later from the Trash tab.', () => document.getElementById('trashPageForm').submit())">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                <span>Move Page to Trash</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            @include('admin.partials.cms-image', ['imageField' => 'banner_image', 'imageValue' => $page?->banner_image ?? null, 'imageLabel' => 'Banner image'])
        </aside>
    </div>
</form>

@if($page->slug !== 'home')
    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" id="trashPageForm" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endif

@include('admin.media.modal')
@endsection
