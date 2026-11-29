<div class="apex-card mb-3" data-editor-panel="{{ $imageField }}">
    <div class="apex-card-header"><h2 class="h6 mb-0">{{ $imageLabel }}</h2></div>
    <div class="apex-card-body">
        @include('admin.partials.image-field', ['fieldName' => $imageField, 'fieldId' => $imageField,
            'fieldValue' => old($imageField, $imageValue), 'fieldLabel' => $imageLabel])
    </div>
</div>
