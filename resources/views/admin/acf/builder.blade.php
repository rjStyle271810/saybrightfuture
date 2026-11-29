@php
    $isEdit = isset($fieldGroup) && $fieldGroup->exists;
    $formAction = $isEdit ? route('admin.acf.update', $fieldGroup) : route('admin.acf.store');

    $fieldTypes = [
        'Basic' => [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'number' => 'Number',
            'range' => 'Range',
            'email' => 'Email',
            'url' => 'URL',
            'password' => 'Password',
        ],
        'Choice' => [
            'select' => 'Select',
            'checkbox' => 'Checkbox',
            'radio' => 'Radio Button',
            'button_group' => 'Button Group',
            'boolean' => 'True / False',
        ],
        'Content & Media' => [
            'image' => 'Image',
            'file' => 'File',
            'gallery' => 'Gallery',
            'wysiwyg' => 'Wysiwyg Editor',
            'oembed' => 'oEmbed',
        ],
        'Relational' => [
            'link' => 'Link',
            'page_link' => 'Page Link',
        ],
        'Advanced & Pickers' => [
            'google_map' => 'Google Map',
            'date_picker' => 'Date Picker',
            'time_picker' => 'Time Picker',
            'date_time_picker' => 'Date Time Picker',
            'color_picker' => 'Color Picker',
        ],
        'Layout' => [
            'message' => 'Message',
            'accordion' => 'Accordion',
            'tab' => 'Tab',
            'group' => 'Group',
        ],
        'Modular' => [
            'repeater' => 'Repeater',
            'flexible_content' => 'Flexible Content',
        ],
    ];

    $existingFieldsData = [];
    if ($isEdit && $fieldGroup->fields) {
        $mapField = function ($f) use (&$mapField) {
            $opts = is_array($f->options) ? $f->options : [];
            $subs = [];
            if ($f->subFields && $f->subFields->isNotEmpty()) {
                foreach ($f->subFields as $sf) {
                    $subs[] = $mapField($sf);
                }
            }
            return [
                'id' => $f->id,
                'key' => $f->key,
                'label' => $f->label,
                'name' => $f->name,
                'type' => $f->type,
                'instructions' => $f->instructions ?? '',
                'required' => (bool) $f->required,
                'default_value' => $f->default_value ?? '',
                'options' => $opts,
                'sub_fields' => $subs,
            ];
        };
        foreach ($fieldGroup->fields as $f) {
            $existingFieldsData[] = $mapField($f);
        }
    }

    $existingRules = ($isEdit && !empty($fieldGroup->location_rules))
        ? $fieldGroup->location_rules
        : [[['param' => 'page', 'operator' => '==', 'value' => $pages->first()->slug ?? 'home']]];
@endphp

<form method="POST" action="{{ $formAction }}" id="acfGroupForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- Top WordPress-ACF Header Bar (Appearance Theme Styled) --}}
    <div class="apex-card mb-4">
        <div class="apex-card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width: 260px;">
                <span class="fw-bold text-secondary small text-uppercase text-nowrap">{{ $isEdit ? 'Edit Field Group' : 'Add Field Group' }}</span>
                <input type="text"
                       class="form-control fw-bold"
                       style="height: 44px; font-size: 1rem;"
                       id="title"
                       name="title"
                       placeholder="Field Group Title (e.g. Home Page Section)"
                       value="{{ old('title', $isEdit ? $fieldGroup->title : '') }}"
                       required>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.acf.index') }}" class="btn btn-light border d-inline-flex align-items-center px-3" style="height: 44px;">Back to List</a>
                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center px-3" style="height: 44px;" onclick="acfAddField()">+ Add Field</button>
                <button type="submit" class="btn btn-brand d-inline-flex align-items-center px-4" style="height: 44px;">Save Changes</button>
            </div>
        </div>
    </div>

    {{-- Fields Section --}}
    <div class="apex-card mb-4">
        <div class="apex-card-header d-flex justify-content-between align-items-center">
            <h6 class="fw-bold m-0">Fields</h6>
            <span class="text-muted small">Click any field row to configure General, Validation, Presentation, and Conditional Logic</span>
        </div>

        {{-- Table Column Header --}}
        <div class="acf-wp-table-header d-none d-md-grid px-3 py-2 bg-light border-bottom small fw-bold text-secondary">
            <div>#</div>
            <div>Label</div>
            <div>Name</div>
            <div>Type</div>
        </div>

        <div id="acfFieldsList" class="divide-y">
            {{-- Rendered dynamically via JS from initialFieldsData --}}
        </div>

        <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center">
            <span class="text-muted small">Drag or reorder fields; use <strong>Tab</strong> fields to create horizontal tabs on edit screens.</span>
            <button type="button" class="btn btn-sm btn-brand" onclick="acfAddField()">+ Add Field</button>
        </div>
    </div>

    {{-- Settings Card (WordPress ACF 3-Tab Bottom Card: Location Rules | Presentation | Group Settings) --}}
    <div class="apex-card mb-4">
        <div class="apex-card-header pb-0 border-bottom-0">
            <h6 class="fw-bold mb-3">Settings</h6>
            <ul class="nav nav-tabs acf-settings-tabs border-bottom" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#acfSettingsLocation" type="button" role="tab">Location Rules</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#acfSettingsPresentation" type="button" role="tab">Presentation</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#acfSettingsGroup" type="button" role="tab">Group Settings</button>
                </li>
            </ul>
        </div>
        <div class="apex-card-body p-4">
            <div class="tab-content">
                {{-- Tab 1: Location Rules (&& and || Operator Groups) --}}
                <div class="tab-pane fade show active" id="acfSettingsLocation" role="tabpanel">
                    <p class="small fw-semibold text-secondary mb-3">Show this field group if</p>
                    <div id="acfLocationGroupsContainer"></div>
                    <div class="mt-2">
                        <span class="d-block small text-muted mb-2">or</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="acfAddLocationGroup()">Add rule group</button>
                    </div>
                </div>

                {{-- Tab 2: Presentation --}}
                <div class="tab-pane fade" id="acfSettingsPresentation" role="tabpanel">
                    <div class="row g-3" style="max-width: 600px;">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Position</label>
                            <select name="position" class="form-select form-select-sm">
                                <option value="normal" {{ ($isEdit ? $fieldGroup->position : 'normal') === 'normal' ? 'selected' : '' }}>Normal (after content)</option>
                                <option value="side" {{ ($isEdit ? $fieldGroup->position : 'normal') === 'side' ? 'selected' : '' }}>Side (sidebar)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Style</label>
                            <select name="style" class="form-select form-select-sm">
                                <option value="default" {{ ($isEdit ? $fieldGroup->style : 'default') === 'default' ? 'selected' : '' }}>Standard (Metabox)</option>
                                <option value="seamless" {{ ($isEdit ? $fieldGroup->style : 'default') === 'seamless' ? 'selected' : '' }}>Seamless (No metabox)</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Tab 3: Group Settings --}}
                <div class="tab-pane fade" id="acfSettingsGroup" role="tabpanel">
                    <div class="row g-3" style="max-width: 680px;">
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" id="acf_is_active" name="is_active" value="1" {{ (!$isEdit || $fieldGroup->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label small fw-bold" for="acf_is_active">Active</label>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Description</label>
                            <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Optional description shown in Field Groups list">{{ old('description', $isEdit ? $fieldGroup->description : '') }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Order No.</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ old('sort_order', $isEdit ? $fieldGroup->sort_order : 0) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Hidden Optgroup Template for Field Types --}}
<select id="acfFieldTypeTemplate" class="d-none" aria-hidden="true">
    @foreach($fieldTypes as $groupLabel => $types)
        <optgroup label="{!! $groupLabel !!}">
            @foreach($types as $typeKey => $typeTitle)
                <option value="{{ $typeKey }}">{{ $typeTitle }}</option>
            @endforeach
        </optgroup>
    @endforeach
</select>

{{-- Browse Field Types Modal --}}
<div class="modal fade" id="acfBrowseFieldsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Select Field Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                @foreach($fieldTypes as $catLabel => $types)
                    <div class="mb-4">
                        <h6 class="small fw-bold text-uppercase text-secondary mb-2">{{ $catLabel }}</h6>
                        <div class="row g-2">
                            @foreach($types as $tKey => $tLabel)
                                <div class="col-6 col-md-4">
                                    <button type="button"
                                            class="btn btn-sm btn-light border w-100 text-start py-2 px-3 d-flex align-items-center justify-content-between acf-browse-type-btn"
                                            onclick="acfSelectBrowsedType('{{ $tKey }}')">
                                        <span class="fw-semibold">{{ $tLabel }}</span>
                                        <code class="small text-muted">{{ $tKey }}</code>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Quick Add Options Page Modal (Triggered when selecting "Add New Options Page" in Location Rules) --}}
<div class="modal fade" id="acfQuickOptionsPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Options Page</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Options Page Title *</label>
                    <input type="text" id="quickOptTitle" class="form-control" placeholder="e.g. SEO Settings">
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold">Description</label>
                    <input type="text" id="quickOptDesc" class="form-control" placeholder="Optional description">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-brand" onclick="acfSaveQuickOptionsPage()">Create Options Page</button>
            </div>
        </div>
    </div>
</div>

@if($isEdit && isset($otherFieldGroups) && $otherFieldGroups->isNotEmpty())
{{-- Move Field to Another Field Group Modal --}}
<div class="modal fade" id="acfMoveFieldModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.acf.move-field', $fieldGroup) }}" class="modal-content border-0 shadow-lg">
            @csrf
            <input type="hidden" name="field_id" id="acfMoveFieldId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Move Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">Select the destination Field Group to move <strong id="acfMoveFieldLabel"></strong> into:</p>
                <select name="target_group_id" class="form-select" required>
                    @foreach($otherFieldGroups as $og)
                        <option value="{{ $og->id }}">{{ $og->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-brand">Move Field</button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
.acf-drag-handle {
    cursor: grab;
    padding: 4px 6px;
    border-radius: 4px;
    user-select: none;
}
.acf-drag-handle:active {
    cursor: grabbing;
}
.acf-wp-field-row.is-dragging {
    opacity: 0.45;
}
.acf-wp-field-row.acf-drop-above {
    border-top: 2px solid var(--brand-ink, #143e38);
}
.acf-wp-table-header {
    display: grid;
    grid-template-columns: 56px 1fr 220px 180px;
    gap: 12px;
    align-items: center;
}
.acf-wp-field-summary {
    display: grid;
    grid-template-columns: 56px 1fr 220px 180px;
    gap: 12px;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    border-bottom: 1px solid var(--bs-border-color, #e9ecef);
    transition: background-color 0.15s ease;
}
.acf-wp-field-summary:hover {
    background-color: rgba(var(--bs-primary-rgb, 20, 62, 56), 0.04);
}
.acf-wp-field-row.is-open > .acf-wp-field-summary {
    background-color: rgba(var(--bs-primary-rgb, 20, 62, 56), 0.07);
}
.acf-wp-field-drawer {
    padding: 20px;
    background: var(--bs-tertiary-bg, #f8f9fa);
    border-bottom: 1px solid var(--bs-border-color, #e9ecef);
}
.acf-wp-row-actions {
    font-size: 0.78rem;
    opacity: 0;
    transition: opacity 0.15s ease;
}
.acf-wp-field-summary:hover .acf-wp-row-actions,
.acf-wp-field-row.is-open > .acf-wp-field-summary .acf-wp-row-actions {
    opacity: 1;
}
.acf-wp-subfield-card {
    background: #fff;
    border: 1px solid var(--bs-border-color, #dee2e6);
    border-radius: 8px;
}
[data-bs-theme="dark"] .acf-wp-subfield-card {
    background: var(--bs-dark-bg-subtle, #1f2433);
}
.acf-location-group-box {
    background: var(--bs-tertiary-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #e9ecef);
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 8px;
}
@media (max-width: 767px) {
    .acf-wp-field-summary {
        grid-template-columns: 40px 1fr;
    }
}
</style>

<script>
const acfPagesData = @json($pages->map(fn($p) => ['slug' => $p->slug, 'title' => $p->title])->values());
let acfOptionsPagesData = @json($optionsPages->map(fn($o) => ['slug' => $o->slug, 'title' => $o->title])->values());
const acfFieldTypes = @json($fieldTypes);
const acfInitialFields = @json($existingFieldsData);
const acfInitialRules = @json($existingRules);
const acfHasOtherGroups = @json($isEdit && isset($otherFieldGroups) && $otherFieldGroups->isNotEmpty());

let acfFieldSeq = 0;
let acfRuleGroupSeq = 0;
let acfCondSeq = 0;
let acfBrowseTargetPath = null;
let acfQuickOptionSelectTarget = null;

function acfEsc(v) {
    if (v === null || v === undefined) return '';
    return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

function acfSlugify(str) {
    return String(str || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
}

function acfTypeLabel(typeKey) {
    for (const group of Object.values(acfFieldTypes)) {
        if (group[typeKey]) return group[typeKey];
    }
    return typeKey;
}

function acfTypeOptionsHtml(selectedType) {
    let html = '';
    for (const [grp, types] of Object.entries(acfFieldTypes)) {
        html += `<optgroup label="${acfEsc(grp)}">`;
        for (const [k, lbl] of Object.entries(types)) {
            html += `<option value="${acfEsc(k)}" ${k === selectedType ? 'selected' : ''}>${acfEsc(lbl)}</option>`;
        }
        html += `</optgroup>`;
    }
    return html;
}

function acfRenderFieldRow(fieldData = {}, namePrefix = 'fields', indexPath = null, depth = 0) {
    const seq = acfFieldSeq++;
    const idx = indexPath !== null ? indexPath : seq;
    const prefix = `${namePrefix}[${idx}]`;
    const type = fieldData.type || 'text';
    const label = fieldData.label || 'New Field';
    const name = fieldData.name || (type === 'tab' || type === 'message' ? '' : 'new_field_' + seq);
    const opts = fieldData.options || {};
    const wrapper = opts.wrapper || {};
    const condEnabled = !!opts.conditional_logic_enabled;
    const condRules = Array.isArray(opts.conditional_logic) && opts.conditional_logic.length
        ? opts.conditional_logic
        : [[{ field: '', operator: '!=empty', value: '' }]];
    const isNew = !fieldData.id && !fieldData.label;

    const subHtml = (type === 'group' || type === 'repeater')
        ? acfBuildSubfieldsSection(prefix, fieldData.sub_fields || [], depth + 1)
        : '';

    const typeSpecificHtml = acfBuildTypeSpecificGeneral(prefix, seq, type, fieldData, opts);

    return `
    <div class="acf-wp-field-row ${isNew ? 'is-open' : ''}" data-seq="${seq}" data-prefix="${acfEsc(prefix)}" data-depth="${depth}">
        ${fieldData.id ? `<input type="hidden" name="${prefix}[id]" value="${acfEsc(fieldData.id)}">` : ''}
        ${fieldData.key ? `<input type="hidden" name="${prefix}[key]" value="${acfEsc(fieldData.key)}">` : ''}

        <div class="acf-wp-field-summary" onclick="acfToggleFieldDrawer(${seq})">
            <div class="d-flex align-items-center gap-1 text-muted small">
                <span class="acf-drag-handle" title="Drag to reorder" onclick="event.stopPropagation()">☰</span>
                <span class="acf-row-num fw-bold">1</span>
            </div>
            <div>
                <div class="fw-bold text-brand acf-summary-label">${acfEsc(label)}</div>
                <div class="acf-wp-row-actions mt-1" onclick="event.stopPropagation()">
                    <button type="button" class="btn btn-link p-0 text-decoration-none small text-secondary" onclick="acfToggleFieldDrawer(${seq})">Edit</button>
                    <span class="text-muted mx-1">|</span>
                    <button type="button" class="btn btn-link p-0 text-decoration-none small text-secondary" onclick="acfDuplicateFieldRow(${seq})">Duplicate</button>
                    ${fieldData.id && acfHasOtherGroups ? `<span class="text-muted mx-1">|</span><button type="button" class="btn btn-link p-0 text-decoration-none small text-secondary" onclick="acfOpenMoveFieldModal(${fieldData.id}, '${acfEsc(label)}')">Move</button>` : ''}
                    <span class="text-muted mx-1">|</span>
                    <button type="button" class="btn btn-link p-0 text-decoration-none small text-danger" onclick="acfDeleteFieldRow(${seq})">Delete</button>
                </div>
            </div>
            <div><code class="small text-secondary acf-summary-name">${acfEsc(name)}</code></div>
            <div><span class="badge bg-light text-dark border fw-normal acf-summary-type">${acfEsc(acfTypeLabel(type))}</span></div>
        </div>

        <div class="acf-wp-field-drawer" id="acf_drawer_${seq}" style="display: ${isNew ? 'block' : 'none'};">
            {{-- 4 WordPress ACF Tabs --}}
            <ul class="nav nav-tabs mb-3 small" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab_gen_${seq}" type="button">General</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab_val_${seq}" type="button">Validation</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab_pres_${seq}" type="button">Presentation</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab_cond_${seq}" type="button">
                        Conditional Logic ${condEnabled ? '<span class="badge bg-brand ms-1">On</span>' : ''}
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- TAB 1: GENERAL --}}
                <div class="tab-pane fade show active" id="tab_gen_${seq}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Field Type</label>
                            <div class="input-group input-group-sm">
                                <select class="form-select acf-field-type-select" name="${prefix}[type]" onchange="acfOnFieldTypeChange(${seq}, '${acfEsc(prefix)}')">
                                    ${acfTypeOptionsHtml(type)}
                                </select>
                                <button type="button" class="btn btn-outline-secondary" onclick="acfOpenBrowseFields(${seq})">Browse Fields</button>
                            </div>
                        </div>
                        <div class="col-md-6"></div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Field Label *</label>
                            <input type="text" class="form-control form-control-sm acf-field-label-input" name="${prefix}[label]" value="${acfEsc(label)}" oninput="acfOnLabelInput(${seq}, ${isNew ? 'true' : 'false'})" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Field Name</label>
                            <input type="text" class="form-control form-control-sm font-monospace acf-field-name-input" name="${prefix}[name]" value="${acfEsc(name)}" oninput="acfSyncSummary(${seq})">
                            <div class="form-text small">Single word, no spaces. Underscores and dashes allowed.</div>
                        </div>

                        <div class="col-12 acf-type-specific-container" id="acf_type_spec_${seq}">
                            ${typeSpecificHtml}
                        </div>

                        <div class="col-12 acf-subfields-container" id="acf_subfields_${seq}">
                            ${subHtml}
                        </div>
                    </div>
                </div>

                {{-- TAB 2: VALIDATION --}}
                <div class="tab-pane fade" id="tab_val_${seq}">
                    <div class="form-check form-switch">
                        <input type="hidden" name="${prefix}[required]" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="req_${seq}" name="${prefix}[required]" value="1" ${fieldData.required ? 'checked' : ''}>
                        <label class="form-check-label small fw-bold" for="req_${seq}">Required</label>
                    </div>
                </div>

                {{-- TAB 3: PRESENTATION --}}
                <div class="tab-pane fade" id="tab_pres_${seq}">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Instructions</label>
                            <textarea class="form-control form-control-sm" name="${prefix}[instructions]" rows="2" placeholder="Instructions for authors. Shown when submitting data.">${acfEsc(fieldData.instructions || '')}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Wrapper Attributes</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">width</span>
                                        <input type="number" min="1" max="100" class="form-control" name="${prefix}[wrapper][width]" value="${acfEsc(wrapper.width || '')}" placeholder="50">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">class</span>
                                        <input type="text" class="form-control" name="${prefix}[wrapper][class]" value="${acfEsc(wrapper.class || '')}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">id</span>
                                        <input type="text" class="form-control" name="${prefix}[wrapper][id]" value="${acfEsc(wrapper.id || '')}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 4: CONDITIONAL LOGIC --}}
                <div class="tab-pane fade" id="tab_cond_${seq}">
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="${prefix}[conditional_logic_enabled]" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="cond_sw_${seq}" name="${prefix}[conditional_logic_enabled]" value="1" ${condEnabled ? 'checked' : ''} onchange="acfToggleCondBox(${seq}, this.checked)">
                        <label class="form-check-label small fw-bold" for="cond_sw_${seq}">Conditional Logic</label>
                    </div>
                    <div id="cond_box_${seq}" style="display: ${condEnabled ? 'block' : 'none'};">
                        <p class="small text-secondary fw-semibold mb-2">Show this field if</p>
                        <div id="cond_groups_${seq}">
                            ${acfRenderCondGroups(prefix, seq, condRules)}
                        </div>
                        <div class="mt-2">
                            <span class="small text-muted d-block mb-1">or</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="acfAddCondGroup(${seq}, '${acfEsc(prefix)}')">Add rule group</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top d-flex justify-content-start">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="acfToggleFieldDrawer(${seq})">Close Field</button>
            </div>
        </div>
    </div>`;
}

function acfBuildTypeSpecificGeneral(prefix, seq, type, fieldData, opts) {
    if (['select', 'checkbox', 'radio', 'button_group'].includes(type)) {
        let cStr = '';
        if (typeof opts.choices === 'string') cStr = opts.choices;
        else if (Array.isArray(opts.choices)) cStr = opts.choices.join('\n');
        else if (opts.choices && typeof opts.choices === 'object') {
            cStr = Object.entries(opts.choices).map(([k,v]) => `${k} : ${v}`).join('\n');
        }
        return `
            <div class="row g-3 p-3 bg-white border rounded-2">
                <div class="col-12">
                    <label class="form-label small fw-bold text-secondary">Choices (one per line, e.g. <code>youtube : YouTube Link</code>)</label>
                    <textarea class="form-control form-control-sm font-monospace" name="${prefix}[options][choices]" rows="3">${acfEsc(cStr)}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Default Value</label>
                    <input type="text" class="form-control form-control-sm" name="${prefix}[default_value]" value="${acfEsc(fieldData.default_value || '')}">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input type="hidden" name="${prefix}[options][allow_null]" value="0">
                        <input class="form-check-input" type="checkbox" name="${prefix}[options][allow_null]" value="1" ${opts.allow_null ? 'checked' : ''}>
                        <label class="form-check-label small">Allow Null / Multiple</label>
                    </div>
                </div>
                ${type === 'select' ? `
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="hidden" name="${prefix}[options][unique_choices]" value="0">
                        <input class="form-check-input" type="checkbox" id="unique_choices_${seq}" name="${prefix}[options][unique_choices]" value="1" ${opts.unique_choices ? 'checked' : ''}>
                        <label class="form-check-label small" for="unique_choices_${seq}">Unique Choices (disable already selected options in Repeater rows)</label>
                    </div>
                </div>` : ''}
            </div>`;
    }
    if (type === 'tab') {
        return `
            <div class="row g-3 p-3 bg-white border rounded-2">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Placement</label>
                    <select class="form-select form-select-sm" name="${prefix}[options][placement]">
                        <option value="top" ${(opts.placement || 'top') === 'top' ? 'selected' : ''}>Top aligned</option>
                        <option value="left" ${opts.placement === 'left' ? 'selected' : ''}>Left aligned</option>
                    </select>
                </div>
            </div>`;
    }
    if (type === 'message') {
        return `
            <div class="p-3 bg-white border rounded-2">
                <label class="form-label small fw-bold text-secondary">Message</label>
                <textarea class="form-control form-control-sm" name="${prefix}[options][message]" rows="3">${acfEsc(opts.message || opts.message_body || fieldData.default_value || '')}</textarea>
            </div>`;
    }
    if (type === 'link') {
        const ret = opts.return_format || 'array';
        return `
            <div class="p-3 bg-white border rounded-2">
                <label class="form-label small fw-bold text-secondary d-block">Return Value</label>
                <div class="form-check form-check-inline small">
                    <input class="form-check-input" type="radio" name="${prefix}[options][return_format]" value="array" ${ret === 'array' ? 'checked' : ''}>
                    <label class="form-check-label">Link Array</label>
                </div>
                <div class="form-check form-check-inline small">
                    <input class="form-check-input" type="radio" name="${prefix}[options][return_format]" value="url" ${ret === 'url' ? 'checked' : ''}>
                    <label class="form-check-label">Link URL</label>
                </div>
            </div>`;
    }
    if (['number', 'range'].includes(type)) {
        return `
            <div class="row g-2 p-3 bg-white border rounded-2">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Minimum</label>
                    <input type="number" step="any" class="form-control form-control-sm" name="${prefix}[options][min]" value="${acfEsc(opts.min ?? '')}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Maximum</label>
                    <input type="number" step="any" class="form-control form-control-sm" name="${prefix}[options][max]" value="${acfEsc(opts.max ?? '')}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Step</label>
                    <input type="number" step="any" class="form-control form-control-sm" name="${prefix}[options][step]" value="${acfEsc(opts.step ?? '')}">
                </div>
            </div>`;
    }
    if (['file', 'image', 'gallery'].includes(type)) {
        return `
            <div class="p-3 bg-white border rounded-2">
                <label class="form-label small fw-bold text-secondary">Allowed File Extensions</label>
                <input type="text" class="form-control form-control-sm" name="${prefix}[options][allowed_types]" value="${acfEsc(opts.allowed_types || opts.allowed_file_types || '')}" placeholder="e.g. jpg, png, webp, pdf">
            </div>`;
    }
    if (['group', 'repeater', 'flexible_content', 'accordion'].includes(type)) {
        return '';
    }
    return `
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary">Default Value</label>
                <input type="text" class="form-control form-control-sm" name="${prefix}[default_value]" value="${acfEsc(fieldData.default_value || '')}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary">Placeholder Text</label>
                <input type="text" class="form-control form-control-sm" name="${prefix}[options][placeholder]" value="${acfEsc(opts.placeholder || '')}">
            </div>
        </div>`;
}

function acfBuildSubfieldsSection(parentPrefix, subFields = [], depth = 1) {
    let rowsHtml = '';
    if (Array.isArray(subFields)) {
        subFields.forEach((sf, i) => {
            rowsHtml += acfRenderFieldRow(sf, `${parentPrefix}[sub_fields]`, null, depth);
        });
    }
    return `
        <div class="acf-wp-subfield-card p-3 mt-2">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-secondary">Sub Fields</span>
                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="acfAddSubfield(this, '${acfEsc(parentPrefix)}', ${depth})">+ Add Field</button>
            </div>
            <div class="acf-subfields-list border rounded-2">
                ${rowsHtml}
            </div>
        </div>`;
}

function acfAddSubfield(btn, parentPrefix, depth) {
    const list = btn.closest('.acf-wp-subfield-card').querySelector('.acf-subfields-list');
    list.insertAdjacentHTML('beforeend', acfRenderFieldRow({ label: 'Sub Field' }, `${parentPrefix}[sub_fields]`, null, depth));
    list.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
    acfRenumberRows();
    document.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
}

function acfAddField() {
    const container = document.getElementById('acfFieldsList');
    container.insertAdjacentHTML('beforeend', acfRenderFieldRow({ label: 'New Field' }, 'fields', null, 0));
    container.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
    acfRenumberRows();

    const newRow = container.lastElementChild;
    if (newRow) {
        const drawer = newRow.querySelector(':scope > .acf-wp-field-drawer');
        if (drawer) {
            drawer.style.display = 'block';
            newRow.classList.add('is-open');
        }
        newRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const labelInput = newRow.querySelector('.acf-field-label-input');
        if (labelInput) {
            setTimeout(() => {
                labelInput.focus();
                labelInput.select();
            }, 250);
        }
    }
}

function acfToggleFieldDrawer(seq) {
    const drawer = document.getElementById(`acf_drawer_${seq}`);
    const row = drawer?.closest('.acf-wp-field-row');
    if (!drawer) return;
    const isHidden = drawer.style.display === 'none';
    drawer.style.display = isHidden ? 'block' : 'none';
    if (row) row.classList.toggle('is-open', isHidden);
}

function acfDeleteFieldRow(seq) {
    const row = document.querySelector(`.acf-wp-field-row[data-seq="${seq}"]`);
    if (!row) return;
    const doDelete = () => { row.remove(); acfRenumberRows(); };
    if (typeof showCustomConfirm === 'function') {
        showCustomConfirm('Delete Field', 'Delete this field?', doDelete);
    } else {
        doDelete();
    }
}

function acfExtractFieldState(row) {
    const seq = row.dataset.seq;
    const prefix = row.dataset.prefix;
    const label = (row.querySelector(':scope > .acf-wp-field-drawer .acf-field-label-input')?.value || '').trim();
    const name = (row.querySelector(':scope > .acf-wp-field-drawer .acf-field-name-input')?.value || '').trim();
    const type = row.querySelector(':scope > .acf-wp-field-drawer .acf-field-type-select')?.value || 'text';
    const requiredEl = row.querySelector(`input[type="checkbox"][name="${prefix}[required]"]`);
    const required = requiredEl ? requiredEl.checked : false;
    const instructions = row.querySelector(`textarea[name="${prefix}[instructions]"]`)?.value || '';
    const defaultValue = row.querySelector(`input[name="${prefix}[default_value]"]`)?.value || '';

    const options = {
        choices: row.querySelector(`textarea[name="${prefix}[options][choices]"]`)?.value,
        allow_null: row.querySelector(`input[type="checkbox"][name="${prefix}[options][allow_null]"]`)?.checked ? 1 : 0,
        unique_choices: row.querySelector(`input[type="checkbox"][name="${prefix}[options][unique_choices]"]`)?.checked ? 1 : 0,
        placement: row.querySelector(`select[name="${prefix}[options][placement]"]`)?.value,
        message: row.querySelector(`textarea[name="${prefix}[options][message]"]`)?.value,
        return_format: row.querySelector(`input[type="radio"][name="${prefix}[options][return_format]"]:checked`)?.value,
        min: row.querySelector(`input[name="${prefix}[options][min]"]`)?.value,
        max: row.querySelector(`input[name="${prefix}[options][max]"]`)?.value,
        step: row.querySelector(`input[name="${prefix}[options][step]"]`)?.value,
        allowed_types: row.querySelector(`input[name="${prefix}[options][allowed_types]"]`)?.value,
        placeholder: row.querySelector(`input[name="${prefix}[options][placeholder]"]`)?.value,
        wrapper: {
            width: row.querySelector(`input[name="${prefix}[wrapper][width]"]`)?.value || '',
            class: row.querySelector(`input[name="${prefix}[wrapper][class]"]`)?.value || '',
            id: row.querySelector(`input[name="${prefix}[wrapper][id]"]`)?.value || '',
        },
        conditional_logic_enabled: row.querySelector(`input[type="checkbox"][name="${prefix}[conditional_logic_enabled]"]`)?.checked || false,
    };

    const subFields = [];
    const subList = row.querySelector(`#acf_subfields_${seq} > .acf-wp-subfield-card > .acf-subfields-list`);
    if (subList) {
        subList.querySelectorAll(':scope > .acf-wp-field-row').forEach(subRow => {
            subFields.push(acfExtractFieldState(subRow));
        });
    }

    return {
        label,
        name,
        type,
        instructions,
        required,
        default_value: defaultValue,
        options,
        sub_fields: subFields,
    };
}

function acfDuplicateFieldRow(seq) {
    const row = document.querySelector(`.acf-wp-field-row[data-seq="${seq}"]`);
    if (!row) return;
    const depth = parseInt(row.dataset.depth || '0', 10);
    const parentPrefix = row.dataset.prefix.replace(/\[[^\]]+\]$/, '');
    const state = acfExtractFieldState(row);

    const cloneTree = (node) => {
        node.label = (node.label || 'Field') + ' (Copy)';
        if (node.name) {
            node.name = node.name + '_copy';
        }
        if (Array.isArray(node.sub_fields)) {
            node.sub_fields.forEach(sf => {
                if (sf.name) sf.name = sf.name + '_copy';
            });
        }
        return node;
    };

    const cloned = cloneTree(state);
    const html = acfRenderFieldRow(cloned, parentPrefix, null, depth);
    row.insertAdjacentHTML('afterend', html);
    const insertedRow = row.nextElementSibling;
    if (insertedRow) {
        const drawer = insertedRow.querySelector(':scope > .acf-wp-field-drawer');
        if (drawer) {
            drawer.style.display = 'block';
            insertedRow.classList.add('is-open');
        }
        acfBindRowDrag(insertedRow);
        insertedRow.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
    }
    acfRenumberRows();
    document.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
}

function acfOpenMoveFieldModal(fieldId, label) {
    const idEl = document.getElementById('acfMoveFieldId');
    const lblEl = document.getElementById('acfMoveFieldLabel');
    if (idEl) idEl.value = fieldId;
    if (lblEl) lblEl.textContent = label;
    new bootstrap.Modal(document.getElementById('acfMoveFieldModal')).show();
}

let acfDraggedRow = null;
function acfBindRowDrag(row) {
    if (!row || row.dataset.dragBound) return;
    row.dataset.dragBound = '1';
    const handle = row.querySelector(':scope > .acf-wp-field-summary .acf-drag-handle');
    if (handle) {
        handle.addEventListener('mousedown', () => row.setAttribute('draggable', 'true'));
        handle.addEventListener('mouseup', () => row.removeAttribute('draggable'));
    }

    row.addEventListener('dragstart', (e) => {
        if (row.getAttribute('draggable') !== 'true') {
            e.preventDefault();
            return;
        }
        e.stopPropagation();
        acfDraggedRow = row;
        row.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
    });

    row.addEventListener('dragover', (e) => {
        if (!acfDraggedRow || acfDraggedRow === row || acfDraggedRow.parentElement !== row.parentElement) return;
        e.preventDefault();
        e.stopPropagation();
        row.classList.add('acf-drop-above');
    });

    row.addEventListener('dragleave', () => {
        row.classList.remove('acf-drop-above');
    });

    row.addEventListener('drop', (e) => {
        if (!acfDraggedRow || acfDraggedRow === row || acfDraggedRow.parentElement !== row.parentElement) return;
        e.preventDefault();
        e.stopPropagation();
        row.classList.remove('acf-drop-above');
        row.parentElement.insertBefore(acfDraggedRow, row);
        acfRenumberRows();
    document.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);
    });

    row.addEventListener('dragend', () => {
        row.removeAttribute('draggable');
        row.classList.remove('is-dragging');
        document.querySelectorAll('.acf-drop-above').forEach(el => el.classList.remove('acf-drop-above'));
        acfDraggedRow = null;
    });
}

function acfOnLabelInput(seq, autoSlug) {
    const row = document.querySelector(`.acf-wp-field-row[data-seq="${seq}"]`);
    if (!row) return;
    const labelEl = row.querySelector('.acf-field-label-input');
    const nameEl = row.querySelector('.acf-field-name-input');
    const type = row.querySelector('.acf-field-type-select').value;
    if (autoSlug && !['tab', 'message'].includes(type)) {
        nameEl.value = acfSlugify(labelEl.value);
    }
    acfSyncSummary(seq);
}

function acfSyncSummary(seq) {
    const row = document.querySelector(`.acf-wp-field-row[data-seq="${seq}"]`);
    if (!row) return;
    row.querySelector('.acf-summary-label').textContent = row.querySelector('.acf-field-label-input').value || '(no label)';
    row.querySelector('.acf-summary-name').textContent = row.querySelector('.acf-field-name-input').value || '';
    row.querySelector('.acf-summary-type').textContent = acfTypeLabel(row.querySelector('.acf-field-type-select').value);
}

function acfOnFieldTypeChange(seq, prefix) {
    const row = document.querySelector(`.acf-wp-field-row[data-seq="${seq}"]`);
    if (!row) return;
    const type = row.querySelector('.acf-field-type-select').value;
    const depth = parseInt(row.dataset.depth || '0', 10);
    document.getElementById(`acf_type_spec_${seq}`).innerHTML = acfBuildTypeSpecificGeneral(prefix, seq, type, {}, {});
    const subWrap = document.getElementById(`acf_subfields_${seq}`);
    subWrap.innerHTML = (type === 'group' || type === 'repeater')
        ? acfBuildSubfieldsSection(prefix, [], depth + 1)
        : '';
    acfSyncSummary(seq);
}

function acfRenumberRows() {
    document.querySelectorAll('#acfFieldsList > .acf-wp-field-row').forEach((row, i) => {
        const num = row.querySelector('.acf-row-num');
        if (num) num.textContent = i + 1;
    });
    document.querySelectorAll('.acf-subfields-list').forEach(list => {
        list.querySelectorAll(':scope > .acf-wp-field-row').forEach((row, i) => {
            const num = row.querySelector('.acf-row-num');
            if (num) num.textContent = i + 1;
        });
    });
}

function acfOpenBrowseFields(seq) {
    acfBrowseTargetPath = seq;
    new bootstrap.Modal(document.getElementById('acfBrowseFieldsModal')).show();
}

function acfSelectBrowsedType(typeKey) {
    if (acfBrowseTargetPath !== null) {
        const row = document.querySelector(`.acf-wp-field-row[data-seq="${acfBrowseTargetPath}"]`);
        if (row) {
            const sel = row.querySelector('.acf-field-type-select');
            sel.value = typeKey;
            acfOnFieldTypeChange(acfBrowseTargetPath, row.dataset.prefix);
        }
    }
    bootstrap.Modal.getInstance(document.getElementById('acfBrowseFieldsModal')).hide();
}

/* ===== CONDITIONAL LOGIC (&& / ||) ===== */
function acfToggleCondBox(seq, on) {
    const box = document.getElementById(`cond_box_${seq}`);
    if (box) box.style.display = on ? 'block' : 'none';
}

function acfGetOtherFieldOptions(selectedName) {
    const opts = ['<option value="">Select field...</option>'];
    document.querySelectorAll('.acf-field-name-input').forEach(inp => {
        const val = inp.value.trim();
        const lbl = inp.closest('.acf-wp-field-row')?.querySelector('.acf-field-label-input')?.value || val;
        if (val) {
            opts.push(`<option value="${acfEsc(val)}" ${val === selectedName ? 'selected' : ''}>${acfEsc(lbl)} (${acfEsc(val)})</option>`);
        }
    });
    return opts.join('');
}

function acfRenderCondGroups(prefix, seq, groups) {
    return groups.map((grp, gIdx) => acfRenderSingleCondGroup(prefix, seq, grp)).join('');
}

function acfRenderSingleCondGroup(prefix, seq, rules) {
    const gId = acfCondSeq++;
    const rowsHtml = rules.map(r => acfRenderSingleCondRow(prefix, seq, gId, r)).join('');
    return `
        <div class="acf-location-group-box acf-cond-group" data-group-id="${gId}">
            ${rowsHtml}
        </div>`;
}

function acfRenderSingleCondRow(prefix, seq, gId, rule = {}) {
    const rId = acfCondSeq++;
    const op = rule.operator || '!=empty';
    return `
        <div class="row g-2 align-items-center mb-2 acf-cond-row">
            <div class="col-md-4">
                <select name="${prefix}[conditional_logic][${gId}][${rId}][field]" class="form-select form-select-sm">
                    ${acfGetOtherFieldOptions(rule.field || '')}
                </select>
            </div>
            <div class="col-md-3">
                <select name="${prefix}[conditional_logic][${gId}][${rId}][operator]" class="form-select form-select-sm">
                    <option value="!=empty" ${op === '!=empty' ? 'selected' : ''}>Has any value</option>
                    <option value="==empty" ${op === '==empty' ? 'selected' : ''}>Has no value</option>
                    <option value="==" ${op === '==' ? 'selected' : ''}>Value is equal to</option>
                    <option value="!=" ${op === '!=' ? 'selected' : ''}>Value is not equal to</option>
                    <option value="==pattern" ${op === '==pattern' ? 'selected' : ''}>Value matches pattern</option>
                    <option value="==contains" ${op === '==contains' ? 'selected' : ''}>Value contains</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="${prefix}[conditional_logic][${gId}][${rId}][value]" class="form-control form-control-sm" value="${acfEsc(rule.value || '')}" placeholder="Value">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="button" class="btn btn-sm btn-outline-secondary px-2" onclick="acfAddCondRow(this, '${acfEsc(prefix)}', ${seq}, ${gId})">and</button>
                <button type="button" class="btn btn-sm btn-outline-danger px-2" onclick="acfRemoveCondRow(this)">-</button>
            </div>
        </div>`;
}

function acfAddCondRow(btn, prefix, seq, gId) {
    btn.closest('.acf-cond-group').insertAdjacentHTML('beforeend', acfRenderSingleCondRow(prefix, seq, gId, {}));
}

function acfAddCondGroup(seq, prefix) {
    document.getElementById(`cond_groups_${seq}`).insertAdjacentHTML('beforeend', acfRenderSingleCondGroup(prefix, seq, [{}]));
}

function acfRemoveCondRow(btn) {
    const grp = btn.closest('.acf-cond-group');
    const container = grp.parentElement;
    if (grp.querySelectorAll('.acf-cond-row').length > 1) {
        btn.closest('.acf-cond-row').remove();
    } else if (container.querySelectorAll('.acf-cond-group').length > 1) {
        grp.remove();
    }
}

/* ===== LOCATION RULES (&& and || Operator Groups) ===== */
function acfLocationParamHtml(selectedParam) {
    return `
        <optgroup label="Page">
            <option value="page" ${selectedParam === 'page' ? 'selected' : ''}>Page</option>
            <option value="template" ${selectedParam === 'template' ? 'selected' : ''}>Page Template</option>
        </optgroup>
        <optgroup label="Post Type">
            <option value="post_type" ${selectedParam === 'post_type' ? 'selected' : ''}>Post Type</option>
        </optgroup>
        <optgroup label="Taxonomy">
            <option value="taxonomy" ${selectedParam === 'taxonomy' ? 'selected' : ''}>Taxonomy (Category / Tag)</option>
        </optgroup>
        <optgroup label="Options">
            <option value="options_page" ${selectedParam === 'options_page' ? 'selected' : ''}>Options Page</option>
        </optgroup>`;
}

function acfLocationValueHtml(param, selectedValue) {
    if (param === 'post_type') {
        const pts = [
            ['pages', 'Pages'],
            ['services', 'Services'],
            ['faqs', 'FAQs'],
            ['banners', 'Banners'],
            ['testimonials', 'Testimonials'],
            ['blog', 'Blog'],
        ];
        return pts.map(([v, l]) => `<option value="${v}" ${selectedValue === v ? 'selected' : ''}>${l}</option>`).join('');
    }
    if (param === 'template') {
        const tpls = ['default', 'home', 'about', 'service', 'approach', 'faqs', 'contact', 'privacy'];
        return tpls.map(t => `<option value="${t}" ${selectedValue === t ? 'selected' : ''}>${t}</option>`).join('');
    }
    if (param === 'taxonomy') {
        const taxes = [
            ['all', 'All Categories & Tags'],
            ['category', 'All Categories'],
            ['tag', 'All Tags'],
            ['blog_category', 'Blog Categories'],
            ['service_category', 'Service Categories'],
            ['faq_category', 'FAQ Categories'],
            ['blog_tag', 'Blog Tags'],
        ];
        return taxes.map(([v, l]) => `<option value="${v}" ${selectedValue === v ? 'selected' : ''}>${l}</option>`).join('');
    }
    if (param === 'options_page') {
        let opts = acfOptionsPagesData.map(o => `<option value="${acfEsc(o.slug)}" ${selectedValue === o.slug ? 'selected' : ''}>${acfEsc(o.title)}</option>`).join('');
        opts += `<option value="__add_new__">+ Add New Options Page</option>`;
        return opts;
    }
    return acfPagesData.map(p => `<option value="${acfEsc(p.slug)}" ${selectedValue === p.slug ? 'selected' : ''}>${acfEsc(p.title)} (${acfEsc(p.slug)})</option>`).join('');
}

function acfRenderLocationRuleRow(gIdx, rule = {}) {
    const rIdx = acfRuleGroupSeq++;
    const param = rule.param || 'page';
    const op = rule.operator || '==';
    const val = rule.value || '';
    return `
        <div class="row g-2 align-items-center mb-2 acf-loc-row">
            <div class="col-md-4">
                <select name="location_rules[${gIdx}][${rIdx}][param]" class="form-select form-select-sm" onchange="acfOnLocationParamChange(this)">
                    ${acfLocationParamHtml(param)}
                </select>
            </div>
            <div class="col-md-2">
                <select name="location_rules[${gIdx}][${rIdx}][operator]" class="form-select form-select-sm">
                    <option value="==" ${op === '==' ? 'selected' : ''}>is equal to</option>
                    <option value="!=" ${op === '!=' ? 'selected' : ''}>is not equal to</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="location_rules[${gIdx}][${rIdx}][value]" class="form-select form-select-sm acf-loc-value-select" onchange="acfOnLocationValueChange(this)">
                    ${acfLocationValueHtml(param, val)}
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="button" class="btn btn-sm btn-outline-secondary px-2" onclick="acfAddLocationRow(${gIdx}, this)" title="AND rule (&&)">and</button>
                <button type="button" class="btn btn-sm btn-outline-danger px-2" onclick="acfRemoveLocationRow(this)" title="Remove rule">-</button>
            </div>
        </div>`;
}

function acfAddLocationGroup(rules = [{}]) {
    const gIdx = acfRuleGroupSeq++;
    const rowsHtml = rules.map(r => acfRenderLocationRuleRow(gIdx, r)).join('');
    const html = `
        <div class="acf-location-group-box acf-loc-group" data-group-idx="${gIdx}">
            ${rowsHtml}
        </div>`;
    document.getElementById('acfLocationGroupsContainer').insertAdjacentHTML('beforeend', html);
}

function acfAddLocationRow(gIdx, btn) {
    btn.closest('.acf-loc-group').insertAdjacentHTML('beforeend', acfRenderLocationRuleRow(gIdx, {}));
}

function acfRemoveLocationRow(btn) {
    const grp = btn.closest('.acf-loc-group');
    const container = document.getElementById('acfLocationGroupsContainer');
    if (grp.querySelectorAll('.acf-loc-row').length > 1) {
        btn.closest('.acf-loc-row').remove();
    } else if (container.querySelectorAll('.acf-loc-group').length > 1) {
        grp.remove();
    }
}

function acfOnLocationParamChange(select) {
    const row = select.closest('.acf-loc-row');
    const valSelect = row.querySelector('.acf-loc-value-select');
    valSelect.innerHTML = acfLocationValueHtml(select.value, '');
}

function acfOnLocationValueChange(select) {
    if (select.value === '__add_new__') {
        acfQuickOptionSelectTarget = select;
        document.getElementById('quickOptTitle').value = '';
        document.getElementById('quickOptDesc').value = '';
        new bootstrap.Modal(document.getElementById('acfQuickOptionsPageModal')).show();
    }
}

async function acfSaveQuickOptionsPage() {
    const title = document.getElementById('quickOptTitle').value.trim();
    const description = document.getElementById('quickOptDesc').value.trim();
    if (!title) return;

    const res = await fetch("{{ route('admin.options.pages.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ title, description }),
    });
    const data = await res.json();
    if (data.success && data.page) {
        acfOptionsPagesData.push({ slug: data.page.slug, title: data.page.title });
        document.querySelectorAll('.acf-loc-value-select').forEach(sel => {
            const paramSel = sel.closest('.acf-loc-row')?.querySelector('select[name*="[param]"]');
            if (paramSel && paramSel.value === 'options_page') {
                const current = sel === acfQuickOptionSelectTarget ? data.page.slug : sel.value;
                sel.innerHTML = acfLocationValueHtml('options_page', current);
            }
        });
        bootstrap.Modal.getInstance(document.getElementById('acfQuickOptionsPageModal')).hide();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const fieldsList = document.getElementById('acfFieldsList');
    if (acfInitialFields.length > 0) {
        acfInitialFields.forEach((f, i) => {
            fieldsList.insertAdjacentHTML('beforeend', acfRenderFieldRow(f, 'fields', null, 0));
        });
    } else {
        fieldsList.insertAdjacentHTML('beforeend', acfRenderFieldRow({ label: 'New Field' }, 'fields', null, 0));
    }
    acfRenumberRows();
    document.querySelectorAll('.acf-wp-field-row').forEach(acfBindRowDrag);

    if (Array.isArray(acfInitialRules) && acfInitialRules.length > 0) {
        acfInitialRules.forEach(grp => acfAddLocationGroup(Array.isArray(grp) && grp.length ? grp : [{}]));
    } else {
        acfAddLocationGroup([{}]);
    }
});
</script>
