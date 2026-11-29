{{--
    ACF Field Control Renderer for Admin Edit Screens
    Renders the exact input control based on ACF field type
    Apex Shadcn Styled
--}}
@php
    $type = $field->type ?? 'text';
    $options = is_array($field->options ?? null) 
        ? $field->options 
        : (is_string($field->options ?? null) ? json_decode($field->options, true) : []);
    $options = $options ?: [];
    
    // Resolve val if stringified JSON for compound types
    if (is_string($val) && in_array($type, ['link', 'google_map', 'repeater', 'flexible_content', 'gallery', 'checkbox', 'select'])) {
        $trimmed = trim($val);
        if (str_starts_with($trimmed, '{') || str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $val = $decoded;
            }
        }
    }

    // Safely normalize array values for scalar input types
    if (is_array($val) && in_array($type, ['text', 'textarea', 'number', 'range', 'email', 'url', 'password', 'date_picker', 'time_picker', 'date_time_picker', 'color_picker', 'oembed'], true)) {
        $val = $val['url'] ?? ($val['value'] ?? '');
        if (is_array($val)) {
            $val = '';
        }
    }

    // Parse choices for choice fields
    $rawChoices = $options['choices'] ?? [];
    $choices = [];
    if (is_string($rawChoices)) {
        foreach (explode("\n", str_replace("\r", "", $rawChoices)) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if (str_contains($line, ':')) {
                [$ck, $cv] = explode(':', $line, 2);
                $choices[trim($ck)] = trim($cv);
            } else {
                $choices[$line] = $line;
            }
        }
    } elseif (is_array($rawChoices)) {
        foreach ($rawChoices as $ck => $cv) {
            if (is_array($cv) && isset($cv['key'])) {
                $choices[$cv['key']] = $cv['label'] ?? $cv['key'];
            } else {
                $choices[$ck] = $cv;
            }
        }
    }
    $isMulti = !empty($options['multiple']);
@endphp

{{-- 1. BASIC FIELDS --}}

{{-- TEXT --}}
@if($type === 'text')
    <input type="text"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           placeholder="{{ $options['placeholder'] ?? 'Enter ' . ($field->label ?? '') }}"
           maxlength="{{ $options['maxlength'] ?? 255 }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- TEXTAREA --}}
@elseif($type === 'textarea')
    <textarea class="form-control"
              id="{{ $fieldId }}"
              name="{{ $inputName }}"
              rows="{{ $options['rows'] ?? 3 }}"
              placeholder="{{ $options['placeholder'] ?? 'Enter ' . ($field->label ?? '') }}"
              {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>{{ $val }}</textarea>

{{-- NUMBER --}}
@elseif($type === 'number')
    <input type="number"
           class="form-control font-monospace"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           min="{{ $options['min'] ?? '' }}"
           max="{{ $options['max'] ?? '' }}"
           step="{{ $options['step'] ?? 'any' }}"
           placeholder="{{ $options['placeholder'] ?? '0' }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- RANGE --}}
@elseif($type === 'range')
    @php
        $min = $options['min'] ?? 0;
        $max = $options['max'] ?? 100;
        $step = $options['step'] ?? 1;
        $rangeVal = (is_numeric($val) ? $val : ($field->default_value ?? $min));
    @endphp
    <div class="acf-range-container">
        <div class="d-flex align-items-center gap-3">
            <input type="range"
                   class="form-range flex-grow-1"
                   id="{{ $fieldId }}"
                   name="{{ $inputName }}"
                   min="{{ $min }}"
                   max="{{ $max }}"
                   step="{{ $step }}"
                   value="{{ $rangeVal }}"
                   oninput="document.getElementById('{{ $fieldId }}_bubble').textContent = this.value">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 font-monospace fs-6 shadow-xs" id="{{ $fieldId }}_bubble">
                {{ $rangeVal }}
            </span>
        </div>
        <div class="d-flex justify-content-between text-muted small mt-1 font-monospace" style="font-size: 0.72rem;">
            <span>Min: {{ $min }}</span>
            <span>Max: {{ $max }}</span>
        </div>
    </div>

{{-- EMAIL --}}
@elseif($type === 'email')
    <input type="email"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           placeholder="{{ $options['placeholder'] ?? 'name@example.com' }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- URL --}}
@elseif($type === 'url')
    <input type="url"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           placeholder="{{ $options['placeholder'] ?? 'https://example.com' }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- PASSWORD --}}
@elseif($type === 'password')
    <div class="input-group">
        <input type="password"
               class="form-control"
               id="{{ $fieldId }}"
               name="{{ $inputName }}"
               value="{{ $val }}"
               placeholder="{{ $options['placeholder'] ?? '••••••••' }}"
               {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>
        <button class="btn btn-outline-secondary" type="button" onclick="acfTogglePassword('{{ $fieldId }}')" title="Show/Hide Password" aria-label="Toggle password visibility">
            <svg id="{{ $fieldId }}_eye_icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        </button>
    </div>

{{-- 2. CHOICE FIELDS --}}

{{-- SELECT --}}
@elseif($type === 'select')
    @php
        $isUniqueChoices = !empty($options['unique_choices']);
    @endphp
    @if($isMulti)
        @php
            $multiVal = is_array($val) ? $val : ($val ? explode(',', (string)$val) : []);
            $multiVal = array_map('trim', array_map('strval', $multiVal));
        @endphp
        <select class="form-select"
                id="{{ $fieldId }}"
                name="{{ $inputName }}[]"
                multiple
                size="{{ min(6, max(3, count($choices) ?: 3)) }}"
                @if($isUniqueChoices) data-acf-unique-select="1" @endif
                {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>
            @foreach($choices as $cKey => $cLabel)
                <option value="{{ $cKey }}" {{ in_array((string)$cKey, $multiVal, true) ? 'selected' : '' }}>
                    {{ $cLabel }}
                </option>
            @endforeach
        </select>
        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple options.</small>
    @else
        <select class="form-select"
                id="{{ $fieldId }}"
                name="{{ $inputName }}"
                @if($isUniqueChoices) data-acf-unique-select="1" @endif
                {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>
            @if(!empty($options['allow_null']) || empty($choices))
                <option value="">{{ $options['placeholder'] ?? '-- Select ' . ($field->label ?? '') . ' --' }}</option>
            @endif
            @foreach($choices as $cKey => $cLabel)
                <option value="{{ $cKey }}" {{ (string)$val === (string)$cKey ? 'selected' : '' }}>
                    {{ $cLabel }}
                </option>
            @endforeach
        </select>
    @endif

{{-- CHECKBOX --}}
@elseif($type === 'checkbox')
    @php
        $checkVal = is_array($val) ? $val : ($val ? (array)$val : []);
        $checkVal = array_map('trim', array_map('strval', $checkVal));
    @endphp
    <div class="d-flex flex-wrap gap-3 pt-1">
        @forelse($choices as $cKey => $cLabel)
            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       id="{{ $fieldId }}_{{ Str::slug($cKey, '_') }}"
                       name="{{ $inputName }}[]"
                       value="{{ $cKey }}"
                       {{ in_array((string)$cKey, $checkVal, true) ? 'checked' : '' }}>
                <label class="form-check-label small" for="{{ $fieldId }}_{{ Str::slug($cKey, '_') }}">
                    {{ $cLabel }}
                </label>
            </div>
        @empty
            <span class="text-muted small fst-italic">No choices configured.</span>
        @endforelse
    </div>

{{-- RADIO --}}
@elseif($type === 'radio')
    <div class="d-flex flex-wrap gap-3 pt-1">
        @forelse($choices as $cKey => $cLabel)
            <div class="form-check">
                <input class="form-check-input"
                       type="radio"
                       id="{{ $fieldId }}_{{ Str::slug($cKey, '_') }}"
                       name="{{ $inputName }}"
                       value="{{ $cKey }}"
                       {{ (string)$val === (string)$cKey ? 'checked' : '' }}
                       {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>
                <label class="form-check-label small" for="{{ $fieldId }}_{{ Str::slug($cKey, '_') }}">
                    {{ $cLabel }}
                </label>
            </div>
        @empty
            <span class="text-muted small fst-italic">No choices configured.</span>
        @endforelse
    </div>

{{-- BUTTON GROUP --}}
@elseif($type === 'button_group')
    <div class="btn-group acf-button-group" role="group" aria-label="{{ $field->label ?? '' }}">
        @forelse($choices as $cKey => $cLabel)
            <input type="radio"
                   class="btn-check"
                   name="{{ $inputName }}"
                   id="{{ $fieldId }}_btn_{{ Str::slug($cKey, '_') }}"
                   value="{{ $cKey }}"
                   autocomplete="off"
                   {{ (string)$val === (string)$cKey ? 'checked' : '' }}>
            <label class="btn btn-outline-secondary btn-sm px-3" for="{{ $fieldId }}_btn_{{ Str::slug($cKey, '_') }}">
                {{ $cLabel }}
            </label>
        @empty
            <span class="text-muted small fst-italic">No choices configured.</span>
        @endforelse
    </div>

{{-- BOOLEAN --}}
@elseif($type === 'boolean')
    <input type="hidden" name="{{ $inputName }}" value="0">
    <div class="form-check form-switch mt-1">
        <input class="form-check-input"
               type="checkbox"
               role="switch"
               id="{{ $fieldId }}"
               name="{{ $inputName }}"
               value="1"
               {{ !empty($val) ? 'checked' : '' }}>
        <label class="form-check-label small fw-semibold" for="{{ $fieldId }}">
            {{ $options['message'] ?? 'Enable / Active' }}
        </label>
    </div>

{{-- 3. MEDIA & CONTENT FIELDS --}}

{{-- IMAGE --}}
@elseif($type === 'image')
    @include('admin.partials.image-field', [
        'fieldName' => $inputName,
        'fieldId' => $fieldId,
        'fieldValue' => $val,
        'fieldLabel' => $field->label ?? 'Image'
    ])

{{-- FILE --}}
@elseif($type === 'file')
    @php
        $hasFile = filled($val);
        $fileName = $hasFile ? basename($val) : '';
    @endphp
    <div class="acf-file-field" id="{{ $fieldId }}_container">
        <input type="hidden" name="{{ $inputName }}" id="{{ $fieldId }}" value="{{ $val }}" data-file-input>
        <div class="acf-file-selected p-2.5 border rounded-3 bg-white d-flex align-items-center justify-content-between {{ $hasFile ? '' : 'd-none' }}" data-file-filled>
            <div class="d-flex align-items-center gap-2 overflow-hidden text-truncate">
                <span class="badge bg-primary-subtle text-primary p-2 rounded">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </span>
                <div class="text-truncate">
                    <span class="fw-semibold small d-block text-truncate font-monospace" data-file-name>{{ $fileName }}</span>
                    <a href="{{ $hasFile ? asset($val) : '#' }}" target="_blank" class="small text-brand text-decoration-none" data-file-link>View / Download file ↗</a>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1 ms-2">
                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" onclick="acfOpenFilePicker('{{ $fieldId }}')">
                    Change
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="acfRemoveFile('{{ $fieldId }}')" title="Remove file">
                    &times;
                </button>
            </div>
        </div>

        <div class="acf-file-empty {{ $hasFile ? 'd-none' : '' }}" data-file-empty>
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                </span>
                <input type="text" class="form-control" placeholder="Select file or paste URL/path" onchange="acfManualFileInput(this, '{{ $fieldId }}')" id="{{ $fieldId }}_manual_input">
                <button type="button" class="btn btn-outline-brand" onclick="acfOpenFilePicker('{{ $fieldId }}')">
                    Browse Media
                </button>
            </div>
        </div>
    </div>

{{-- GALLERY --}}
@elseif($type === 'gallery')
    @php
        $galleryImages = is_array($val) ? $val : ($val ? (array)$val : []);
    @endphp
    <div class="acf-gallery-wrapper" id="{{ $fieldId }}_gallery" data-gallery-name="{{ $inputName }}">
        <div class="d-flex flex-wrap gap-2 mb-2 acf-gallery-grid" id="{{ $fieldId }}_grid">
            @foreach($galleryImages as $imgPath)
                @if(filled($imgPath))
                    <div class="acf-gallery-item position-relative border rounded-2 overflow-hidden shadow-xs bg-light"
                         draggable="true"
                         style="width: 86px; height: 86px; cursor: move;"
                         data-path="{{ $imgPath }}">
                        <img src="{{ asset($imgPath) }}" alt="Gallery thumbnail" class="w-100 h-100 object-fit-cover">
                        <input type="hidden" name="{{ $inputName }}[]" value="{{ $imgPath }}">
                        <button type="button"
                                class="btn btn-danger position-absolute top-0 end-0 p-0 rounded-circle d-flex align-items-center justify-content-center m-1 shadow-sm"
                                style="width: 18px; height: 18px; font-size: 12px; line-height: 1;"
                                onclick="this.closest('.acf-gallery-item').remove()"
                                title="Remove image">&times;</button>
                        <span class="position-absolute bottom-0 start-0 bg-dark bg-opacity-75 text-white px-1 font-monospace" style="font-size: 0.6rem;">⠿</span>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button"
                    class="btn btn-sm btn-outline-brand d-inline-flex align-items-center gap-1.5"
                    onclick="acfAddGalleryImages('{{ $fieldId }}')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                <span>Add Images</span>
            </button>
            <span class="text-muted small" style="font-size: 0.72rem;">Drag thumbnails to reorder</span>
        </div>
        <input type="hidden" id="{{ $fieldId }}_trigger" class="acf-gallery-picker-trigger" onchange="acfHandleGalleryImagePicked(this, '{{ $fieldId }}')">
    </div>

{{-- WYSIWYG --}}
@elseif($type === 'wysiwyg')
    @include('admin.partials.classic-editor', [
        'editorName' => $inputName,
        'editorId' => $fieldId,
        'editorValue' => $val,
        'hideEditorLabel' => true,
        'editorRequired' => (bool) ($field->required ?? false),
        'editorRows' => $options['rows'] ?? 8,
    ])

{{-- OEMBED --}}
@elseif($type === 'oembed')
    <div class="acf-oembed-wrapper">
        <div class="input-group">
            <span class="input-group-text bg-white">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </span>
            <input type="url"
                   class="form-control acf-oembed-input"
                   id="{{ $fieldId }}"
                   name="{{ $inputName }}"
                   value="{{ $val }}"
                   placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/..."
                   oninput="acfUpdateOembedPreview(this.value, '{{ $fieldId }}_preview')">
        </div>
        <div class="acf-oembed-preview-container mt-2" id="{{ $fieldId }}_preview">
            @php
                $embedUrl = '';
                if (filled($val)) {
                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', (string)$val, $m)) {
                        $embedUrl = 'https://www.youtube-nocookie.com/embed/' . $m[1];
                    } elseif (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', (string)$val, $m)) {
                        $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                    }
                }
            @endphp
            @if($embedUrl)
                <div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark shadow-xs" style="max-width: 480px;">
                    <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen loading="lazy"></iframe>
                </div>
            @else
                <div class="p-3 border border-dashed rounded text-center text-muted small bg-white" style="max-width: 480px;">
                    <span class="d-block mb-1">🎬 Video Preview</span>
                    <span style="font-size: 0.72rem;">Enter a valid YouTube or Vimeo URL above to see the video preview.</span>
                </div>
            @endif
        </div>
    </div>

{{-- 4. RELATIONAL FIELDS --}}

{{-- LINK --}}
@elseif($type === 'link')
    @php
        $linkVal = is_array($val) ? $val : (is_string($val) && str_starts_with(trim((string)$val), '{') ? json_decode($val, true) : ['title' => '', 'url' => '', 'target' => '']);
    @endphp
    <div class="acf-link-wrapper p-3 border rounded-3 bg-white" data-link-field-id="{{ $fieldId }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-semibold text-muted">Link Destination &amp; Label</span>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="acfOpenLinkModal('{{ $fieldId }}')">
                Select Link
            </button>
        </div>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_title">Button text</label>
                <input type="text"
                       class="form-control form-control-sm"
                       id="{{ $fieldId }}_title"
                       name="{{ $inputName }}[title]"
                       value="{{ $linkVal['title'] ?? '' }}"
                       placeholder="e.g. Learn More, Contact Us">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_url">Destination URL</label>
                <input type="text"
                       class="form-control form-control-sm"
                       id="{{ $fieldId }}_url"
                       name="{{ $inputName }}[url]"
                       value="{{ $linkVal['url'] ?? '' }}"
                       placeholder="https://..., /about, #contact">
            </div>
            <div class="col-12">
                <div class="form-check mt-1">
                    <input type="hidden" name="{{ $inputName }}[target]" value="_self">
                    <input class="form-check-input"
                           type="checkbox"
                           id="{{ $fieldId }}_target"
                           name="{{ $inputName }}[target]"
                           value="_blank"
                           {{ ($linkVal['target'] ?? '') === '_blank' ? 'checked' : '' }}>
                    <label class="form-check-label small" for="{{ $fieldId }}_target">
                        Open in new tab (<code>target="_blank"</code>)
                    </label>
                </div>
            </div>
        </div>
    </div>

{{-- PAGE LINK --}}
@elseif($type === 'page_link')
    @php
        $cmsPages = \App\Models\Page::withoutTrashed()->orderBy('title')->get(['id', 'title', 'slug']);
        $cmsServices = \App\Models\Service::withoutTrashed()->orderBy('title')->get(['id', 'title', 'slug']);
    @endphp
    <select class="form-select"
            id="{{ $fieldId }}"
            name="{{ $inputName }}"
            {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>
        <option value="">-- Select a CMS Page or Service --</option>
        <optgroup label="CMS Pages">
            @foreach($cmsPages as $cp)
                @php
                    $pageUrl = $cp->slug === 'home' ? '/' : '/' . $cp->slug;
                @endphp
                <option value="{{ $pageUrl }}" {{ (string)$val === (string)$pageUrl || (string)$val === (string)$cp->slug ? 'selected' : '' }}>
                    {{ $cp->title }} ({{ $pageUrl }})
                </option>
            @endforeach
        </optgroup>
        <optgroup label="Services">
            @foreach($cmsServices as $cs)
                @php
                    $svcUrl = '/services/' . $cs->slug;
                @endphp
                <option value="{{ $svcUrl }}" {{ (string)$val === (string)$svcUrl || (string)$val === (string)$cs->slug ? 'selected' : '' }}>
                    {{ $cs->title }} ({{ $svcUrl }})
                </option>
            @endforeach
        </optgroup>
    </select>

{{-- 5. ADVANCED FIELDS --}}

{{-- GOOGLE MAP --}}
@elseif($type === 'google_map')
    @php
        $mapVal = is_array($val) ? $val : (is_string($val) && str_starts_with(trim((string)$val), '{') ? json_decode($val, true) : []);
    @endphp
    <div class="acf-map-wrapper p-3 border rounded-3 bg-white">
        <div class="row g-2">
            <div class="col-12">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_addr">Address / Location</label>
                <input type="text"
                       class="form-control form-control-sm"
                       id="{{ $fieldId }}_addr"
                       name="{{ $inputName }}[address]"
                       value="{{ $mapVal['address'] ?? '' }}"
                       placeholder="e.g. 123 Collins St, Melbourne VIC 3000">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_lat">Latitude</label>
                <input type="number"
                       step="any"
                       class="form-control form-control-sm font-monospace"
                       id="{{ $fieldId }}_lat"
                       name="{{ $inputName }}[lat]"
                       value="{{ $mapVal['lat'] ?? '' }}"
                       placeholder="-37.8136">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_lng">Longitude</label>
                <input type="number"
                       step="any"
                       class="form-control form-control-sm font-monospace"
                       id="{{ $fieldId }}_lng"
                       name="{{ $inputName }}[lng]"
                       value="{{ $mapVal['lng'] ?? '' }}"
                       placeholder="144.9631">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary" for="{{ $fieldId }}_zoom">Zoom (1-21)</label>
                <input type="number"
                       min="1"
                       max="21"
                       class="form-control form-control-sm"
                       id="{{ $fieldId }}_zoom"
                       name="{{ $inputName }}[zoom]"
                       value="{{ $mapVal['zoom'] ?? 14 }}"
                       placeholder="14">
            </div>
        </div>
        @if(!empty($mapVal['lat']) && !empty($mapVal['lng']))
            <div class="mt-2 text-end">
                <a href="https://www.google.com/maps?q={{ $mapVal['lat'] }},{{ $mapVal['lng'] }}" target="_blank" class="btn btn-sm btn-link py-0 text-decoration-none">
                    Open coordinates in Google Maps ↗
                </a>
            </div>
        @endif
    </div>

{{-- DATE PICKER --}}
@elseif($type === 'date_picker')
    <input type="date"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- TIME PICKER --}}
@elseif($type === 'time_picker')
    <input type="time"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $val }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- DATE TIME PICKER --}}
@elseif($type === 'date_time_picker')
    @php
        $dtFormatted = '';
        if (filled($val)) {
            $timestamp = strtotime((string)$val);
            $dtFormatted = $timestamp ? date('Y-m-d\TH:i', $timestamp) : $val;
        }
    @endphp
    <input type="datetime-local"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ $dtFormatted }}"
           {{ ($field->required ?? false) && empty($isSubfield) ? 'required' : '' }}>

{{-- COLOR PICKER --}}
@elseif($type === 'color_picker')
    @php
        $colorVal = filled($val) ? (string)$val : ($field->default_value ?: '#143e38');
    @endphp
    <div class="input-group" style="max-width: 220px;">
        <input type="color"
               class="form-control form-control-color"
               id="{{ $fieldId }}_swatch"
               value="{{ $colorVal }}"
               title="Choose color"
               oninput="document.getElementById('{{ $fieldId }}').value = this.value">
        <input type="text"
               class="form-control font-monospace text-uppercase"
               id="{{ $fieldId }}"
               name="{{ $inputName }}"
               value="{{ $colorVal }}"
               maxlength="7"
               placeholder="#000000"
               oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)) document.getElementById('{{ $fieldId }}_swatch').value = this.value">
    </div>

{{-- 6. MODULAR FIELDS --}}

{{-- GROUP --}}
@elseif($type === 'group')
    @php
        $groupVal = is_array($val) ? $val : (is_string($val) && str_starts_with(trim((string)$val), '{') ? json_decode($val, true) : []);
        $groupVal = is_array($groupVal) ? $groupVal : [];
        $subfields = $field->subFields ?? collect([]);
        $hasGroupTabs = $subfields->contains('type', 'tab');
        $groupTabSections = [];
        $currentGroupTab = 'General';

        if ($hasGroupTabs) {
            foreach ($subfields as $sf) {
                if (($sf->type ?? '') === 'tab') {
                    $currentGroupTab = $sf->label ?: 'Tab';
                    if (!isset($groupTabSections[$currentGroupTab])) {
                        $groupTabSections[$currentGroupTab] = [];
                    }
                } else {
                    $groupTabSections[$currentGroupTab][] = $sf;
                }
            }
        }
    @endphp
    <div class="acf-group-container p-3 border rounded-3 bg-white">
        @if($subfields->isNotEmpty())
            @if($hasGroupTabs)
                <ul class="nav nav-tabs acf-nav-tabs acf-group-tabs mb-3" id="acf_group_tabs_{{ $fieldId }}" role="tablist">
                    @foreach($groupTabSections as $tabLabel => $tabFields)
                        @php $tabSlug = Str::slug($tabLabel . '_' . $loop->index, '_'); @endphp
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $loop->first ? 'active' : '' }} fw-semibold small"
                                    id="tab_btn_{{ $fieldId }}_{{ $tabSlug }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab_pane_{{ $fieldId }}_{{ $tabSlug }}"
                                    type="button"
                                    role="tab"
                                    aria-controls="tab_pane_{{ $fieldId }}_{{ $tabSlug }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $tabLabel }}
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content" id="acf_group_tab_content_{{ $fieldId }}">
                    @foreach($groupTabSections as $tabLabel => $tabFields)
                        @php $tabSlug = Str::slug($tabLabel . '_' . $loop->index, '_'); @endphp
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                             id="tab_pane_{{ $fieldId }}_{{ $tabSlug }}"
                             role="tabpanel"
                             aria-labelledby="tab_btn_{{ $fieldId }}_{{ $tabSlug }}">
                            <div class="row g-3">
                                @foreach($tabFields as $sub)
                                    @php
                                        $subVal = $groupVal[$sub->name] ?? $sub->default_value;
                                        $subWrapper = $sub->options['wrapper'] ?? [];
                                        $subWidth = !empty($subWrapper['width']) ? (int) $subWrapper['width'] : null;
                                    @endphp
                                    <div class="col-12 {{ $subWidth ? '' : 'col-md-6' }}" @if($subWidth) style="flex: 0 0 auto; width: {{ $subWidth }}%;" @endif>
                                        <div class="p-2 border rounded-2 bg-body-tertiary">
                                            <label class="form-label small fw-bold text-secondary mb-1" for="{{ $fieldId }}_{{ $sub->name }}">
                                                {{ $sub->label }} @if($sub->required)<span class="text-danger">*</span>@endif
                                            </label>
                                            @if($sub->instructions)
                                                <div class="small text-muted mb-1 fst-italic">{{ $sub->instructions }}</div>
                                            @endif
                                            @include('admin.acf.field-control', [
                                                'field' => $sub,
                                                'inputName' => $inputName . '[' . $sub->name . ']',
                                                'fieldId' => $fieldId . '_' . $sub->name,
                                                'val' => $subVal,
                                                'isSubfield' => true,
                                            ])
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row g-3">
                    @foreach($subfields as $sub)
                        @php
                            $subVal = $groupVal[$sub->name] ?? $sub->default_value;
                            $subWrapper = $sub->options['wrapper'] ?? [];
                            $subWidth = !empty($subWrapper['width']) ? (int) $subWrapper['width'] : null;
                        @endphp
                        <div class="col-12 {{ $subWidth ? '' : 'col-md-6' }}" @if($subWidth) style="flex: 0 0 auto; width: {{ $subWidth }}%;" @endif>
                            <div class="p-2 border rounded-2 bg-body-tertiary">
                                <label class="form-label small fw-bold text-secondary mb-1" for="{{ $fieldId }}_{{ $sub->name }}">
                                    {{ $sub->label }} @if($sub->required)<span class="text-danger">*</span>@endif
                                </label>
                                @if($sub->instructions)
                                    <div class="small text-muted mb-1 fst-italic">{{ $sub->instructions }}</div>
                                @endif
                                @include('admin.acf.field-control', [
                                    'field' => $sub,
                                    'inputName' => $inputName . '[' . $sub->name . ']',
                                    'fieldId' => $fieldId . '_' . $sub->name,
                                    'val' => $subVal,
                                    'isSubfield' => true,
                                ])
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <p class="text-muted small mb-0 fst-italic">No sub-fields defined in this Group.</p>
        @endif
    </div>

{{-- REPEATER --}}
@elseif($type === 'repeater')
    @php
        $repeaterRows = is_array($val) ? $val : [];
        $subfields = $field->subFields ?? collect([]);
    @endphp
    <div class="acf-repeater-wrapper" id="repeater_{{ $field->name }}" data-repeater="{{ $field->name }}">
        <div class="table-responsive border rounded-3 bg-white mb-2 shadow-xs">
            <table class="table table-bordered table-sm align-middle mb-0" id="repeater_table_{{ $field->name }}">
                <thead class="table-light">
                    <tr>
                        <th style="width: 44px;" class="text-center">#</th>
                        @foreach($subfields as $sub)
                            <th>
                                <span class="small fw-bold text-uppercase text-secondary">{{ $sub->label }}</span>
                                @if($sub->required) <span class="text-danger">*</span> @endif
                            </th>
                        @endforeach
                        <th style="width: 48px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="repeater_tbody_{{ $field->name }}">
                    @forelse($repeaterRows as $rowIndex => $rowData)
                        <tr data-row="{{ $rowIndex }}">
                            <td class="text-center text-muted fw-bold row-num bg-light acf-repeater-drag-handle" title="Drag to reorder">
                                <span class="acf-repeater-grip" aria-hidden="true">&#8942;&#8942;</span>
                                <span class="row-num-val">{{ $rowIndex + 1 }}</span>
                            </td>
                            @foreach($subfields as $sub)
                                @php
                                    $subVal = $rowData[$sub->name] ?? $sub->default_value;
                                    $subInputName = "{$inputName}[{$rowIndex}][{$sub->name}]";
                                    $subFieldId = "acf_{$field->name}_{$rowIndex}_{$sub->name}";
                                @endphp
                                <td class="p-2">
                                    @include('admin.acf.field-control', [
                                        'field' => $sub,
                                        'inputName' => $subInputName,
                                        'fieldId' => $subFieldId,
                                        'val' => $subVal,
                                        'isSubfield' => true,
                                    ])
                                </td>
                            @endforeach
                            <td class="text-center">
                                <div class="d-inline-flex flex-column align-items-center justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-success acf-repeater-action-btn" onclick="acfInsertRepeaterRowBefore(this, '{{ $field->name }}')" title="Add row before" aria-label="Add row before">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger acf-repeater-action-btn" onclick="acfHintDoubleClickRemove(this)" ondblclick="acfRemoveRepeaterRow(this)" title="Double-click to remove row" aria-label="Double-click to remove row">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-placeholder">
                            <td colspan="{{ count($subfields) + 2 }}" class="text-center text-muted small py-3 fst-italic">
                                No rows added yet. Click "+ Add Row" below.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-outline-brand acf-repeater-add-btn d-inline-flex align-items-center gap-1" onclick="acfAddRepeaterRow('{{ $field->name }}')">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                <span>Add Row</span>
            </button>
        </div>

        <template id="tpl_{{ $field->name }}">
            <tr data-row="__INDEX__">
                <td class="text-center text-muted fw-bold row-num bg-light acf-repeater-drag-handle" title="Drag to reorder">
                    <span class="acf-repeater-grip" aria-hidden="true">&#8942;&#8942;</span>
                    <span class="row-num-val">__NUM__</span>
                </td>
                @foreach($subfields as $sub)
                    <td class="p-2">
                        @include('admin.acf.field-control', [
                            'field' => $sub,
                            'inputName' => "{$inputName}[__INDEX__][{$sub->name}]",
                            'fieldId' => "acf_{$field->name}___INDEX___{$sub->name}",
                            'val' => $sub->default_value,
                            'isSubfield' => true,
                        ])
                    </td>
                @endforeach
                <td class="text-center">
                    <div class="d-inline-flex flex-column align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-success acf-repeater-action-btn" onclick="acfInsertRepeaterRowBefore(this, '{{ $field->name }}')" title="Add row before" aria-label="Add row before">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger acf-repeater-action-btn" onclick="acfHintDoubleClickRemove(this)" ondblclick="acfRemoveRepeaterRow(this)" title="Double-click to remove row" aria-label="Double-click to remove row">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </td>
            </tr>
        </template>
    </div>

{{-- FLEXIBLE CONTENT --}}
@elseif($type === 'flexible_content')
    @php
        $layouts = $options['layouts'] ?? [];
        if (empty($layouts) && isset($field->subFields) && $field->subFields->isNotEmpty()) {
            $layouts = [
                'standard_block' => [
                    'name' => 'standard_block',
                    'label' => 'Content Block',
                    'sub_fields' => $field->subFields,
                ]
            ];
        }
        $fcRows = is_array($val) ? $val : [];
    @endphp
    <div class="acf-flexible-wrapper" id="flexible_{{ $field->name }}" data-flexible="{{ $field->name }}">
        <div class="fc-blocks-container mb-3" id="fc_container_{{ $field->name }}">
            @forelse($fcRows as $rowIndex => $rowData)
                @php
                    $layoutKey = $rowData['acf_fc_layout'] ?? array_key_first($layouts) ?? 'standard_block';
                    $layoutDef = $layouts[$layoutKey] ?? ($layouts[array_key_first($layouts)] ?? null);
                    $layoutLabel = $layoutDef['label'] ?? ucfirst(str_replace('_', ' ', $layoutKey));
                    $layoutSubfields = $layoutDef['sub_fields'] ?? [];
                @endphp
                <div class="fc-block-row apex-card border rounded-3 mb-3 shadow-xs bg-white" data-row="{{ $rowIndex }}">
                    <div class="apex-card-header d-flex align-items-center justify-content-between p-2.5 bg-light border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted font-monospace" style="cursor: grab;">⠿</span>
                            <span class="badge bg-brand-subtle text-brand fw-bold px-2 py-1">{{ $layoutLabel }}</span>
                            <span class="text-muted small fc-block-num">#{{ $rowIndex + 1 }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none me-2" onclick="acfToggleFlexibleBlock(this)" title="Toggle collapse">
                                <svg class="fc-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="transition: transform 0.2s;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger p-0 d-flex align-items-center justify-content-center rounded-circle" style="width: 22px; height: 22px; line-height: 1;" onclick="acfRemoveFlexibleLayout(this)" title="Remove layout block">
                                &times;
                            </button>
                        </div>
                    </div>
                    <div class="fc-block-body p-3">
                        <input type="hidden" name="{{ $inputName }}[{{ $rowIndex }}][acf_fc_layout]" value="{{ $layoutKey }}">
                        <div class="row g-3">
                            @foreach($layoutSubfields as $sub)
                                @php
                                    $subObj = is_array($sub) ? (object)$sub : $sub;
                                    $subVal = $rowData[$subObj->name] ?? ($subObj->default_value ?? null);
                                    $subInputName = "{$inputName}[{$rowIndex}][{$subObj->name}]";
                                    $subFieldId = "acf_{$field->name}_{$rowIndex}_{$subObj->name}";
                                @endphp
                                <div class="col-12 {{ in_array($subObj->type ?? 'text', ['text', 'number', 'select', 'boolean', 'link']) ? 'col-md-6' : 'col-md-12' }}">
                                    <label class="form-label small fw-bold text-secondary text-uppercase mb-1" for="{{ $subFieldId }}">
                                        {{ $subObj->label }}
                                        @if(!empty($subObj->required)) <span class="text-danger">*</span> @endif
                                    </label>
                                    @include('admin.acf.field-control', [
                                        'field' => $subObj,
                                        'inputName' => $subInputName,
                                        'fieldId' => $subFieldId,
                                        'val' => $subVal,
                                        'isSubfield' => true,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="fc-empty-placeholder p-4 border border-dashed rounded-3 text-center text-muted small bg-white mb-3">
                    No content blocks added yet. Click "+ Add Layout" below to choose a block type.
                </div>
            @endforelse
        </div>

        {{-- Add Layout Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-brand dropdown-toggle d-inline-flex align-items-center gap-1.5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                <span>Add Layout</span>
            </button>
            <ul class="dropdown-menu shadow-sm">
                @forelse($layouts as $lKey => $lDef)
                    @php $lLabel = $lDef['label'] ?? ucfirst(str_replace('_', ' ', $lKey)); @endphp
                    <li>
                        <button type="button" class="dropdown-item small" onclick="acfAddFlexibleLayout('{{ $field->name }}', '{{ $lKey }}')">
                            + {{ $lLabel }}
                        </button>
                    </li>
                @empty
                    <li><span class="dropdown-item-text text-muted small fst-italic">No layouts configured.</span></li>
                @endforelse
            </ul>
        </div>

        {{-- Templates for each layout --}}
        @foreach($layouts as $lKey => $lDef)
            @php
                $lLabel = $lDef['label'] ?? ucfirst(str_replace('_', ' ', $lKey));
                $lSubfields = $lDef['sub_fields'] ?? [];
            @endphp
            <template id="fc_tpl_{{ $field->name }}_{{ $lKey }}">
                <div class="fc-block-row apex-card border rounded-3 mb-3 shadow-xs bg-white" data-row="__INDEX__">
                    <div class="apex-card-header d-flex align-items-center justify-content-between p-2.5 bg-light border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted font-monospace" style="cursor: grab;">⠿</span>
                            <span class="badge bg-brand-subtle text-brand fw-bold px-2 py-1">{{ $lLabel }}</span>
                            <span class="text-muted small fc-block-num">#__NUM__</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-link text-secondary p-0 text-decoration-none me-2" onclick="acfToggleFlexibleBlock(this)" title="Toggle collapse">
                                <svg class="fc-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="transition: transform 0.2s;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger p-0 d-flex align-items-center justify-content-center rounded-circle" style="width: 22px; height: 22px; line-height: 1;" onclick="acfRemoveFlexibleLayout(this)" title="Remove layout block">
                                &times;
                            </button>
                        </div>
                    </div>
                    <div class="fc-block-body p-3">
                        <input type="hidden" name="{{ $inputName }}[__INDEX__][acf_fc_layout]" value="{{ $lKey }}">
                        <div class="row g-3">
                            @foreach($lSubfields as $sub)
                                @php
                                    $subObj = is_array($sub) ? (object)$sub : $sub;
                                    $subInputName = "{$inputName}[__INDEX__][{$subObj->name}]";
                                    $subFieldId = "acf_{$field->name}___INDEX___{$subObj->name}";
                                @endphp
                                <div class="col-12 {{ in_array($subObj->type ?? 'text', ['text', 'number', 'select', 'boolean', 'link']) ? 'col-md-6' : 'col-md-12' }}">
                                    <label class="form-label small fw-bold text-secondary text-uppercase mb-1" for="{{ $subFieldId }}">
                                        {{ $subObj->label }}
                                        @if(!empty($subObj->required)) <span class="text-danger">*</span> @endif
                                    </label>
                                    @include('admin.acf.field-control', [
                                        'field' => $subObj,
                                        'inputName' => $subInputName,
                                        'fieldId' => $subFieldId,
                                        'val' => $subObj->default_value ?? null,
                                        'isSubfield' => true,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </template>
        @endforeach
    </div>

{{-- FALLBACK / DEFAULT --}}
@else
    <input type="text"
           class="form-control"
           id="{{ $fieldId }}"
           name="{{ $inputName }}"
           value="{{ is_array($val) ? json_encode($val) : $val }}">
@endif
