@php
    $val = old('acf.' . $field->name, $fieldValues[$field->name] ?? $field->default_value);
    $fieldId = 'acf_field_' . $field->name;
    $type = $field->type ?? 'text';
    $siblingCounts = $siblingTypeCounts ?? [];
    $isHeadingField = str_contains(strtolower((string) $field->name), 'heading')
        || str_contains(strtolower((string) $field->label), 'heading');
    $isFullWidth = in_array($type, [
        'textarea', 'wysiwyg', 'repeater', 'flexible_content',
        'gallery', 'google_map', 'accordion', 'message', 'group'
    ]) || $isHeadingField || (in_array($type, ['text', 'image', 'link'], true) && (($siblingCounts[$type] ?? 1) <= 1));
    $wrapperOpts = $field->options['wrapper'] ?? [];
    $wrapperWidth = !empty($wrapperOpts['width']) ? (int) $wrapperOpts['width'] : null;
    $wrapperClass = trim((string) ($wrapperOpts['class'] ?? ''));
    $wrapperId = trim((string) ($wrapperOpts['id'] ?? ''));
    $condEnabled = !empty($field->options['conditional_logic_enabled']);
    $condRules = $condEnabled ? ($field->options['conditional_logic'] ?? []) : [];
@endphp

{{-- ACCORDION LAYOUT FIELD --}}
@if($type === 'accordion')
    <div class="col-12">
        <div class="accordion acf-accordion shadow-xs" id="accordion_{{ $fieldId }}">
            <div class="accordion-item border rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="heading_{{ $fieldId }}">
                    <button class="accordion-button collapsed fw-bold py-2.5 px-3 bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $fieldId }}" aria-expanded="false" aria-controls="collapse_{{ $fieldId }}">
                        <span class="badge bg-secondary-subtle text-secondary me-2 text-uppercase" style="font-size: 0.65rem;">Accordion</span>
                        <span>{{ $field->label }}</span>
                    </button>
                </h2>
                <div id="collapse_{{ $fieldId }}" class="accordion-collapse collapse" aria-labelledby="heading_{{ $fieldId }}">
                    <div class="accordion-body p-3 bg-body-tertiary">
                        @if($field->instructions)
                            <p class="small text-muted mb-3 fst-italic">{{ $field->instructions }}</p>
                        @endif
                        @if(isset($field->subFields) && $field->subFields->isNotEmpty())
                            <div class="row g-3">
                                @foreach($field->subFields as $sub)
                                    @include('admin.acf.field-wrapper', ['field' => $sub, 'fieldValues' => $fieldValues])
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted small fst-italic py-2">Accordion section break. Fields below will be grouped visually.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- MESSAGE LAYOUT FIELD --}}
@elseif($type === 'message')
    <div class="col-12">
        <div class="alert alert-info border-0 d-flex align-items-start gap-3 p-3 rounded-3 shadow-none bg-info-subtle text-info-emphasis m-0">
            <svg width="20" height="20" class="flex-shrink-0 mt-0.5 text-info" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h6 class="fw-bold mb-1">{{ $field->label }}</h6>
                <div class="small">{{ $field->instructions ?: ($field->default_value ?: ($field->options['message'] ?? 'Notice message')) }}</div>
            </div>
        </div>
    </div>

{{-- REGULAR INPUT FIELD --}}
@else
    <div class="col-12 {{ $wrapperWidth ? '' : ($isFullWidth ? 'col-md-12' : 'col-md-6') }} acf-field-column {{ $wrapperClass }}"
         @if($wrapperId) id="{{ $wrapperId }}" @endif
         @if($wrapperWidth) style="flex: 0 0 auto; width: {{ $wrapperWidth }}%;" @endif
         data-acf-field-name="{{ $field->name }}"
         @if($condEnabled && !empty($condRules)) data-acf-cond="{{ json_encode($condRules) }}" @endif>
        <div class="acf-field-wrapper p-3 border rounded-3 bg-body-tertiary">
            @if(empty($isSubfield))
                <input type="hidden" name="acf_present[]" value="{{ $field->name }}">
            @endif
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="{{ $fieldId }}" class="form-label fw-bold small text-uppercase text-secondary m-0">
                    {{ $field->label }}
                    @if($field->required) <span class="text-danger">*</span> @endif
                </label>
                <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.65rem;">{{ $field->type }}</span>
            </div>
            <div class="text-muted small mb-2 font-monospace" style="font-size: 0.75rem;">
                <code>get_field('{{ $field->name }}')</code>
            </div>

            @if($field->instructions)
                <div class="small text-muted mb-2 fst-italic">{{ $field->instructions }}</div>
            @endif

            @include('admin.acf.field-control', [
                'field' => $field,
                'inputName' => 'acf[' . $field->name . ']',
                'fieldId' => $fieldId,
                'val' => $val,
                'isSubfield' => false,
            ])
        </div>
    </div>
@endif
