{{-- 
    WordPress ACF Inspired Metabox Component for Admin Edit Screens (Pages & Services)
    Apex Shadcn Styled
    Supports All 26 ACF Field Types:
    Basic, Choice, Media & Content, Relational, Advanced, Layout, and Modular.
--}}
@if(isset($matchingGroups) && $matchingGroups->isNotEmpty())
    @php
        $fieldValues = $fieldValues ?? [];
    @endphp

    @foreach($matchingGroups as $group)
        <div class="apex-card mb-4 acf-metabox" id="acf-group-{{ $group->id }}">
            <div class="apex-card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0 text-dark">{{ $group->title }}</h6>
                @if(auth()->user()?->isSuperAdmin())
                    <a href="{{ route('admin.acf.edit', $group->id ?? $group) }}" target="_blank" class="btn btn-sm btn-link text-muted p-1 text-decoration-none" title="Edit Field Group ({{ $group->key }})" aria-label="Edit Field Group">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>
                @endif
            </div>

            <div class="apex-card-body p-4">
                @if($group->fields->isEmpty())
                    <p class="text-muted small m-0 fst-italic">No custom fields defined in this group yet. <a href="{{ route('admin.acf.edit', $group->id ?? $group) }}">Click here to add fields</a>.</p>
                @else
                    @php
                        // Check if group contains tab layout fields
                        $hasTabs = $group->fields->contains('type', 'tab');
                        $tabSections = [];
                        $currentTabName = 'General';
                        
                        if ($hasTabs) {
                            foreach ($group->fields as $f) {
                                if ($f->type === 'tab') {
                                    $currentTabName = $f->label ?: 'Tab';
                                    if (!isset($tabSections[$currentTabName])) {
                                        $tabSections[$currentTabName] = [];
                                    }
                                } else {
                                    $tabSections[$currentTabName][] = $f;
                                }
                            }
                        }
                    @endphp

                    @if($hasTabs)
                        {{-- Tabbed Navigation for Field Group --}}
                        <ul class="nav nav-tabs acf-nav-tabs acf-metabox-tabs mb-4" id="acf_tabs_{{ $group->id }}" role="tablist">
                            @foreach($tabSections as $tabLabel => $tabFields)
                                @php $tabSlug = Str::slug($tabLabel . '_' . $loop->index, '_'); @endphp
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }} fw-semibold small" 
                                            id="tab_btn_{{ $group->id }}_{{ $tabSlug }}" 
                                            data-bs-toggle="tab" 
                                            data-bs-target="#tab_pane_{{ $group->id }}_{{ $tabSlug }}" 
                                            type="button" 
                                            role="tab"
                                            aria-controls="tab_pane_{{ $group->id }}_{{ $tabSlug }}"
                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                        {{ $tabLabel }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content" id="acf_tab_content_{{ $group->id }}">
                            @foreach($tabSections as $tabLabel => $tabFields)
                                @php
                                    $tabSlug = Str::slug($tabLabel . '_' . $loop->index, '_');
                                    $tabTypeCounts = collect($tabFields)->countBy('type')->all();
                                @endphp
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                                     id="tab_pane_{{ $group->id }}_{{ $tabSlug }}" 
                                     role="tabpanel"
                                     aria-labelledby="tab_btn_{{ $group->id }}_{{ $tabSlug }}">
                                    <div class="row g-4">
                                        @foreach($tabFields as $field)
                                            @include('admin.acf.field-wrapper', ['field' => $field, 'fieldValues' => $fieldValues, 'siblingTypeCounts' => $tabTypeCounts])
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Standard Grid Layout --}}
                        @php $groupTypeCounts = $group->fields->countBy('type')->all(); @endphp
                        <div class="row g-4">
                            @foreach($group->fields as $field)
                                @include('admin.acf.field-wrapper', ['field' => $field, 'fieldValues' => $fieldValues, 'siblingTypeCounts' => $groupTypeCounts])
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endforeach

    @pushOnce('scripts')
    <script>
        if (typeof window.acfMetaboxInitialized === 'undefined') {
            window.acfMetaboxInitialized = true;

            // Password Toggle Show/Hide
            window.acfTogglePassword = function(fieldId) {
                const input = document.getElementById(fieldId);
                const icon = document.getElementById(fieldId + '_eye_icon');
                if (!input) return;
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>`;
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
                    }
                }
            };

            // WYSIWYG Tag Formatter
            window.acfFormatText = function(fieldId, openTag, closeTag) {
                const textarea = document.getElementById(fieldId);
                if (!textarea) return;
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const selected = textarea.value.substring(start, end);
                const replacement = openTag + (selected || 'text') + closeTag;
                textarea.setRangeText(replacement, start, end, 'end');
                textarea.focus();
                textarea.dispatchEvent(new Event('input', { bubbles: true }));
                textarea.dispatchEvent(new Event('change', { bubbles: true }));
            };

            // OEmbed Video Preview
            window.acfUpdateOembedPreview = function(url, previewId) {
                const preview = document.getElementById(previewId);
                if (!preview) return;
                url = (url || '').trim();
                if (!url) {
                    preview.innerHTML = `<div class="p-3 border border-dashed rounded text-center text-muted small bg-white" style="max-width: 480px;"><span class="d-block mb-1">🎬 Video Preview</span><span style="font-size: 0.72rem;">Enter a valid YouTube or Vimeo URL above to see the video preview.</span></div>`;
                    return;
                }

                let embedUrl = null;
                const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/);
                if (ytMatch && ytMatch[1]) {
                    embedUrl = `https://www.youtube-nocookie.com/embed/${ytMatch[1]}`;
                } else {
                    const vimMatch = url.match(/vimeo\.com\/(?:video\/)?([0-9]+)/);
                    if (vimMatch && vimMatch[1]) {
                        embedUrl = `https://player.vimeo.com/video/${vimMatch[1]}`;
                    }
                }

                if (embedUrl) {
                    preview.innerHTML = `<div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark shadow-xs" style="max-width: 480px;"><iframe src="${embedUrl}" frameborder="0" allowfullscreen loading="lazy"></iframe></div>`;
                } else {
                    preview.innerHTML = `<div class="p-2.5 border border-warning rounded text-warning small bg-warning-subtle" style="max-width: 480px;">⚠️ Unrecognized video provider. Please enter a valid YouTube or Vimeo URL.</div>`;
                }
            };

            // File Field Controls
            window.acfOpenFilePicker = function(fieldId) {
                const hiddenInput = document.getElementById(fieldId);
                if (typeof openMediaPicker === 'function') {
                    openMediaPicker(hiddenInput, null);
                } else {
                    const url = prompt('Enter document URL or file path:');
                    if (url) {
                        hiddenInput.value = url;
                        hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            };

            window.acfRemoveFile = function(fieldId) {
                const container = document.getElementById(fieldId + '_container');
                const input = document.getElementById(fieldId);
                if (!container || !input) return;
                input.value = '';
                const filled = container.querySelector('[data-file-filled]');
                const empty = container.querySelector('[data-file-empty]');
                if (filled) filled.classList.add('d-none');
                if (empty) empty.classList.remove('d-none');
                input.dispatchEvent(new Event('change', { bubbles: true }));
                input.dispatchEvent(new Event('input', { bubbles: true }));
            };

            window.acfManualFileInput = function(textInput, fieldId) {
                const val = textInput.value.trim();
                if (!val) return;
                const input = document.getElementById(fieldId);
                input.value = val;
                acfUpdateFileDisplay(fieldId, val);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            };

            window.acfUpdateFileDisplay = function(fieldId, path) {
                const container = document.getElementById(fieldId + '_container');
                if (!container) return;
                const filled = container.querySelector('[data-file-filled]');
                const empty = container.querySelector('[data-file-empty]');
                const nameSpan = container.querySelector('[data-file-name]');
                const link = container.querySelector('[data-file-link]');
                
                if (path) {
                    if (nameSpan) nameSpan.textContent = path.split('/').pop();
                    if (link) link.href = path.startsWith('http') || path.startsWith('/') ? path : '/' + path;
                    if (filled) filled.classList.remove('d-none');
                    if (empty) empty.classList.add('d-none');
                } else {
                    if (filled) filled.classList.add('d-none');
                    if (empty) empty.classList.remove('d-none');
                }
            };

            // Gallery Controls
            window.acfAddGalleryImages = function(fieldId) {
                const trigger = document.getElementById(fieldId + '_trigger');
                const grid = document.getElementById(fieldId + '_grid');
                const existingPaths = grid
                    ? Array.from(grid.querySelectorAll('input[type="hidden"]')).map(el => el.value).filter(Boolean)
                    : [];
                if (typeof openMediaPicker === 'function') {
                    openMediaPicker(trigger, null, { multiple: true, excludePaths: existingPaths });
                } else {
                    const url = prompt('Enter image URL or relative path:');
                    if (url) {
                        trigger.value = url;
                        trigger.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            };

            window.acfHandleGalleryImagePicked = function(input, fieldId) {
                const rawVal = (input.value || '').trim();
                if (!rawVal) return;

                let paths = [rawVal];
                if (rawVal.startsWith('[')) {
                    try {
                        const parsed = JSON.parse(rawVal);
                        if (Array.isArray(parsed)) paths = parsed;
                    } catch (e) {}
                }

                const grid = document.getElementById(fieldId + '_grid');
                const wrapper = document.getElementById(fieldId + '_gallery');
                const inputName = wrapper.dataset.galleryName;
                const assetBase = @json(rtrim(asset('/'), '/') . '/');

                paths.forEach(path => {
                    if (!path) return;
                    const existing = grid.querySelectorAll('input[type="hidden"]');
                    for (let el of existing) {
                        if (el.value === path) return;
                    }

                    const item = document.createElement('div');
                    item.className = 'acf-gallery-item position-relative border rounded-2 overflow-hidden shadow-xs bg-light';
                    item.setAttribute('draggable', 'true');
                    item.style.width = '86px';
                    item.style.height = '86px';
                    item.style.cursor = 'move';
                    item.dataset.path = path;

                    const fullSrc = path.startsWith('http') || path.startsWith('/') ? path : assetBase + path.replace(/^\/+/, '');

                    item.innerHTML = `
                        <img src="${fullSrc}" alt="Gallery thumbnail" class="w-100 h-100 object-fit-cover">
                        <input type="hidden" name="${inputName}[]" value="${path}">
                        <button type="button"
                                class="btn btn-danger position-absolute top-0 end-0 p-0 rounded-circle d-flex align-items-center justify-content-center m-1 shadow-sm"
                                style="width: 18px; height: 18px; font-size: 12px; line-height: 1;"
                                onclick="this.closest('.acf-gallery-item').remove()"
                                title="Remove image">&times;</button>
                        <span class="position-absolute bottom-0 start-0 bg-dark bg-opacity-75 text-white px-1 font-monospace" style="font-size: 0.6rem;">⠿</span>
                    `;

                    acfBindGalleryDrag(item);
                    grid.appendChild(item);
                });

                input.value = '';
            };

            window.acfBindGalleryDrag = function(item) {
                item.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('text/plain', '');
                    item.classList.add('opacity-50');
                    window.acfDraggedGalleryItem = item;
                });
                item.addEventListener('dragend', () => {
                    item.classList.remove('opacity-50');
                    window.acfDraggedGalleryItem = null;
                });
                item.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    const dragged = window.acfDraggedGalleryItem;
                    if (dragged && dragged !== item && dragged.parentElement === item.parentElement) {
                        const rect = item.getBoundingClientRect();
                        const midX = rect.left + rect.width / 2;
                        if (e.clientX < midX) {
                            item.parentElement.insertBefore(dragged, item);
                        } else {
                            item.parentElement.insertBefore(dragged, item.nextSibling);
                        }
                    }
                });
            };

            // Repeater Controls
            window.acfAddRepeaterRow = function(fieldName) {
                const tbody = document.getElementById('repeater_tbody_' + fieldName);
                const template = document.getElementById('tpl_' + fieldName);
                if (!tbody || !template) return;

                const placeholder = tbody.querySelector('.empty-placeholder');
                if (placeholder) {
                    placeholder.remove();
                }

                const existingRows = tbody.querySelectorAll('tr[data-row]');
                const newIndex = existingRows.length;
                const newNum = newIndex + 1;

                let html = template.innerHTML.replaceAll('__INDEX__', newIndex).replaceAll('__NUM__', newNum);
                const tempDiv = document.createElement('tbody');
                tempDiv.innerHTML = html;
                const newRow = tempDiv.firstElementChild;
                tbody.appendChild(newRow);

                acfInitElements(newRow);
                const wrapper = tbody.closest('.acf-repeater-wrapper');
                if (wrapper) acfSyncRepeaterUniqueSelects(wrapper);
            };

            function acfReindexRepeaterRows(tbody) {
                const rows = tbody.querySelectorAll('tr[data-row]');
                rows.forEach((r, idx) => {
                    r.setAttribute('data-row', idx);
                    const numVal = r.querySelector('.row-num-val');
                    if (numVal) {
                        numVal.textContent = idx + 1;
                    } else {
                        const numCell = r.querySelector('.row-num');
                        if (numCell) numCell.textContent = idx + 1;
                    }
                    r.querySelectorAll('input, textarea, select').forEach(input => {
                        if (input.name) {
                            input.name = input.name.replace(/\[\d+\]/, '[' + idx + ']');
                        }
                        if (input.id) {
                            input.id = input.id.replace(/_\d+_/, '_' + idx + '_');
                        }
                    });
                });
            }

            function acfInitRepeaterDrag(tbody) {
                if (!tbody || tbody.dataset.dragBound) return;
                tbody.dataset.dragBound = '1';

                let draggingRow = null;
                let pointerId = null;
                let startY = 0;
                let dropTarget = null;
                let dropAfter = false;

                function clearMarker() {
                    if (dropTarget) {
                        dropTarget.removeAttribute('data-repeater-drop');
                        dropTarget = null;
                    }
                }

                tbody.addEventListener('pointerdown', (e) => {
                    const handle = e.target.closest('.acf-repeater-drag-handle');
                    if (!handle || e.button !== 0) return;
                    const row = handle.closest('tr[data-row]');
                    if (!row) return;
                    draggingRow = row;
                    pointerId = e.pointerId;
                    startY = e.clientY;
                    handle.setPointerCapture(pointerId);
                    row.classList.add('acf-repeater-row-dragging');
                });

                tbody.addEventListener('pointermove', (e) => {
                    if (!draggingRow || e.pointerId !== pointerId) return;
                    clearMarker();
                    const rows = Array.from(tbody.querySelectorAll('tr[data-row]'));
                    const idx = rows.indexOf(draggingRow);
                    dropAfter = e.clientY > startY;
                    dropTarget = dropAfter
                        ? rows.slice(idx + 1).filter(r => e.clientY >= r.getBoundingClientRect().top).at(-1)
                        : rows.slice(0, idx).find(r => e.clientY <= r.getBoundingClientRect().bottom);
                    if (dropTarget) {
                        dropTarget.setAttribute('data-repeater-drop', dropAfter ? 'after' : 'before');
                    }
                });

                function finishDrag(e) {
                    if (!draggingRow || e.pointerId !== pointerId) return;
                    const target = dropTarget;
                    clearMarker();
                    draggingRow.classList.remove('acf-repeater-row-dragging');
                    if (e.type === 'pointerup' && target && target !== draggingRow) {
                        if (dropAfter) target.after(draggingRow);
                        else target.before(draggingRow);
                        acfReindexRepeaterRows(tbody);
                        const wrapper = tbody.closest('.acf-repeater-wrapper');
                        if (wrapper) acfSyncRepeaterUniqueSelects(wrapper);
                    }
                    draggingRow = null;
                    pointerId = null;
                }

                tbody.addEventListener('pointerup', finishDrag);
                tbody.addEventListener('pointercancel', finishDrag);
            }

            document.querySelectorAll('.acf-repeater-wrapper tbody').forEach(acfInitRepeaterDrag);

            window.acfInsertRepeaterRowBefore = function(btn, fieldName) {
                const row = btn.closest('tr');
                const tbody = row.closest('tbody');
                const tpl = document.getElementById('tpl_' + fieldName);
                if (!row || !tbody || !tpl) return;

                const nextIndex = tbody.querySelectorAll('tr[data-row]').length;
                const html = tpl.innerHTML
                    .replace(/__INDEX__/g, nextIndex)
                    .replace(/__NUM__/g, nextIndex + 1);

                const tempDiv = document.createElement('tbody');
                tempDiv.innerHTML = html;
                const newRow = tempDiv.firstElementChild;
                tbody.insertBefore(newRow, row);

                acfReindexRepeaterRows(tbody);
                acfInitElements(newRow);
                const wrapper = tbody.closest('.acf-repeater-wrapper');
                if (wrapper) acfSyncRepeaterUniqueSelects(wrapper);
            };

            window.acfHintDoubleClickRemove = function(btn) {
                if (!window.bootstrap || !bootstrap.Tooltip) return;
                let tip = bootstrap.Tooltip.getInstance(btn);
                if (!tip) {
                    tip = new bootstrap.Tooltip(btn, {
                        title: 'Double-click to remove row',
                        trigger: 'manual',
                        placement: 'left'
                    });
                }
                tip.show();
                clearTimeout(btn._acfTipTimer);
                btn._acfTipTimer = setTimeout(() => tip.hide(), 1600);
            };

            window.acfRemoveRepeaterRow = function(btn) {
                clearTimeout(btn._acfTipTimer);
                if (window.bootstrap && bootstrap.Tooltip) {
                    bootstrap.Tooltip.getInstance(btn)?.dispose();
                }
                const row = btn.closest('tr');
                const tbody = row.closest('tbody');
                const wrapper = tbody.closest('.acf-repeater-wrapper');
                row.remove();

                const rows = tbody.querySelectorAll('tr[data-row]');
                if (rows.length === 0) {
                    const colCount = tbody.closest('table').querySelectorAll('thead th').length;
                    const tr = document.createElement('tr');
                    tr.className = 'empty-placeholder';
                    tr.innerHTML = `<td colspan="${colCount}" class="text-center text-muted small py-3 fst-italic">No rows added yet. Click "+ Add Row" below.</td>`;
                    tbody.appendChild(tr);
                } else {
                    acfReindexRepeaterRows(tbody);
                }

                if (wrapper) acfSyncRepeaterUniqueSelects(wrapper);
            };

            window.acfSyncRepeaterUniqueSelects = function(repeaterEl) {
                if (!repeaterEl) return;
                const selects = Array.from(repeaterEl.querySelectorAll('select[data-acf-unique-select="1"]'))
                    .filter(sel => !sel.closest('template'));
                if (selects.length === 0) return;

                const selectedValues = new Set();
                selects.forEach(sel => {
                    if (sel.value !== '') {
                        selectedValues.add(sel.value);
                    }
                });

                selects.forEach(sel => {
                    const currentVal = sel.value;
                    Array.from(sel.options).forEach(opt => {
                        if (opt.value !== '' && opt.value !== currentVal && selectedValues.has(opt.value)) {
                            opt.disabled = true;
                        } else {
                            opt.disabled = false;
                        }
                    });
                });
            };

            // Flexible Content Controls
            window.acfAddFlexibleLayout = function(fieldName, layoutKey) {
                const container = document.getElementById('fc_container_' + fieldName);
                const template = document.getElementById('fc_tpl_' + fieldName + '_' + layoutKey);
                if (!container || !template) return;

                const placeholder = container.querySelector('.fc-empty-placeholder');
                if (placeholder) {
                    placeholder.remove();
                }

                const existingRows = container.querySelectorAll('.fc-block-row');
                const newIndex = existingRows.length;
                const newNum = newIndex + 1;

                let html = template.innerHTML.replaceAll('__INDEX__', newIndex).replaceAll('__NUM__', newNum);
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const newBlock = tempDiv.firstElementChild;
                container.appendChild(newBlock);

                acfInitElements(newBlock);
            };

            window.acfRemoveFlexibleLayout = function(btn) {
                const block = btn.closest('.fc-block-row');
                const container = block.closest('.fc-blocks-container');
                block.remove();

                const blocks = container.querySelectorAll('.fc-block-row');
                if (blocks.length === 0) {
                    const div = document.createElement('div');
                    div.className = 'fc-empty-placeholder p-4 border border-dashed rounded-3 text-center text-muted small bg-white mb-3';
                    div.innerHTML = 'No content blocks added yet. Click "+ Add Layout" below to choose a block type.';
                    container.appendChild(div);
                } else {
                    blocks.forEach((b, idx) => {
                        b.setAttribute('data-row', idx);
                        const numBadge = b.querySelector('.fc-block-num');
                        if (numBadge) numBadge.textContent = '#' + (idx + 1);
                        b.querySelectorAll('input, textarea, select').forEach(input => {
                            if (input.name) {
                                input.name = input.name.replace(/\[\d+\]/, '[' + idx + ']');
                            }
                        });
                    });
                }
            };

            window.acfToggleFlexibleBlock = function(btn) {
                const block = btn.closest('.fc-block-row');
                const body = block.querySelector('.fc-block-body');
                const chevron = block.querySelector('.fc-chevron');
                if (!body) return;
                if (body.classList.contains('d-none')) {
                    body.classList.remove('d-none');
                    if (chevron) chevron.style.transform = 'rotate(0deg)';
                } else {
                    body.classList.add('d-none');
                    if (chevron) chevron.style.transform = 'rotate(-90deg)';
                }
            };

            // Initialization helper for interactive elements
            window.acfInitElements = function(context) {
                if (!context) return;
                context.querySelectorAll('.acf-gallery-item').forEach(acfBindGalleryDrag);
                context.querySelectorAll('[data-file-input]').forEach(input => {
                    input.addEventListener('change', () => {
                        acfUpdateFileDisplay(input.id, input.value);
                    });
                });
            };

            // Conditional Logic Evaluator (supports && within group, || between groups)
            window.acfGetFieldValueByName = function(fieldName) {
                const col = document.querySelector(`.acf-field-column[data-acf-field-name="${fieldName}"]`);
                if (!col) return '';
                const checked = col.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked');
                if (col.querySelector('input[type="radio"], input[type="checkbox"]')) {
                    if (checked.length === 0) return '';
                    if (checked.length === 1) return checked[0].value;
                    return Array.from(checked).map(c => c.value);
                }
                const inp = col.querySelector('input:not([type="hidden"]), select, textarea');
                return inp ? inp.value : '';
            };

            window.acfEvalConditionRule = function(rule) {
                const val = acfGetFieldValueByName(rule.field);
                const strVal = Array.isArray(val) ? val.join(',') : String(val || '').trim();
                const expected = String(rule.value || '').trim();
                const op = rule.operator || '!=empty';

                if (op === '!=empty') return strVal !== '' && strVal !== '0';
                if (op === '==empty') return strVal === '' || strVal === '0';
                if (op === '==') return Array.isArray(val) ? val.includes(expected) : strVal === expected;
                if (op === '!=') return Array.isArray(val) ? !val.includes(expected) : strVal !== expected;
                if (op === '==contains') return strVal.toLowerCase().includes(expected.toLowerCase());
                if (op === '==pattern') {
                    try { return new RegExp(expected, 'i').test(strVal); } catch (e) { return false; }
                }
                return true;
            };

            window.acfEvaluateConditionalLogic = function() {
                document.querySelectorAll('.acf-field-column[data-acf-cond]').forEach(col => {
                    let groups = [];
                    try { groups = JSON.parse(col.dataset.acfCond || '[]'); } catch (e) { groups = []; }
                    if (!Array.isArray(groups) || groups.length === 0) return;

                    // OR between groups, AND within group
                    const visible = groups.some(grp => Array.isArray(grp) && grp.every(rule => acfEvalConditionRule(rule)));
                    col.style.display = visible ? '' : 'none';
                });
            };

            // WordPress-style Insert/edit link modal
            let acfActiveLinkFieldId = null;
            window.acfOpenLinkModal = function(fieldId) {
                acfActiveLinkFieldId = fieldId;
                const urlEl = document.getElementById(fieldId + '_url');
                const titleEl = document.getElementById(fieldId + '_title');
                const targetEl = document.getElementById(fieldId + '_target');
                document.getElementById('acfLinkModalUrl').value = urlEl ? urlEl.value : '';
                document.getElementById('acfLinkModalTitle').value = titleEl ? titleEl.value : '';
                document.getElementById('acfLinkModalTarget').checked = targetEl ? targetEl.checked : false;
                document.getElementById('acfLinkModalSearch').value = '';
                acfSearchLinkTargets('');
                new bootstrap.Modal(document.getElementById('acfLinkPickerModal')).show();
            };

            window.acfSearchLinkTargets = async function(q) {
                const listEl = document.getElementById('acfLinkModalResults');
                if (!listEl) return;
                listEl.innerHTML = '<div class="text-muted small p-2">Loading content...</div>';
                try {
                    const res = await fetch("{{ route('admin.acf.link-search') }}?q=" + encodeURIComponent(q));
                    const data = await res.json();
                    if (!data.items || data.items.length === 0) {
                        listEl.innerHTML = '<div class="text-muted small p-2">No matching pages or posts found.</div>';
                        return;
                    }
                    listEl.innerHTML = data.items.map(item => `
                        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3 small"
                                onclick="acfPickLinkTarget('${item.url.replace(/'/g, "\\'")}', '${item.title.replace(/'/g, "\\'")}')">
                            <span class="fw-semibold text-truncate me-2">${item.title}</span>
                            <span class="badge bg-light text-secondary border">${item.type}</span>
                        </button>
                    `).join('');
                } catch (e) {
                    listEl.innerHTML = '<div class="text-danger small p-2">Failed to load items.</div>';
                }
            };

            window.acfPickLinkTarget = function(url, title) {
                document.getElementById('acfLinkModalUrl').value = url;
                if (!document.getElementById('acfLinkModalTitle').value.trim()) {
                    document.getElementById('acfLinkModalTitle').value = title;
                }
            };

            window.acfApplyLinkModal = function() {
                if (!acfActiveLinkFieldId) return;
                const urlEl = document.getElementById(acfActiveLinkFieldId + '_url');
                const titleEl = document.getElementById(acfActiveLinkFieldId + '_title');
                const targetEl = document.getElementById(acfActiveLinkFieldId + '_target');
                if (urlEl) urlEl.value = document.getElementById('acfLinkModalUrl').value;
                if (titleEl) titleEl.value = document.getElementById('acfLinkModalTitle').value;
                if (targetEl) targetEl.checked = document.getElementById('acfLinkModalTarget').checked;
                bootstrap.Modal.getInstance(document.getElementById('acfLinkPickerModal')).hide();
            };

            document.addEventListener('DOMContentLoaded', () => {
                acfInitElements(document);
                acfEvaluateConditionalLogic();
                document.querySelectorAll('.acf-repeater-wrapper').forEach(wrapper => {
                    acfSyncRepeaterUniqueSelects(wrapper);
                });
                document.addEventListener('change', (e) => {
                    if (e.target.closest('.acf-metabox')) acfEvaluateConditionalLogic();
                    if (e.target.matches('[data-acf-unique-select]')) {
                        const wrapper = e.target.closest('.acf-repeater-wrapper');
                        if (wrapper) acfSyncRepeaterUniqueSelects(wrapper);
                    }
                });
                document.addEventListener('input', (e) => {
                    if (e.target.closest('.acf-metabox')) acfEvaluateConditionalLogic();
                });

                // Persist active ACF & content tabs on refresh/save; reset to 1st tab when re-entering from another page
                if (typeof window.__acfPrevPath === 'undefined') {
                    window.__acfPrevPath = sessionStorage.getItem('acf_last_path');
                    sessionStorage.setItem('acf_last_path', window.location.pathname);
                }
                const tabStorageKey = 'acf_active_tabs:' + window.location.pathname;
                const stayedOnPage = window.__acfPrevPath === window.location.pathname;
                let acfRestoringTabs = false;

                const persistActiveTab = (btn) => {
                    if (acfRestoringTabs || !btn) return;
                    const isTrackedTab = btn.matches('[data-bs-toggle="pill"]') ||
                        btn.closest('.acf-metabox-tabs, .acf-group-tabs, .acf-metabox [role="tablist"]');
                    if (!isTrackedTab) return;

                    const tabList = btn.closest('[role="tablist"]');
                    const target = btn.getAttribute('data-bs-target');
                    const tabId = btn.id;
                    if (!tabList || (!target && !tabId)) return;

                    const listKey = tabList.id || tabList.getAttribute('aria-label') || 'default';
                    try {
                        const current = JSON.parse(sessionStorage.getItem(tabStorageKey) || '{}');
                        current[listKey] = { id: tabId || null, target: target || null };
                        sessionStorage.setItem(tabStorageKey, JSON.stringify(current));
                    } catch (err) {}
                };

                const findTabElement = (entry) => {
                    if (!entry) return null;
                    const target = typeof entry === 'string' ? entry : entry.target;
                    const id = typeof entry === 'object' ? entry.id : null;
                    if (id) {
                        const byId = document.getElementById(id);
                        if (byId) return byId;
                    }
                    if (target) {
                        return document.querySelector(`[data-bs-toggle="tab"][data-bs-target="${target}"], [data-bs-toggle="pill"][data-bs-target="${target}"]`);
                    }
                    return null;
                };

                if (stayedOnPage) {
                    try {
                        const savedTabs = JSON.parse(sessionStorage.getItem(tabStorageKey) || '{}');
                        const entries = Object.values(savedTabs);
                        const pills = [];
                        const outerTabs = [];
                        const groupTabs = [];

                        entries.forEach(entry => {
                            const el = findTabElement(entry);
                            if (!el) return;
                            if (el.matches('[data-bs-toggle="pill"]')) {
                                pills.push(el);
                            } else if (el.closest('.acf-group-tabs, .acf-group-container [role="tablist"]')) {
                                groupTabs.push(el);
                            } else if (el.closest('.acf-metabox-tabs, .acf-metabox [role="tablist"]')) {
                                outerTabs.push(el);
                            }
                        });

                        if (window.bootstrap?.Tab) {
                            acfRestoringTabs = true;
                            [...pills, ...outerTabs, ...groupTabs].forEach(tabEl => {
                                window.bootstrap.Tab.getOrCreateInstance(tabEl).show();
                            });
                            acfRestoringTabs = false;
                        }
                    } catch (err) {
                        acfRestoringTabs = false;
                    }
                } else {
                    sessionStorage.removeItem(tabStorageKey);
                }

                document.addEventListener('shown.bs.tab', (e) => {
                    persistActiveTab(e.target);
                });

                document.addEventListener('click', (e) => {
                    const tabBtn = e.target.closest('.acf-metabox-tabs [data-bs-toggle="tab"], .acf-group-tabs [data-bs-toggle="tab"], .acf-metabox [role="tablist"] [data-bs-toggle="tab"]');
                    if (tabBtn) {
                        persistActiveTab(tabBtn);
                    }
                });
            });
        }
    </script>

    {{-- WordPress-style Insert/edit link Modal --}}
    <div class="modal fade" id="acfLinkPickerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Insert/edit link</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Enter the destination URL</p>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">URL</label>
                        <input type="text" id="acfLinkModalUrl" class="form-control form-control-sm" placeholder="https:// or /path">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Link Text</label>
                        <input type="text" id="acfLinkModalTitle" class="form-control form-control-sm" placeholder="Button or link text">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="acfLinkModalTarget">
                        <label class="form-check-label small" for="acfLinkModalTarget">Open link in a new tab</label>
                    </div>
                    <hr>
                    <p class="small text-muted mb-2">Or link to existing content</p>
                    <input type="search" id="acfLinkModalSearch" class="form-control form-control-sm mb-2" placeholder="Search pages, services, or blog posts..." oninput="acfSearchLinkTargets(this.value)">
                    <div class="list-group overflow-auto border rounded" id="acfLinkModalResults" style="max-height: 200px;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-brand" onclick="acfApplyLinkModal()">Add Link</button>
                </div>
            </div>
        </div>
    </div>
    @endPushOnce
@endif
