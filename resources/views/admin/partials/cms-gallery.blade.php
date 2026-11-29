<div class="apex-card mb-3" data-editor-panel="gallery">
    <div class="apex-card-header"><h2 class="h6 mb-0">Gallery images</h2></div>
    <div class="apex-card-body">
        <input type="hidden" name="gallery_present" value="1">
        <div class="cms-gallery-grid" data-gallery-list>
            @foreach(old('gallery', $gallery ?? []) as $path)
                @continue(!$path)
                @include('admin.partials.image-field', ['fieldName' => 'gallery[]', 'fieldId' => null, 'fieldValue' => $path, 'fieldLabel' => 'Gallery image'])
            @endforeach
        </div>
        <div class="mt-2" id="gallery-add-image">
            @include('admin.partials.image-field', ['fieldName' => '', 'fieldId' => 'gallery-picker-value', 'fieldValue' => null, 'fieldLabel' => 'Gallery image'])
        </div>
        <template id="gallery-image-template">
            @include('admin.partials.image-field', ['fieldName' => 'gallery[]', 'fieldId' => null, 'fieldValue' => null, 'fieldLabel' => 'Gallery image'])
        </template>
    </div>
</div>
@push('scripts')
<script>
    const galleryPickerValue = document.getElementById('gallery-picker-value');
    const galleryList = document.querySelector('[data-gallery-list]');
    galleryList.addEventListener('change', event => {
        if (event.target.matches('[data-image-value]') && !event.target.value) {
            event.target.closest('[data-cms-image-field]').remove();
            document.querySelector('#gallery-add-image [data-image-drop]').focus();
        }
    });
    galleryPickerValue.addEventListener('change', () => {
        const path = galleryPickerValue.value;
        const selected = [...galleryList.querySelectorAll('[data-image-value]')];
        if (path && !selected.some(input => input.value === path)) {
            if (selected.length >= 20) {
                showAdminToast('Choose up to 20 gallery images.', 'warning');
            } else {
                const row = document.getElementById('gallery-image-template').content.cloneNode(true);
                row.querySelector('[data-image-value]').value = path;
                row.querySelector('[data-image-preview]').src = new URL(path, @json(rtrim(asset('/'), '/').'/')).href;
                row.querySelector('[data-image-filled]').hidden = false;
                row.querySelector('[data-image-drop]').hidden = true;
                galleryList.append(row);
            }
        }
        galleryPickerValue.value = '';
    });
</script>
@endpush
