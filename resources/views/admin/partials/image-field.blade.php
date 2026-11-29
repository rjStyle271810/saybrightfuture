@php($hasImage = filled($fieldValue))
<div class="cms-image-field" data-cms-image-field>
    <input type="hidden" name="{{ $fieldName }}" @isset($fieldId) id="{{ $fieldId }}" @endisset
           value="{{ $fieldValue }}" data-image-value data-track-changes>
    <div class="cms-image-filled" data-image-filled @unless($hasImage) hidden @endunless>
        <button type="button" class="cms-image-preview-button" data-image-pick aria-label="Change {{ strtolower($fieldLabel) }}">
            <img class="cms-image-preview" alt="{{ $fieldLabel }}" data-image-preview @if($hasImage) src="{{ asset($fieldValue) }}" @endif>
        </button>
        <button type="button" class="cms-image-cross" data-image-remove title="Remove {{ strtolower($fieldLabel) }}"
                aria-label="Remove {{ strtolower($fieldLabel) }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        <button type="button" class="cms-image-remove-text" data-image-remove>Remove image</button>
    </div>
    <button type="button" class="cms-image-empty" data-image-pick data-image-drop @if($hasImage) hidden @endif>
        @include('admin.partials.editor-icon', ['icon' => 'media'])
        <span>{{ $pickerLabel ?? 'Choose image' }}</span>
        <small>or drop an image here</small>
    </button>
</div>
