@php
    $isTrashView = ($status ?? '') === 'trash';
    $hasTrendingCol = in_array($module, ['services', 'faqs', 'testimonials', 'blog'], true);
    $hasThumbnailCol = in_array($module, ['pages', 'services', 'banners', 'testimonials', 'blog'], true);
    $showCategoryFilter = ($module === 'blog' && \App\Support\ModuleManager::enabled('blog.categories'))
        || ($module === 'services' && \App\Support\ModuleManager::enabled('services.categories'));
    $filterCategories = collect();
    if ($module === 'blog' && $showCategoryFilter) {
        $filterCategories = \App\Models\BlogCategory::orderBy('name')->get(['slug', 'name']);
    } elseif ($module === 'services' && $showCategoryFilter) {
        $filterCategories = \App\Models\Term::where('taxonomy', 'service_category')->orderBy('name')->get(['slug', 'name']);
        if ($filterCategories->isEmpty()) {
            $filterCategories = collect(['general', 'accommodation', 'cleaning'])
                ->map(fn ($s) => (object) ['slug' => $s, 'name' => \Illuminate\Support\Str::headline($s)]);
        }
    }
    $activeCategory = request()->query('category', '');
    $activeSort = request()->query('sort', '');
    $activeDir = strtolower((string) request()->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';
    $sortUrl = function (string $col) use ($activeSort, $activeDir) {
        $nextDir = ($activeSort === $col && $activeDir === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir, 'page' => null]);
    };
    $sortIcon = function (string $col) use ($activeSort, $activeDir) {
        if ($activeSort !== $col) return 'fa-sort text-muted opacity-50';
        return $activeDir === 'asc' ? 'fa-sort-up text-brand' : 'fa-sort-down text-brand';
    };
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2 border-bottom bg-light-subtle">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <select class="form-select form-select-sm cms-bulk-select" data-module="{{ $module }}" style="width: 155px;">
            <option value="">Bulk actions</option>
            @if($isTrashView)
                <option value="restore">Restore</option>
                <option value="force_delete">Delete Permanently</option>
            @else
                <option value="publish">Set to Published</option>
                <option value="draft">Move to Draft</option>
                <option value="trash">Move to Trash</option>
            @endif
        </select>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cmsApplyBulkAction('{{ $module }}', this)">Apply</button>

        @if($showCategoryFilter && $filterCategories->isNotEmpty())
            <form method="GET" action="{{ url()->current() }}" class="d-inline-flex align-items-center gap-1 ms-1">
                @foreach(request()->except(['category', 'page']) as $qKey => $qVal)
                    @if(is_scalar($qVal))
                        <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
                    @endif
                @endforeach
                <select name="category" class="form-select form-select-sm" style="width: 175px;" aria-label="Filter by category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($filterCategories as $fCat)
                        <option value="{{ $fCat->slug }}" @selected($activeCategory === $fCat->slug)>{{ $fCat->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2">
        <input type="search" class="form-control form-control-sm" placeholder="Filter {{ $module }}..." oninput="cmsFilterRows(this, '{{ $module }}')" style="width: 210px;">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#cmsScreenOptions_{{ $module }}" aria-expanded="false">
            Screen Options &#9662;
        </button>
    </div>
</div>

<div class="collapse border-bottom bg-white px-3 py-3" id="cmsScreenOptions_{{ $module }}">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="small fw-bold text-uppercase text-muted mb-2">Columns</div>
            <div class="d-flex flex-wrap gap-3">
                @if($hasThumbnailCol)
                    <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="thumbnail" checked> Thumbnail</label>
                @endif
                @if($module === 'pages')
                    <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="template" checked> Template</label>
                @endif
                @if(($module === 'services' && \App\Support\ModuleManager::enabled('services.categories')) || ($module === 'blog' && \App\Support\ModuleManager::enabled('blog.categories')))
                    <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="categories" checked> Categories</label>
                @endif
                @if($module === 'blog' && \App\Support\ModuleManager::enabled('blog.tags'))
                    <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="tags" checked> Tags</label>
                @endif
                @if($hasTrendingCol)
                    <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="trending" checked> Trending</label>
                @endif
                <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="author" checked> Author</label>
                <label class="d-inline-flex align-items-center gap-1 small"><input type="checkbox" class="form-check-input mt-0 cms-col-toggle" data-module="{{ $module }}" data-col="date" checked> Date</label>
            </div>
        </div>
        <form method="GET" action="{{ url()->current() }}" class="d-flex align-items-end gap-2">
            @foreach(request()->except(['per_page', 'page']) as $qKey => $qVal)
                @if(is_scalar($qVal))<input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">@endif
            @endforeach
            <div>
                <label class="small fw-bold text-uppercase text-muted d-block mb-1" for="perPage_{{ $module }}">Items per page</label>
                <input type="number" min="5" max="100" id="perPage_{{ $module }}" name="per_page" class="form-control form-control-sm" value="{{ $perPage ?? 20 }}" style="width: 90px;">
            </div>
            <button type="submit" class="btn btn-sm btn-brand">Apply</button>
        </form>
    </div>
</div>

<form id="cmsBulkForm_{{ $module }}" method="POST" action="{{ route('admin.content.bulk-action', $module) }}" class="d-none">
    @csrf
    <input type="hidden" name="bulk_action" id="cmsBulkActionInput_{{ $module }}">
    <div id="cmsBulkIds_{{ $module }}"></div>
</form>

<div class="apex-table-container">
    <table class="table apex-table cms-post-table" id="cmsPostTable_{{ $module }}"
           data-reorder-url="{{ request('status') !== 'trash' ? route('admin.reorder', $module) : '' }}"
           data-reorder-offset="{{ method_exists($records, 'firstItem') && $records->firstItem() ? $records->firstItem() - 1 : 0 }}">
        <thead>
            <tr>
                @if(request('status') !== 'trash')
                    <th style="width: 28px;" class="ps-2 pe-0" aria-label="Reorder"></th>
                @endif
                <th style="width: 36px;" class="ps-3">
                    <input type="checkbox" class="form-check-input" onchange="cmsToggleSelectAll(this, '{{ $module }}')" aria-label="Select all">
                </th>
                @if($hasThumbnailCol)<th scope="col" data-cms-col="thumbnail" class="cms-col-compact">Thumbnail</th>@endif
                <th scope="col" class="cms-col-title">
                    <a href="{{ $sortUrl('title') }}" class="cms-sort-link">
                        <span>Title</span>
                        <i class="fa-solid {{ $sortIcon('title') }}" aria-hidden="true"></i>
                    </a>
                </th>
                @if($module === 'pages')<th scope="col" data-cms-col="template" class="cms-col-compact">Template</th>@endif
                @if(($module === 'services' && \App\Support\ModuleManager::enabled('services.categories')) || ($module === 'blog' && \App\Support\ModuleManager::enabled('blog.categories')))<th scope="col" data-cms-col="categories" class="cms-col-compact">Categories</th>@endif
                @if($module === 'blog' && \App\Support\ModuleManager::enabled('blog.tags'))<th scope="col" data-cms-col="tags" class="cms-col-compact">Tags</th>@endif
                @if($hasTrendingCol)<th scope="col" data-cms-col="trending" class="text-center cms-col-compact">Trending</th>@endif
                <th scope="col" data-cms-col="author" class="cms-col-compact">Author</th>
                <th scope="col" data-cms-col="date" class="cms-col-compact">
                    <a href="{{ $sortUrl('date') }}" class="cms-sort-link">
                        <span>Date</span>
                        <i class="fa-solid {{ $sortIcon('date') }}" aria-hidden="true"></i>
                    </a>
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $entry)
                @php
                    $title = $entry->title ?? $entry->question;
                    $isHome = $module === 'pages' && $entry->slug === 'home';
                    $publicUrl = match (true) {
                        !$entry->isPubliclyAvailable() || $entry->trashed() => null,
                        in_array($module, ['pages', 'services'], true) => \App\Support\ContentPermalink::url($entry),
                        $module === 'blog' => \App\Support\ContentPermalink::blogUrl($entry),
                        default => null,
                    };
                @endphp
                <tr class="cms-post-row" data-id="{{ $entry->id }}">
                    @if(request('status') !== 'trash')
                        <td class="ps-2 pe-0 text-center text-muted cms-post-drag-handle" title="Drag to reorder">
                            <span aria-hidden="true">&#8942;&#8942;</span>
                        </td>
                    @endif
                    <td class="ps-3">
                        <input type="checkbox" class="form-check-input cms-row-check-{{ $module }}" value="{{ $entry->id }}" aria-label="Select {{ $title }}">
                    </td>
                    @if($hasThumbnailCol)
                        @php $thumb = $entry->image ?? $entry->banner_image ?? null; @endphp
                        <td data-cms-col="thumbnail" class="cms-col-compact">
                            @if(filled($thumb))
                                <img src="{{ asset($thumb) }}" alt="" class="rounded border" style="width: 42px; height: 42px; object-fit: cover;">
                            @elseif($module === 'testimonials')
                                @php
                                    $tWords = preg_split('/\s+/', trim($title));
                                    $tInitials = Str::upper(Str::substr($tWords[0] ?? 'T', 0, 1) . Str::substr($tWords[1] ?? '', 0, 1));
                                @endphp
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width: 42px; height: 42px; background: var(--brand-ink, #143e38); color: #dce995; font-size: 0.78rem;" title="{{ $title }}">{{ $tInitials }}</span>
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center rounded border bg-light text-muted" style="width: 42px; height: 42px;" aria-hidden="true">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                </span>
                            @endif
                        </td>
                    @endif
                    <td class="cms-col-title">
                        @if($entry->trashed())
                            <strong>{{ $title }}</strong>
                        @else
                            <a class="fw-semibold cms-list-title" href="{{ route('admin.'.$module.'.edit', $entry) }}">{{ $title }}</a>
                        @endif
                        <div class="cms-row-actions d-flex flex-wrap align-items-center gap-2 mt-1">
                            @if($entry->trashed())
                                <form method="POST" action="{{ route('admin.'.$module.'.restore', $entry) }}">
                                    @csrf
                                    @if(in_array($module, ['banners', 'testimonials', 'blog'], true)) @method('PATCH') @endif
                                    <button type="submit" class="btn btn-link p-0">Restore</button>
                                </form>
                                @if(Route::has('admin.'.$module.'.force-delete'))
                                    <form method="POST" action="{{ route('admin.'.$module.'.force-delete', $entry) }}"
                                          onsubmit="event.preventDefault(); showCustomConfirm('Delete permanently?', 'This item will be permanently removed.', () => this.submit());">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0">Delete permanently</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('admin.'.$module.'.edit', $entry) }}">Edit</a>
                                <button type="button" class="btn btn-link p-0" data-bs-toggle="collapse"
                                        data-bs-target="#quick-edit-{{ $entry->id }}" aria-expanded="false" aria-controls="quick-edit-{{ $entry->id }}">Quick Edit</button>
                                @unless($isHome)
                                    <form method="POST" action="{{ route('admin.'.$module.'.destroy', $entry) }}"
                                          onsubmit="event.preventDefault(); showCustomConfirm('Move to Trash?', 'You can restore this item later.', () => this.submit());">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0">Trash</button>
                                    </form>
                                @endunless
                                @if($publicUrl)<a href="{{ $publicUrl }}" target="_blank" rel="noopener">View</a>@endif
                            @endif
                        </div>
                        @unless($entry->trashed())
                            <div class="collapse mt-2" id="quick-edit-{{ $entry->id }}">
                                <form method="POST" action="{{ route('admin.content.quick-edit', [$module, $entry->id]) }}" class="d-flex flex-wrap align-items-end gap-2">
                                    @csrf @method('PATCH')
                                    <label>Title <input class="form-control form-control-sm" name="title" value="{{ $title }}" maxlength="255" required></label>
                                    @if(in_array($module, ['pages', 'services', 'blog'], true) && !$isHome)
                                        <label>Permalink slug <input class="form-control form-control-sm" name="slug" value="{{ $entry->slug }}" maxlength="191" required></label>
                                    @endif
                                    <label>Status
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach($module === 'pages' ? ['draft', 'published', 'archived'] : ['draft', 'published'] as $value)
                                                <option @selected($entry->status === $value) value="{{ $value }}">{{ ucfirst($value) }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <button class="btn btn-sm btn-brand" type="submit">Update</button>
                                </form>
                            </div>
                        @endunless
                    </td>
                    @if($module === 'pages')<td data-cms-col="template" class="cms-col-compact">{{ Str::headline($entry->template ?: 'Default') }}</td>@endif
                    @if(($module === 'services' && \App\Support\ModuleManager::enabled('services.categories')) || ($module === 'blog' && \App\Support\ModuleManager::enabled('blog.categories')))
                        <td data-cms-col="categories" class="cms-col-compact">
                            @php
                                $catNames = $entry->categoryNames();
                            @endphp
                            @if(!empty($catNames))
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="visually-hidden">{{ implode(', ', array_map(fn($c) => \Illuminate\Support\Str::headline($c), $catNames)) }}</span>
                                    @foreach($catNames as $cName)
                                        <a href="{{ request()->fullUrlWithQuery(['category' => $cName, 'page' => null]) }}" class="badge bg-brand-subtle text-brand border text-decoration-none" style="font-size: 0.72rem;">{{ Str::headline($cName) }}</a>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">&mdash;</span>
                            @endif
                        </td>
                    @endif
                    @if($module === 'blog' && \App\Support\ModuleManager::enabled('blog.tags'))
                        <td data-cms-col="tags" class="cms-col-compact">
                            @if(!empty($entry->tags) && is_array($entry->tags))
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($entry->tags as $t)
                                        <a href="{{ route('admin.blog.index', ['tag' => $t]) }}" class="badge bg-light text-dark border text-decoration-none" style="font-size: 0.72rem;" title="Filter by tag: {{ $t }}">
                                            {{ $t }}
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">&mdash;</span>
                            @endif
                        </td>
                    @endif
                    @if($hasTrendingCol)
                        <td class="text-center cms-col-compact" data-cms-col="trending">
                            <div class="form-check form-switch d-inline-flex justify-content-center m-0">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       title="Show on Homepage"
                                       aria-label="Toggle Trending for {{ $title }}"
                                       @checked($entry->is_trending)
                                       @disabled($entry->trashed())
                                       onchange="cmsToggleTrending('{{ $module }}', {{ $entry->id }}, this)">
                            </div>
                        </td>
                    @endif
                    <td data-cms-col="author" class="cms-col-compact">{{ $entry->author?->display_name ?? 'Not recorded' }}</td>
                    <td data-cms-col="date" class="cms-col-compact">
                        <span class="status-pill {{ $entry->trashed() ? 'closed' : ($entry->isScheduled() ? 'draft' : $entry->status) }}">{{ $entry->trashed() ? 'Trashed' : ($entry->isScheduled() ? 'Scheduled' : ucfirst($entry->status)) }}</span>
                        <small class="d-block mt-1 text-muted">{{ ($entry->published_at ?? $entry->created_at)?->format('M j, Y g:i A') ?? 'Date unavailable' }}</small>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ 3 + ($hasThumbnailCol ? 1 : 0) + ($module === 'pages' ? 1 : 0) + (in_array($module, ['services', 'blog'], true) ? 1 : 0) + ($module === 'blog' ? 1 : 0) + ($hasTrendingCol ? 1 : 0) }}">No items in this view.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-3 border-top bg-light-subtle">
    <div class="d-flex align-items-center gap-2">
        <select class="form-select form-select-sm cms-bulk-select" data-module="{{ $module }}" style="width: 170px;" aria-label="Bottom bulk actions">
            <option value="">Bulk actions</option>
            @if($isTrashView)
                <option value="restore">Restore</option>
                <option value="force_delete">Delete Permanently</option>
            @else
                <option value="publish">Set to Published</option>
                <option value="draft">Move to Draft</option>
                <option value="trash">Move to Trash</option>
            @endif
        </select>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cmsApplyBulkAction('{{ $module }}', this)">Apply</button>
    </div>
    @if($records instanceof \Illuminate\Pagination\AbstractPaginator)
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="small text-muted">
                @if($records->total() > 0)
                    Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }} items
                @else
                    0 items
                @endif
            </div>
            @if($records->hasPages())
                <div>{{ $records->links('vendor.pagination.admin-compact') }}</div>
            @endif
        </div>
    @endif
</div>

@once
<script>
function cmsToggleSelectAll(master, module) {
    document.querySelectorAll('.cms-row-check-' + module).forEach(cb => {
        const row = cb.closest('tr');
        if (!row || row.style.display !== 'none') cb.checked = master.checked;
    });
}

function cmsApplyBulkAction(module, btn) {
    const select = (btn && btn.parentElement?.querySelector('.cms-bulk-select'))
        || document.querySelector('.cms-bulk-select[data-module="' + module + '"]');
    const action = select ? select.value : '';
    const checked = Array.from(document.querySelectorAll('.cms-row-check-' + module + ':checked')).map(cb => cb.value);
    if (!action || checked.length === 0) return;

    const doSubmit = () => {
        document.getElementById('cmsBulkActionInput_' + module).value = action;
        const container = document.getElementById('cmsBulkIds_' + module);
        container.innerHTML = '';
        checked.forEach(id => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'ids[]';
            inp.value = id;
            container.appendChild(inp);
        });
        document.getElementById('cmsBulkForm_' + module).submit();
    };

    if (action === 'force_delete' && typeof showCustomConfirm === 'function') {
        showCustomConfirm('Delete permanently?', 'Permanently delete ' + checked.length + ' selected item(s)?', doSubmit);
    } else {
        doSubmit();
    }
}

function cmsFilterRows(input, module) {
    const q = input.value.toLowerCase().trim();
    const table = document.getElementById('cmsPostTable_' + module);
    if (!table) return;
    table.querySelectorAll('tbody tr.cms-post-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

function cmsToggleTrending(module, id, checkbox) {
    const isTrending = checkbox.checked ? 1 : 0;
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    fetch('/admin/content/' + module + '/' + id + '/toggle-trending', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify({ is_trending: isTrending }),
    }).then(r => {
        if (!r.ok) throw new Error('Failed');
        return r.json();
    }).catch(() => {
        checkbox.checked = !checkbox.checked;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cms-col-toggle').forEach(cb => {
        const mod = cb.dataset.module;
        const col = cb.dataset.col;
        const key = 'cms_screen_cols_' + mod;
        try {
            const saved = JSON.parse(localStorage.getItem(key) || '{}');
            if (Object.prototype.hasOwnProperty.call(saved, col)) {
                cb.checked = Boolean(saved[col]);
            }
        } catch (e) {}

        const applyCol = () => {
            const table = document.getElementById('cmsPostTable_' + mod);
            if (!table) return;
            table.querySelectorAll('[data-cms-col="' + col + '"]').forEach(el => {
                el.style.display = cb.checked ? '' : 'none';
            });
        };
        applyCol();

        cb.addEventListener('change', () => {
            applyCol();
            try {
                const saved = JSON.parse(localStorage.getItem(key) || '{}');
                saved[col] = cb.checked;
                localStorage.setItem(key, JSON.stringify(saved));
            } catch (e) {}
        });
    });

    document.querySelectorAll('.cms-post-table[data-reorder-url]').forEach(table => {
        const reorderUrl = table.dataset.reorderUrl;
        const tbody = table.querySelector('tbody');
        if (!reorderUrl || !tbody) return;

        let draggingRow = null;
        let pointerId = null;
        let startY = 0;
        let dropTarget = null;
        let dropAfter = false;

        const clearMarker = () => {
            if (dropTarget) {
                dropTarget.removeAttribute('data-cms-drop');
                dropTarget = null;
            }
        };

        tbody.addEventListener('pointerdown', (e) => {
            const handle = e.target.closest('.cms-post-drag-handle');
            if (!handle || e.button !== 0) return;
            const row = handle.closest('tr.cms-post-row');
            if (!row) return;
            draggingRow = row;
            pointerId = e.pointerId;
            startY = e.clientY;
            handle.setPointerCapture(pointerId);
            row.classList.add('cms-post-row-dragging');
        });

        tbody.addEventListener('pointermove', (e) => {
            if (!draggingRow || e.pointerId !== pointerId) return;
            clearMarker();
            const rows = Array.from(tbody.querySelectorAll('tr.cms-post-row'));
            const idx = rows.indexOf(draggingRow);
            dropAfter = e.clientY > startY;
            dropTarget = dropAfter
                ? rows.slice(idx + 1).filter(r => e.clientY >= r.getBoundingClientRect().top).at(-1)
                : rows.slice(0, idx).find(r => e.clientY <= r.getBoundingClientRect().bottom);
            if (dropTarget) {
                dropTarget.setAttribute('data-cms-drop', dropAfter ? 'after' : 'before');
            }
        });

        const finishDrag = async (e) => {
            if (!draggingRow || e.pointerId !== pointerId) return;
            const target = dropTarget;
            clearMarker();
            draggingRow.classList.remove('cms-post-row-dragging');
            const moved = e.type === 'pointerup' && target && target !== draggingRow;
            if (moved) {
                if (dropAfter) target.after(draggingRow);
                else target.before(draggingRow);
            }
            draggingRow = null;
            pointerId = null;

            if (!moved) return;
            const ids = Array.from(tbody.querySelectorAll('tr.cms-post-row'))
                .map(r => Number(r.dataset.id))
                .filter(Boolean);
            const offset = Number(table.dataset.reorderOffset || 0);
            try {
                await fetch(reorderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ ids, offset })
                });
            } catch (err) {
                console.error('Failed to save row order:', err);
            }
        };

        tbody.addEventListener('pointerup', finishDrag);
        tbody.addEventListener('pointercancel', finishDrag);
    });
});
</script>
@endonce
