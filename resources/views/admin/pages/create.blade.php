@extends('layouts.admin')

@section('title', 'Add New Page')
@section('page-title', 'Add New Page')

@section('content')
<form method="POST" action="{{ route('admin.pages.store') }}" id="pageCreateForm">
    @csrf

    <div class="cms-editor-layout">
        <div>
            @include('admin.partials.cms-content-editor', ['record' => $page ?? null, 'isService' => false])
        </div>
        <aside data-editor-sidebar="pages">
            <div class="apex-card mb-4 shadow-sm border-0" data-editor-panel="publish" style="border-radius: 12px; overflow: hidden;">
                <!-- Header with Status Pill -->
                <div class="apex-card-header d-flex align-items-center justify-content-between py-3 px-4 bg-light border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        <h6 class="fw-bold m-0 text-dark">Publish</h6>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-bold">
                        ● Draft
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
                            <option value="published" selected>Published (Live)</option>
                            <option value="draft">Draft (Unpublished)</option>
                        </select>
                    </div>

                    <!-- 2. Page Template -->
                    <div class="mb-3">
                        <label for="template" class="form-label small fw-bold text-uppercase text-secondary d-flex align-items-center justify-content-between">
                            <span>Page Template</span>
                            <span class="text-muted fw-normal" style="font-size: 0.72rem;">Layout</span>
                        </label>
                        <select name="template" id="template" class="form-select" style="border-radius: 8px;">
                            <option value="default" selected>Default Page Template</option>
                            <option value="home">Home Page Template</option>
                            <option value="about">About Us Template</option>
                            <option value="service">Service Detail Template</option>
                            <option value="services">Services Listing Template</option>
                            <option value="thank-you">Thank You Template</option>
                            <option value="approach">Our Approach Template</option>
                            <option value="faqs">FAQs Template</option>
                            <option value="contact">Contact Form Template</option>
                            <option value="privacy">Legal / Privacy Policy</option>
                        </select>
                    </div>

                    @include('admin.partials.publish-dates', ['record' => $page ?? null])


                    <!-- 4. Action Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_action" value="save" class="btn btn-brand py-2.5 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            <span>Publish New Page</span>
                        </button>
                    </div>

                    <hr class="my-3 border-secondary-subtle">

                    
                </div>
            </div>
            @include('admin.partials.cms-image', ['imageField' => 'banner_image', 'imageValue' => null, 'imageLabel' => 'Banner image'])
        </aside>
    </div>
</form>

@include('admin.media.modal')
@endsection
