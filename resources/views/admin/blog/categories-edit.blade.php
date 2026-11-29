@extends('layouts.admin')

@section('title', 'Edit Category: ' . $category->name)
@section('page-title', 'Edit Category')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="apex-card">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Edit Category: {{ $category->name }}</h2>
                @include('admin.partials.back-button', ['url' => route('admin.blog.categories'), 'label' => 'Back to Categories', 'sm' => true])
            </div>
            <div class="apex-card-body p-4">
                <form method="POST" action="{{ route('admin.blog.categories.update', $category) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="cat-name">Name</label>
                        <input type="text" id="cat-name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required maxlength="191">
                        <small class="text-muted d-block mt-1">The name is how it appears on your site.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="cat-slug">Slug</label>
                        <input type="text" id="cat-slug" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}" required maxlength="191">
                        <small class="text-muted d-block mt-1">The URL-friendly version of the name.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="cat-parent">Parent Category</label>
                        <select id="cat-parent" name="parent_id" class="form-select">
                            <option value="">None (Top-Level Category)</option>
                            @foreach($parentCategories as $pCat)
                                <option value="{{ $pCat->id }}" @selected(old('parent_id', $category->parent_id) == $pCat->id)>{{ $pCat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="cat-description">Description</label>
                        <textarea id="cat-description" name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <!-- 2 Card Area 50-50: Banner and Thumbnail (Requested by User) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block mb-2">Media Cards (50/50 Banner &amp; Thumbnail)</label>
                        <div class="row g-2">
                            <!-- Banner 50% Card -->
                            <div class="col-md-6 col-12">
                                <div class="card h-100 border shadow-none bg-light p-2 text-center position-relative">
                                    <div class="fw-semibold small mb-2 text-secondary">Banner Image (50%)</div>
                                    <div class="media-preview-box mb-2 border rounded bg-white d-flex align-items-center justify-content-center overflow-hidden" style="height: 110px;">
                                        <img id="banner-preview" src="{{ old('banner_image', $category->banner_image) ?: '' }}" alt="Banner preview" class="{{ old('banner_image', $category->banner_image) ? '' : 'd-none' }} w-100 h-100 object-fit-cover">
                                        <div id="banner-placeholder" class="{{ old('banner_image', $category->banner_image) ? 'd-none' : '' }} text-muted small p-2">
                                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                            <span class="d-block" style="font-size: 0.72rem;">No banner set</span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="banner_image" id="banner_image" value="{{ old('banner_image', $category->banner_image) }}">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;" onclick="openMediaForField('banner_image', 'banner-preview', 'banner-placeholder')">Choose</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 {{ old('banner_image', $category->banner_image) ? '' : 'd-none' }}" id="banner-remove-btn" style="font-size: 0.75rem;" onclick="clearMediaField('banner_image', 'banner-preview', 'banner-placeholder', 'banner-remove-btn')">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Thumbnail 50% Card -->
                            <div class="col-md-6 col-12">
                                <div class="card h-100 border shadow-none bg-light p-2 text-center position-relative">
                                    <div class="fw-semibold small mb-2 text-secondary">Thumbnail Image (50%)</div>
                                    <div class="media-preview-box mb-2 border rounded bg-white d-flex align-items-center justify-content-center overflow-hidden" style="height: 110px;">
                                        <img id="thumbnail-preview" src="{{ old('thumbnail_image', $category->thumbnail_image) ?: '' }}" alt="Thumbnail preview" class="{{ old('thumbnail_image', $category->thumbnail_image) ? '' : 'd-none' }} w-100 h-100 object-fit-cover">
                                        <div id="thumbnail-placeholder" class="{{ old('thumbnail_image', $category->thumbnail_image) ? 'd-none' : '' }} text-muted small p-2">
                                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                            <span class="d-block" style="font-size: 0.72rem;">No thumbnail set</span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="thumbnail_image" id="thumbnail_image" value="{{ old('thumbnail_image', $category->thumbnail_image) }}">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;" onclick="openMediaForField('thumbnail_image', 'thumbnail-preview', 'thumbnail-placeholder')">Choose</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 {{ old('thumbnail_image', $category->thumbnail_image) ? '' : 'd-none' }}" id="thumbnail-remove-btn" style="font-size: 0.75rem;" onclick="clearMediaField('thumbnail_image', 'thumbnail-preview', 'thumbnail-placeholder', 'thumbnail-remove-btn')">Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand">Update Category</button>
                        <a href="{{ route('admin.blog.categories') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('admin.media.modal')

<script>
let currentTargetField = null;
let currentPreviewImg = null;
let currentPlaceholderBox = null;

function openMediaForField(fieldId, previewId, placeholderId) {
    currentTargetField = document.getElementById(fieldId);
    currentPreviewImg = document.getElementById(previewId);
    currentPlaceholderBox = document.getElementById(placeholderId);

    const mediaModal = document.getElementById('mediaPickerModal');
    if (mediaModal && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(mediaModal).show();
    }
}

function clearMediaField(fieldId, previewId, placeholderId, removeBtnId) {
    const input = document.getElementById(fieldId);
    const img = document.getElementById(previewId);
    const placeholder = document.getElementById(placeholderId);
    const btn = document.getElementById(removeBtnId);

    if (input) input.value = '';
    if (img) {
        img.src = '';
        img.classList.add('d-none');
    }
    if (placeholder) placeholder.classList.remove('d-none');
    if (btn) btn.classList.add('d-none');
}

document.addEventListener('mediaSelected', function (e) {
    if (currentTargetField && e.detail && e.detail.url) {
        currentTargetField.value = e.detail.url;
        if (currentPreviewImg) {
            currentPreviewImg.src = e.detail.url;
            currentPreviewImg.classList.remove('d-none');
        }
        if (currentPlaceholderBox) {
            currentPlaceholderBox.classList.add('d-none');
        }
        const removeBtn = document.getElementById(currentTargetField.id.replace('_image', '') + '-remove-btn');
        if (removeBtn) removeBtn.classList.remove('d-none');

        const mediaModal = document.getElementById('mediaPickerModal');
        if (mediaModal && window.bootstrap) {
            bootstrap.Modal.getInstance(mediaModal)?.hide();
        }
    }
});
</script>
@endsection
