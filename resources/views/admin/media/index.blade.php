@extends('layouts.admin')

@section('title', 'Media Library & File Manager')
@section('page-title', 'Media Library')

@section('content')
<section class="apex-card media-workspace">
    <div class="media-workspace-toolbar">
        <nav class="media-workspace-tabs" aria-label="Media views">
            <a href="{{ route('admin.media.index') }}" @if(!$trash) aria-current="page" @endif>Media Library</a>
            <a href="{{ route('admin.media.index', ['view' => 'trash']) }}" @if($trash) aria-current="page" @endif>Trash</a>
        </nav>
        <form method="GET" action="{{ route('admin.media.index') }}" class="d-flex gap-2">
            @if($trash)
                <input type="hidden" name="view" value="trash">
            @endif
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="search" name="search" class="form-control form-control-sm" aria-label="Search media" placeholder="Search media..." value="{{ $search }}">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
        </form>
    </div>
    @unless($trash)
        <div class="p-3">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" id="uploadMediaForm">
            @csrf
            <div class="upload-dropzone media-upload-zone p-4 d-flex flex-column align-items-center justify-content-center" id="dropzoneBox">
                <div class="mb-2">
                    <span class="rounded-circle bg-brand-subtle text-brand d-inline-flex p-3">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    </span>
                </div>
                <h6 class="fw-bold mb-1">Drag and drop a file to upload</h6>
                <p class="text-muted small mb-2">Images, PDFs, video, and audio. JPEG and PNG images are converted to WebP.</p>
                <p class="text-muted small mb-3" style="font-size: 0.75rem;">Max 50 MB per file</p>
                <input type="file" name="file" id="mediaFileInput" class="d-none" onchange="document.getElementById('uploadMediaForm').submit()">
                <button type="button" class="btn btn-sm btn-outline-brand px-3" onclick="document.getElementById('mediaFileInput').click()">Browse files</button>
            </div>
        </form>
        </div>
    @endunless
    <div class="media-workspace-filters">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="h6 mb-0">{{ $trash ? 'Trashed files' : 'All files' }}</h2>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('admin.media.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                    @if($trash)<input type="hidden" name="view" value="trash">@endif
                    @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
                    <select name="type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Filter by media type">
                        @foreach(['all' => 'All media items', 'images' => 'Images', 'video' => 'Video', 'audio' => 'Audio', 'documents' => 'Documents'] as $key => $label)
                            <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="date" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()" aria-label="Filter by date">
                        <option value="all" @selected(($date ?? 'all') === 'all')>All dates</option>
                        @foreach(($dateOptions ?? collect()) as $dVal => $dLabel)
                            <option value="{{ $dVal }}" @selected(($date ?? 'all') === $dVal)>{{ $dLabel }}</option>
                        @endforeach
                    </select>
                </form>
                @unless($trash)
                    <button type="button" class="btn btn-sm btn-outline-brand" id="toggleMediaBulkSelect" onclick="toggleMediaBulkMode()">Bulk select</button>
                @endunless
            </div>
        </div>
        <nav aria-label="Filter by file type" class="d-flex flex-wrap gap-1">
            @foreach(['all' => 'All files', 'images' => 'Images', 'video' => 'Video', 'audio' => 'Audio', 'documents' => 'Documents'] as $key => $label)
                <a href="{{ route('admin.media.index', ['type' => $key, 'date' => ($date ?? 'all') !== 'all' ? $date : null, 'view' => $trash ? 'trash' : null, 'search' => $search]) }}"
                   class="btn btn-sm {{ $type === $key ? 'btn-brand' : 'btn-outline-secondary' }}"
                   @if($type === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>

@php
    $selectedMedia = null;
    if (!empty($selectedId)) {
        $selectedMedia = $mediaItems->firstWhere('id', (int) $selectedId);
    }
    $firstMedia = $selectedMedia ?? $mediaItems->first();
@endphp

<!-- Main Media Library Grid with Right Attachment Details Panel -->
<div class="media-workspace-body">
    <!-- Grid Column (Left) -->
    <div class="media-workspace-gallery">
        <div>

            <div class="apex-card-body p-3">
                @if($mediaItems->isEmpty())
                    <div class="text-center py-5">
                        <p class="text-muted m-0">{{ $trash ? 'No files in Trash match your filters.' : 'No files match your filters.' }}</p>
                    </div>
                @else
                    @unless($trash)
                        <form id="bulkMediaForm" method="POST" action="{{ route('admin.media.bulk-destroy') }}"
                              class="d-none flex-wrap align-items-center gap-3 mb-3">
                            @csrf
                            @method('DELETE')
                            <label class="d-inline-flex align-items-center gap-2 small">
                                <input class="form-check-input mt-0" type="checkbox" id="selectAllMedia">
                                Select all on this page
                            </label>
                            <button type="submit" class="btn btn-sm btn-outline-danger" id="bulkTrashMedia" disabled>
                                Move selected to Trash
                            </button>
                            <span class="small text-muted" id="bulkMediaCount" role="status"></span>
                        </form>
                    @endunless
                    <div class="media-picker-grid" id="mediaGrid">
                        @foreach($mediaItems as $media)
                            @php $isSelected = $firstMedia && $firstMedia->id === $media->id; @endphp
                            <div class="media-grid-tile">
                                @unless($trash)
                                    <label class="media-grid-checkbox">
                                        <input class="form-check-input mt-0" type="checkbox" form="bulkMediaForm"
                                               name="ids[]" value="{{ $media->id }}"
                                               aria-label="Select {{ $media->title ?: $media->original_name }}">
                                    </label>
                                @endunless
                                <button type="button" class="media-card-item media-picker-item w-100 h-100 {{ $isSelected ? 'active-selected' : '' }}" 
                                     id="media-card-{{ $media->id }}"
                                     data-media-id="{{ $media->id }}"

                                     onclick="selectMediaItem({{ Illuminate\Support\Js::from($media) }}, this)">
                                    <div class="media-picker-image rounded mb-2">
                                        @if($media->is_image)
                                            <img src="{{ $media->url }}" alt="{{ $media->alt_text }}" class="media-library-thumbnail" loading="lazy" onerror="this.style.display='none'; if(!this.nextElementSibling){var b=document.createElement('span');b.className='badge text-bg-warning';b.textContent='Missing';this.parentNode.appendChild(b);}">
                                        @else
                                            <span class="badge text-bg-secondary">File</span>
                                        @endif
                                    </div>
                                    <div class="text-truncate fw-semibold small media-card-title" title="{{ $media->title }}">{{ $media->title }}</div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $media->dimensions ?? $media->formatted_size }}</small>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                        <div class="small text-muted">
                            @if($mediaItems->total() > 0)
                                Showing {{ $mediaItems->firstItem() }}&ndash;{{ $mediaItems->lastItem() }} of {{ $mediaItems->total() }} items
                            @else
                                0 items
                            @endif
                        </div>
                        @if($mediaItems->hasPages())
                            <div>{{ $mediaItems->links('vendor.pagination.admin-compact') }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar: ATTACHMENT DETAILS (Matching Image 6 Reference) -->
    <aside class="media-workspace-details">
        <div id="attachmentDetailsCard">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.08em;">Attachment Details</h6>
                <span class="badge bg-light text-muted border" id="detailIdBadge">#{{ $firstMedia ? $firstMedia->id : '' }}</span>
            </div>
            <div class="apex-card-body p-3" id="detailsContainer">
                @if($firstMedia)
                    <div class="text-center mb-3 p-2 border rounded bg-light" style="max-height: 180px; overflow: hidden;">
                        <span id="detailPreviewFile" class="badge text-bg-secondary" @if($firstMedia->is_image) hidden @endif>File</span>
                        <img @if($firstMedia->is_image) src="{{ $firstMedia->url }}" @else hidden @endif id="detailPreviewImg" alt="{{ $firstMedia->alt_text }}" class="img-fluid rounded" style="max-height: 160px; object-fit: contain;">
                    </div>

                    @if($trash)
                        <form method="POST" id="restoreMediaForm" action="{{ route('admin.media.restore', $firstMedia->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-brand" type="submit">Restore file</button>
                        </form>
                    @else
                    <div class="mb-3 text-center" id="detailCropBtnContainer" style="{{ $firstMedia->is_image ? '' : 'display: none;' }}">
                        <a href="{{ route('admin.media.crop', $firstMedia) }}" id="detailCropBtn" class="btn btn-sm btn-outline-brand w-100 py-1">
                            ✂ Crop Image
                        </a>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted d-block fw-semibold" id="detailFilename">{{ $firstMedia->filename }}</small>
                        <small class="text-muted d-block" id="detailMeta">{{ $firstMedia->dimensions ?? 'File' }} &bull; {{ $firstMedia->formatted_size }}</small>
                    </div>

                    <form method="POST" action="{{ route('admin.media.update', $firstMedia) }}" id="updateMediaForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary m-0">Title</label>
                            <input type="text" class="form-control form-control-sm" name="title" id="detailTitleInput" value="{{ $firstMedia->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary m-0">Alternative Text</label>
                            <textarea class="form-control form-control-sm" name="alt_text" id="detailAltInput" rows="2" placeholder="Describe the image for accessibility and SEO">{{ $firstMedia->alt_text }}</textarea>
                            <small class="text-muted" style="font-size: 0.7rem;">Describe the image for accessibility. Used for the image <code>alt</code> attribute on the frontend.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary m-0">File URL</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control font-monospace" id="detailUrlInput" value="{{ $firstMedia->url }}" readonly style="font-size: 0.75rem;">
                                <button class="btn btn-outline-secondary d-flex align-items-center gap-1" type="button" id="copyUrlBtn" onclick="copyAssetUrl()">
                                    <span id="copyUrlText">Copy</span>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                            <button type="submit" class="btn btn-sm btn-brand" id="saveDetailsBtn">
                                <span>Save Details</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" data-bs-toggle="modal" data-bs-target="#deleteMediaConfirmModal" id="triggerDeleteModalBtn">
                                Move to Trash
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.media.destroy', $firstMedia) }}" id="deleteMediaForm" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                    @endif
                @else
                    <p class="text-muted small m-0 text-center py-4">No file selected.</p>
                @endif
            </div>
        </div>
    </aside>
</div>
</section>

<!-- Delete Media Confirmation Modal -->
<div class="modal fade" id="deleteMediaConfirmModal" tabindex="-1" aria-labelledby="deleteMediaConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg);">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <span class="rounded-circle bg-danger-subtle text-danger d-inline-flex p-3">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </span>
                </div>
                <h6 class="fw-bold mb-2">Move file to Trash</h6>
                <p class="text-muted small mb-4">Move <strong id="deleteModalFilename" class="text-dark">{{ $firstMedia ? $firstMedia->original_name : 'this file' }}</strong> to Trash? You can restore it later.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-sm btn-danger px-3" id="confirmDeleteBtn" onclick="document.getElementById('deleteMediaForm').submit()">
                        Move to Trash
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container for instant non-blocking feedback -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1095;">
    <div id="mediaToast" class="toast align-items-center text-white border-0 shadow-sm" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 py-2 px-3">
                <span id="mediaToastIcon" class="fw-bold fs-6">✓</span>
                <span id="mediaToastText" class="small">Action completed successfully.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const mediaBaseUrl = "{{ url('admin/media') }}";
    const bulkForm = document.getElementById('bulkMediaForm');
    if (bulkForm) {
        const selectAll = document.getElementById('selectAllMedia');
        const boxes = [...document.querySelectorAll('input[form="bulkMediaForm"]')];
        const trashButton = document.getElementById('bulkTrashMedia');
        const selectionCount = document.getElementById('bulkMediaCount');

        const updateSelection = () => {
            const count = boxes.filter(box => box.checked).length;
            selectAll.checked = count === boxes.length;
            selectAll.indeterminate = count > 0 && count < boxes.length;
            trashButton.disabled = count === 0;
            selectionCount.textContent = count ? count + ' selected' : '';
        };

        selectAll.addEventListener('change', () => {
            boxes.forEach(box => { box.checked = selectAll.checked; });
            updateSelection();
        });
        boxes.forEach(box => box.addEventListener('change', updateSelection));
        bulkForm.addEventListener('submit', event => {
            event.preventDefault();
            const count = boxes.filter(box => box.checked).length;
            if (count) {
                showCustomConfirm('Move selected files to Trash?',
                    count + ' selected. You can restore these files later.',
                    () => bulkForm.submit(),
                    { confirmText: 'Move to Trash' });
            }
        });
        updateSelection();
    }

    const dropzone = document.getElementById('dropzoneBox');
    if (dropzone) {
        const fileInput = document.getElementById('mediaFileInput');
        dropzone.addEventListener('dragover', event => {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });
        dropzone.addEventListener('dragleave', event => {
            if (!dropzone.contains(event.relatedTarget)) dropzone.classList.remove('is-dragging');
        });
        dropzone.addEventListener('drop', event => {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');
            if (event.dataTransfer.files.length !== 1) {
                showMediaToast('Upload one file at a time.', 'error');
                return;
            }
            fileInput.files = event.dataTransfer.files;
            fileInput.form.requestSubmit();
        });
    }

    let currentSelectedMedia = {!! $firstMedia ? json_encode($firstMedia) : 'null' !!};

    function selectMediaItem(media, el) {
        currentSelectedMedia = media;

        // Toggle active border
        document.querySelectorAll('.media-card-item').forEach(card => card.classList.remove('active-selected', 'border-brand'));
        if (el) {
            el.classList.add('active-selected', 'border-brand');
        }

        // Update Details Panel
        const previewImg = document.getElementById('detailPreviewImg');
        const filename = document.getElementById('detailFilename');
        const meta = document.getElementById('detailMeta');
        const titleInput = document.getElementById('detailTitleInput');
        const altInput = document.getElementById('detailAltInput');
        const urlInput = document.getElementById('detailUrlInput');
        const cropBtn = document.getElementById('detailCropBtn');
        const cropBtnContainer = document.getElementById('detailCropBtnContainer');
        const updateForm = document.getElementById('updateMediaForm');
        const deleteForm = document.getElementById('deleteMediaForm');
        const idBadge = document.getElementById('detailIdBadge');
        const deleteModalFilename = document.getElementById('deleteModalFilename');

        if (idBadge) idBadge.textContent = '#' + media.id;
        if (previewImg) {
            previewImg.hidden = !media.is_image;
            document.getElementById('detailPreviewFile').hidden = media.is_image;
            if (media.is_image) {
                previewImg.src = media.url;
            } else {
                previewImg.removeAttribute('src');
            }
            previewImg.alt = media.alt_text || '';
        }
        if (filename) filename.textContent = media.filename || media.original_name;
        if (meta) meta.textContent = (media.dimensions || 'File') + ' • ' + (media.formatted_size || '');
        if (titleInput) titleInput.value = media.title || '';
        if (altInput) altInput.value = media.alt_text || '';
        if (urlInput) urlInput.value = media.url;
        if (deleteModalFilename) deleteModalFilename.textContent = media.original_name || media.filename;

        if (cropBtnContainer && cropBtn) {
            if (media.is_image || (media.mime_type && media.mime_type.startsWith('image/'))) {
                cropBtnContainer.style.display = 'block';
                cropBtn.href = mediaBaseUrl + '/' + media.id + '/crop';
            } else {
                cropBtnContainer.style.display = 'none';
            }
        }

        if (updateForm) {
            updateForm.action = mediaBaseUrl + '/' + media.id;
        }
        const restoreForm = document.getElementById('restoreMediaForm');
        if (restoreForm) restoreForm.action = mediaBaseUrl + '/' + media.id + '/restore';
        if (deleteForm) {
            deleteForm.action = mediaBaseUrl + '/' + media.id;
        }
    }

    function showMediaToast(message, type = 'success') {
        const toastEl = document.getElementById('mediaToast');
        const textEl = document.getElementById('mediaToastText');
        const iconEl = document.getElementById('mediaToastIcon');
        if (!toastEl) return;

        toastEl.className = 'toast align-items-center border-0 shadow-sm text-white ' + 
            (type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-dark'));
        textEl.textContent = message;
        iconEl.textContent = type === 'success' ? '✓' : (type === 'error' ? '⚠' : 'ℹ');

        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3500 });
        toast.show();
    }

    function copyAssetUrl() {
        const input = document.getElementById('detailUrlInput');
        const copyBtn = document.getElementById('copyUrlBtn');
        const copyText = document.getElementById('copyUrlText');

        if (!input || !input.value) return;

        navigator.clipboard.writeText(input.value).then(() => {
            if (copyText && copyBtn) {
                const originalText = copyText.textContent;
                copyText.textContent = 'Copied!';
                copyBtn.classList.remove('btn-outline-secondary');
                copyBtn.classList.add('btn-success', 'text-white');

                setTimeout(() => {
                    copyText.textContent = originalText;
                    copyBtn.classList.remove('btn-success', 'text-white');
                    copyBtn.classList.add('btn-outline-secondary');
                }, 2000);
            }
            showMediaToast('File URL copied to clipboard!', 'info');
        }).catch(() => {
            // Fallback for older browsers
            input.select();
            document.execCommand('copy');
            showMediaToast('File URL copied to clipboard!', 'info');
        });
    }

    // AJAX Form Submit for updateMediaForm
    document.addEventListener('DOMContentLoaded', function () {
        const updateForm = document.getElementById('updateMediaForm');
        if (updateForm) {
            updateForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const submitBtn = document.getElementById('saveDetailsBtn');
                const originalHtml = submitBtn ? submitBtn.innerHTML : 'Save Details';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';
                }

                const formData = new FormData(updateForm);
                const actionUrl = updateForm.action;

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        // Update active media model in memory
                        if (currentSelectedMedia && data.media) {
                            currentSelectedMedia.title = data.media.title;
                            currentSelectedMedia.alt_text = data.media.alt_text;
                        }

                        // Update DOM in place (card title & card img alt)
                        if (data.media && data.media.id) {
                            const card = document.getElementById('media-card-' + data.media.id);
                            if (card) {
                                const titleEl = card.querySelector('.media-card-title');
                                if (titleEl) {
                                    titleEl.textContent = data.media.title;
                                    titleEl.setAttribute('title', data.media.title);
                                }
                                const imgEl = card.querySelector('img');
                                if (imgEl) {
                                    imgEl.setAttribute('alt', data.media.alt_text || '');
                                }
                            }
                        }

                        // Reset form dirty state so unsaved changes modal doesn't fire
                        if (typeof isFormDirty !== 'undefined') {
                            isFormDirty = false;
                        }

                        // Show custom non-blocking toast
                        showMediaToast('Attachment details updated successfully!', 'success');
                    } else {
                        const msg = (data && data.message) ? data.message : 'Error updating attachment details.';
                        showMediaToast(msg, 'error');
                    }
                } catch (err) {
                    console.error('AJAX save failed, falling back to standard submit:', err);
                    updateForm.submit();
                } finally {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalHtml;
                    }
                }
            });
        }
    });
</script>
<style>
    .media-card-item.active-selected {
        border-color: var(--brand-ink) !important;
        box-shadow: 0 0 0 2px var(--brand-ink);
    }
    #mediaGrid:not(.media-bulk-mode) .media-grid-checkbox {
        display: none !important;
    }
</style>
<script>
    function toggleMediaBulkMode() {
        const grid = document.getElementById('mediaGrid');
        const form = document.getElementById('bulkMediaForm');
        const btn = document.getElementById('toggleMediaBulkSelect');
        if (!grid || !form || !btn) return;
        const active = grid.classList.toggle('media-bulk-mode');
        form.classList.toggle('d-none', !active);
        form.classList.toggle('d-flex', active);
        btn.textContent = active ? 'Cancel' : 'Bulk select';
        btn.classList.toggle('btn-outline-brand', !active);
        btn.classList.toggle('btn-outline-secondary', active);
        if (!active) {
            const selectAll = document.getElementById('selectAllMedia');
            if (selectAll) selectAll.checked = false;
            grid.querySelectorAll('input[name="ids[]"]').forEach(cb => { cb.checked = false; });
            const trashBtn = document.getElementById('bulkTrashMedia');
            if (trashBtn) trashBtn.disabled = true;
            const countEl = document.getElementById('bulkMediaCount');
            if (countEl) countEl.textContent = '';
        }
    }
</script>
@endpush
@endsection
