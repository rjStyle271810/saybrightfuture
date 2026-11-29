@php($hasImage = filled($fieldValue))
<div class="cms-image-field" data-cms-image-field>
    <input type="hidden" name="{{ $fieldName }}" @isset($fieldId) id="{{ $fieldId }}" @endisset
           value="{{ $fieldValue }}" data-image-value data-track-changes>
    <div class="cms-image-filled" data-image-filled @unless($hasImage) hidden @endunless>
        <button type="button" class="cms-image-preview-button" data-image-pick aria-label="Change {{ strtolower($fieldLabel) }}">
            <img class="cms-image-preview" alt="{{ $fieldLabel }}" data-image-preview @if($hasImage) src="{{ asset($fieldValue) }}" @endif>
        </button>
        <button type="button" class="cms-image-cross" data-image-remove title="Remove {{ strtolower($fieldLabel) }}"
                aria-label="Remove {{ strtolower($fieldLabel) }}"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        <button type="button" class="cms-image-remove-text" data-image-remove>Remove image</button>
    </div>
    <button type="button" class="cms-image-empty" data-image-pick data-image-drop @if($hasImage) hidden @endif>
        @include('admin.partials.editor-icon', ['icon' => 'media'])
        <span>{{ $pickerLabel ?? 'Choose image' }}</span>
        <small>or drop an image here</small>
    </button>
</div>
