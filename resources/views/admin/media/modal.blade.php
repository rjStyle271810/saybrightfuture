<div class="modal fade" id="mediaPickerModal" tabindex="-1" aria-labelledby="mediaPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 92vw; width: 92vw;">
        <div class="modal-content">
            <div class="modal-header px-4">
                <h2 class="modal-title h5" id="mediaPickerModalLabel">Choose an image</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="media-upload-zone media-picker-upload mb-3 p-3 text-center" id="mediaPickerUpload">
                    <input type="file" id="mediaPickerFile" accept=".jpg,.jpeg,.png,.webp" hidden>
                    <p class="fw-semibold mb-1">Upload a new image</p>
                    <p class="small text-muted mb-2">Drop an image here or browse. JPEG, PNG or WebP, up to 5 MB.</p>
                    <button type="button" class="btn btn-sm btn-outline-brand" id="mediaPickerBrowse">Browse files</button>
                    <p class="small mt-2 mb-0" id="mediaPickerUploadStatus" role="status" hidden></p>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <input type="search" id="modalMediaSearch" class="form-control" aria-label="Search images"
                           placeholder="Search by title or filename" style="max-width: 22rem;">
                    <span class="small text-muted" id="modalMediaCount" aria-live="polite"></span>
                </div>
                <div class="media-picker-layout">
                <div>
                <div class="media-picker-grid" id="modalMediaGrid">
                    @php
                        $libraryImages = \App\Models\Media::where('path', 'like', 'uploads/%')->where('mime_type', 'like', 'image/%')->latest()->get()
                            ->filter(fn ($media) => Str::startsWith($media->path, ['http://', 'https://']) || is_file(public_path($media->path)));
                    @endphp
                    @foreach ($libraryImages as $image)
                        <button type="button" class="media-picker-item"
                                data-title="{{ Str::lower($image->title.' '.$image->original_name) }}"
                                data-path="{{ $image->path }}" data-url="{{ $image->url }}"
                                data-id="{{ $image->id }}" data-name="{{ $image->original_name }}"
                                data-media-title="{{ $image->title }}" data-alt="{{ $image->alt_text }}">
                            <span class="media-picker-image">
                                <img src="{{ $image->url }}" alt="" loading="lazy">
                            </span>
                            <span class="media-picker-title">{{ $image->title ?: $image->original_name }}</span>
                        </button>
                    @endforeach
                </div>
                <p class="text-muted mb-0" id="modalMediaEmpty" hidden>No matching images.</p>
                </div>
                <aside class="media-picker-details border rounded p-3" id="pickerDetails" hidden aria-label="Attachment details">
                    <h3 class="h6 mb-3">Attachment details</h3>
                    <div class="media-picker-image rounded mb-2">
                        <img class="d-block rounded" id="pickerDetailsImage" alt="">
                    </div>
                    <p class="small text-muted text-break" id="pickerDetailsName"></p>
                    <label class="form-label fw-semibold" for="pickerTitle">Title</label>
                    <input class="form-control mb-3" id="pickerTitle" maxlength="255">
                    <label class="form-label fw-semibold" for="pickerAlt">Alternative text</label>
                    <textarea class="form-control mb-3" id="pickerAlt" maxlength="255" rows="3"></textarea>
                    <button class="btn btn-outline-brand btn-sm" id="pickerSave" type="button">Save details</button>
                    <a class="btn btn-link btn-sm px-0 ms-2" id="pickerOpenLibrary" target="_blank" rel="noopener">Open full attachment details</a>
                    <p id="pickerDetailsStatus" class="small mt-2 mb-0" role="status"></p>
                </aside>
                </div>
            </div>
            <div class="modal-footer px-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-brand" id="pickerUse" disabled>Use image</button>
            </div>
        </div>
    </div>
</div>

<script>
    const mediaPicker = document.getElementById('mediaPickerModal');
    const mediaSearch = document.getElementById('modalMediaSearch');
    const mediaItems = [...mediaPicker.querySelectorAll('.media-picker-item')];
    const mediaGrid = document.getElementById('modalMediaGrid');
    const uploadArea = document.getElementById('mediaPickerUpload');
    const uploadStatus = document.getElementById('mediaPickerUploadStatus');
    const uploadFile = document.getElementById('mediaPickerFile');
    const browseButton = document.getElementById('mediaPickerBrowse');
    const details = document.getElementById('pickerDetails');
    const detailsTitle = document.getElementById('pickerTitle');
    const detailsAlt = document.getElementById('pickerAlt');
    const detailsStatus = document.getElementById('pickerDetailsStatus');
    const saveDetails = document.getElementById('pickerSave');
    const openLibraryDetails = document.getElementById('pickerOpenLibrary');
    const useImage = document.getElementById('pickerUse');
    const mediaLibraryUrl = @json(route('admin.media.index'));
    let selectedItem = null;
    let selectedItems = [];
    let pickerMultiple = false;
    let excludedPaths = new Set();
    let pickerSession = 0;

    function syncMultiUseButton() {
        if (!pickerMultiple) return;
        useImage.disabled = selectedItems.length === 0;
        useImage.textContent = selectedItems.length > 0
            ? `Use Selected (${selectedItems.length})`
            : 'Use Images';
    }

    function inspectImage(item) {
        if (item && excludedPaths.has(item.dataset.path)) {
            return;
        }
        if (pickerMultiple && item) {
            const idx = selectedItems.indexOf(item);
            if (idx >= 0) {
                selectedItems.splice(idx, 1);
            } else {
                selectedItems.push(item);
            }
            selectedItem = selectedItems[selectedItems.length - 1] ?? null;
            mediaItems.forEach(image => {
                const isSel = selectedItems.includes(image);
                image.classList.toggle('is-current-image', isSel);
                image.setAttribute('aria-pressed', String(isSel));
            });
            details.hidden = !selectedItem;
            detailsStatus.textContent = '';
            if (selectedItem) {
                document.getElementById('pickerDetailsImage').src = selectedItem.dataset.url;
                document.getElementById('pickerDetailsName').textContent = selectedItem.dataset.name;
                detailsTitle.value = selectedItem.dataset.mediaTitle;
                detailsAlt.value = selectedItem.dataset.alt;
                const detailsUrl = new URL(mediaLibraryUrl, window.location.href);
                detailsUrl.searchParams.set('selected', selectedItem.dataset.id);
                openLibraryDetails.href = detailsUrl.toString();
            }
            syncMultiUseButton();
            return;
        }

        selectedItem = item;
        details.hidden = !item;
        useImage.disabled = !item;
        useImage.textContent = 'Use image';
        detailsStatus.textContent = '';
        mediaItems.forEach(image => {
            image.classList.toggle('is-current-image', image === item);
            image.setAttribute('aria-pressed', String(image === item));
        });
        if (!item) return;
        document.getElementById('pickerDetailsImage').src = item.dataset.url;
        document.getElementById('pickerDetailsName').textContent = item.dataset.name;
        detailsTitle.value = item.dataset.mediaTitle;
        detailsAlt.value = item.dataset.alt;
        const detailsUrl = new URL(mediaLibraryUrl, window.location.href);
        detailsUrl.searchParams.set('selected', item.dataset.id);
        openLibraryDetails.href = detailsUrl.toString();
    }

    useImage.addEventListener('click', () => {
        if (pickerMultiple) {
            if (selectedItems.length > 0) {
                const paths = selectedItems.map(i => i.dataset.path);
                const firstUrl = selectedItems[0]?.dataset.url || '';
                selectMediaForInput(JSON.stringify(paths), firstUrl);
            }
            return;
        }
        if (selectedItem) selectMediaForInput(selectedItem.dataset.path, selectedItem.dataset.url);
    });

    saveDetails.addEventListener('click', async () => {
        const item = selectedItem;
        const session = pickerSession;
        if (!item) return;
        saveDetails.disabled = true;
        useImage.disabled = true;
        detailsStatus.textContent = 'Saving…';
        try {
            const endpoint = @json(route('admin.media.update', ['media' => '__id__']));
            const response = await fetch(endpoint.replace('__id__', item.dataset.id), {
                method: 'PUT',
                headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())},
                body: JSON.stringify({title: detailsTitle.value, alt_text: detailsAlt.value}),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Could not save attachment details.');
            item.dataset.mediaTitle = result.media.title;
            item.dataset.alt = result.media.alt_text ?? '';
            item.dataset.title = (result.media.title + ' ' + item.dataset.name).toLowerCase();
            item.querySelector('.media-picker-title').textContent = result.media.title;
            filterModalMedia();
            if (session === pickerSession && item === selectedItem) detailsStatus.textContent = 'Saved.';
        } catch (error) {
            if (session === pickerSession && item === selectedItem) detailsStatus.textContent = error.message;
        } finally {
            saveDetails.disabled = false;
            useImage.disabled = !selectedItem;
        }
    });
    let uploading = false;
    let pickerShown = false;
    let activeMediaInputTarget = null;
    let activeMediaPreviewTarget = null;

    function openMediaPicker(inputId, previewId, options = {}) {
        activeMediaInputTarget = typeof inputId === 'string' ? document.getElementById(inputId) : inputId;
        activeMediaPreviewTarget = typeof previewId === 'string' ? document.getElementById(previewId) : (previewId || null);
        pickerMultiple = Boolean(options && options.multiple);
        excludedPaths = new Set(Array.isArray(options?.excludePaths) ? options.excludePaths : []);
        selectedItems = [];
        pickerSession++;
        uploadStatus.hidden = true;

        mediaItems.forEach(item => {
            const isExcluded = excludedPaths.has(item.dataset.path);
            item.classList.toggle('is-already-selected', isExcluded);
            item.classList.remove('is-current-image');
            item.setAttribute('aria-pressed', 'false');
            item.setAttribute('aria-disabled', String(isExcluded));
            const oldBadge = item.querySelector('.media-picker-added-badge');
            if (isExcluded && !oldBadge) {
                const badge = document.createElement('span');
                badge.className = 'media-picker-added-badge';
                badge.textContent = 'Added';
                item.querySelector('.media-picker-image')?.append(badge);
            } else if (!isExcluded && oldBadge) {
                oldBadge.remove();
            }
        });

        if (pickerMultiple) {
            selectedItem = null;
            details.hidden = true;
            syncMultiUseButton();
        } else {
            inspectImage(mediaItems.find(item => item.dataset.path === activeMediaInputTarget?.value) ?? null);
        }
        mediaSearch.value = '';
        filterModalMedia();
        bootstrap.Modal.getOrCreateInstance(mediaPicker).show();
    }

    function selectMediaForInput(path, url) {
        if (activeMediaInputTarget) {
            activeMediaInputTarget.value = path;
            activeMediaInputTarget.dispatchEvent(new Event('change', { bubbles: true }));
            activeMediaInputTarget.dispatchEvent(new Event('input', { bubbles: true }));
        }
        const field = activeMediaInputTarget?.closest('[data-cms-image-field]');
        if (field && activeMediaInputTarget.value && activeMediaInputTarget.matches('[data-image-value]')) {
            field.querySelector('[data-image-filled]').hidden = false;
            field.querySelector('[data-image-drop]').hidden = true;
        }
        if (activeMediaPreviewTarget && activeMediaInputTarget?.value) {
            activeMediaPreviewTarget.src = url;
            activeMediaPreviewTarget.hidden = false;
        }
        const hide = () => bootstrap.Modal.getInstance(mediaPicker)?.hide();
        if (pickerShown) hide();
        else mediaPicker.addEventListener('shown.bs.modal', hide, { once: true });
    }

    function filterModalMedia() {
        const query = mediaSearch.value.toLowerCase().trim();
        let count = 0;
        mediaItems.forEach(item => {
            item.hidden = item.disabled || !item.dataset.title.includes(query);
            if (!item.hidden) count++;
        });
        document.getElementById('modalMediaCount').textContent = count + (count === 1 ? ' image' : ' images');
        document.getElementById('modalMediaEmpty').hidden = count > 0;
    }

    mediaSearch.addEventListener('input', filterModalMedia);
    mediaPicker.addEventListener('shown.bs.modal', () => {
        pickerShown = true;
        mediaSearch.focus();
    });
    function bindMediaItem(item) {
        item.addEventListener('click', () => inspectImage(item));
        item.querySelector('img').addEventListener('error', () => {
            item.disabled = true;
            filterModalMedia();
        });
    }

    function addUploadedImage(media) {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'media-picker-item';
        item.dataset.title = (media.title + ' ' + media.original_name).toLowerCase();
        item.dataset.path = media.path;
        item.dataset.url = media.url;
        item.dataset.id = media.id;
        item.dataset.name = media.original_name;
        item.dataset.mediaTitle = media.title || media.original_name;
        item.dataset.alt = media.alt_text ?? '';
        const preview = document.createElement('span');
        preview.className = 'media-picker-image';
        const image = document.createElement('img');
        image.alt = '';
        preview.append(image);
        const title = document.createElement('span');
        title.className = 'media-picker-title';
        title.textContent = media.title || media.original_name;
        item.append(preview, title);
        bindMediaItem(item);
        image.src = media.url;
        mediaItems.unshift(item);
        mediaGrid.prepend(item);
        filterModalMedia();
        return item;
    }

    function showUploadStatus(message, isError = false) {
        uploadStatus.textContent = message;
        uploadStatus.hidden = false;
        uploadStatus.classList.toggle('text-danger', isError);
    }

    async function uploadPickerImage(file) {
        if (!file || uploading) return;
        const session = pickerSession;
        const data = new FormData();
        data.append('file', file);
        data.append('image_picker', '1');
        uploading = true;
        browseButton.disabled = true;
        showUploadStatus('Uploading image…');

        try {
            const response = await fetch(@json(route('admin.media.store')), {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                body: data,
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || !result.media) {
                throw new Error(result.errors?.file?.[0] || 'Image upload failed. Try again.');
            }

            const item = addUploadedImage(result.media);
            if (session === pickerSession) {
                inspectImage(item);
                uploadStatus.hidden = true;
            }
        } catch (error) {
            if (session === pickerSession) showUploadStatus(error.message, true);
        } finally {
            uploadFile.value = '';
            browseButton.disabled = false;
            uploading = false;
        }
    }

    mediaItems.forEach(bindMediaItem);
    mediaPicker.addEventListener('hide.bs.modal', () => {
        pickerSession++;
        pickerShown = false;
    });
    browseButton.addEventListener('click', () => uploadFile.click());
    uploadFile.addEventListener('change', () => uploadPickerImage(uploadFile.files[0]));
    uploadArea.addEventListener('dragover', event => {
        event.preventDefault();
        uploadArea.classList.add('is-dragging');
    });
    uploadArea.addEventListener('dragleave', event => {
        if (!uploadArea.contains(event.relatedTarget)) uploadArea.classList.remove('is-dragging');
    });
    uploadArea.addEventListener('drop', event => {
        event.preventDefault();
        uploadArea.classList.remove('is-dragging');
        if (event.dataTransfer.files.length !== 1) {
            showUploadStatus('Choose one image at a time.', true);
            return;
        }
        uploadPickerImage(event.dataTransfer.files[0]);
    });

    function openImageField(field) {
        openMediaPicker(field.querySelector('[data-image-value]'), field.querySelector('[data-image-preview]'));
    }

    document.addEventListener('click', event => {
        const button = event.target.closest('[data-image-pick], [data-image-remove]');
        const field = button?.closest('[data-cms-image-field]');
        if (!field) return;
        if (button.matches('[data-image-pick]')) {
            openImageField(field);
            return;
        }
        const input = field.querySelector('[data-image-value]');
        input.value = '';
        field.querySelector('[data-image-filled]').hidden = true;
        field.querySelector('[data-image-preview]').removeAttribute('src');
        const drop = field.querySelector('[data-image-drop]');
        drop.hidden = false;
        drop.focus();
        input.dispatchEvent(new Event('change', { bubbles: true }));
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });

    document.addEventListener('dragover', event => {
        const drop = event.target.closest('[data-image-drop]');
        if (!drop || !event.dataTransfer.types.includes('Files')) return;
        event.preventDefault();
        drop.classList.add('is-dragging');
    });

    document.addEventListener('dragleave', event => {
        const drop = event.target.closest('[data-image-drop]');
        if (drop && !drop.contains(event.relatedTarget)) drop.classList.remove('is-dragging');
    });

    document.addEventListener('drop', event => {
        const drop = event.target.closest('[data-image-drop]');
        if (!drop) return;
        event.preventDefault();
        drop.classList.remove('is-dragging');
        openImageField(drop.closest('[data-cms-image-field]'));
        if (event.dataTransfer.files.length === 1) uploadPickerImage(event.dataTransfer.files[0]);
        else showUploadStatus('Choose one image at a time.', true);
    });
</script>
