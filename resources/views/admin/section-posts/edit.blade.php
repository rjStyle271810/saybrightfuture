@extends('layouts.admin')

@php
    $singular = match ($kind) { 'banners' => 'Banner', 'blog' => 'Article', default => 'Testimonial' };
    $allCats = $allCategories ?? \App\Models\BlogCategory::orderBy('name')->get();
    $mostUsedCats = $mostUsedCategories ?? \App\Models\BlogCategory::all()->sortByDesc('posts_count')->values()->take(6);
    $popTags = $popularTags ?? \App\Models\BlogTag::all()->sortByDesc('posts_count')->values()->take(15);
    $selectedCategories = old('categories', $post?->categories ?? []);
@endphp
@section('title', ($post?->exists ? $post->title : 'Add '.$singular))
@section('page-title', ($post?->exists ? $post->title : 'Add '.$singular))

@section('content')
<form method="POST" action="{{ $post?->exists ? route('admin.'.$kind.'.update', $post) : route('admin.'.$kind.'.store') }}" id="post-editor-form">
    @csrf
    @if($post?->exists) @method('PUT') @endif
    <div class="cms-editor-layout">
        @php
            $blogPermalink = ($kind === 'blog' && $post?->exists && $post->slug)
                ? \App\Support\ContentPermalink::blogUrl($post)
                : null;
        @endphp
        <div class="apex-card">
            @if($blogPermalink)
                <div class="apex-card-header d-flex align-items-center justify-content-between">
                    <h2 class="h6 mb-0">Content</h2>
                    <a class="btn btn-sm btn-outline-brand d-inline-flex align-items-center gap-2" href="{{ $blogPermalink }}" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M13 5h6v6m0-6-9 9m7-1v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h5"/></svg>
                        View
                    </a>
                </div>
            @endif
            <div class="apex-card-body">
                <label class="form-label fw-semibold" for="title">Title</label>
                <input class="form-control form-control-lg mb-3" id="title" name="title" value="{{ old('title', $post?->title) }}" required maxlength="255">
                @if($kind === 'blog')
                    @if($post?->exists)
                        <div class="mb-3 cms-permalink">
                            <div class="small text-muted text-break"><strong>Permalink</strong> {{ $blogPermalink }}</div>
                            <details class="mt-1" @error('slug') open @enderror>
                                <summary class="small">Edit slug</summary>
                                <label class="visually-hidden" for="slug">Permalink slug</label>
                                <div class="input-group input-group-sm mt-1">
                                    <span class="input-group-text">{{ \App\Support\ContentPermalink::blogPrefix($post) }}</span>
                                    <input class="form-control" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="191" required>
                                </div>
                            </details>
                        </div>
                    @else
                        <label class="form-label fw-semibold" for="slug">Permalink slug</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text">{{ rtrim(url('blog'), '/').'/' }}</span>
                            <input class="form-control" id="slug" name="slug" value="{{ old('slug', $post?->slug) }}" maxlength="191" required>
                        </div>
                    @endif
                    <label class="form-label fw-semibold" for="excerpt">Excerpt</label>
                    <textarea class="form-control mb-3" id="excerpt" name="excerpt" rows="2">{{ old('excerpt', $post?->excerpt) }}</textarea>
                @else
                <label class="form-label fw-semibold" for="eyebrow">{{ $kind === 'banners' ? 'Eyebrow' : 'Attribution' }}</label>
                <input class="form-control mb-3" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $post?->eyebrow) }}" maxlength="255">
                @endif
                @include('admin.partials.classic-editor', ['editorName' => 'content', 'editorValue' => $post?->content])
                @if(isset($matchingGroups) && $matchingGroups->isNotEmpty())
                    <div class="mt-4">
                        @include('admin.acf.metabox', ['matchingGroups' => $matchingGroups, 'fieldValues' => $fieldValues])
                    </div>
                @endif
            </div>
        </div>
        <aside data-editor-sidebar="{{ $kind }}">
            <div class="apex-card mb-3" data-editor-panel="publish">
                <div class="apex-card-header d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0">Publish</h2>
                </div>
                <div class="apex-card-body d-grid gap-2">
                    <label for="status" class="fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach(['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $post?->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="sort_order" value="{{ old('sort_order', $post?->sort_order ?? 0) }}">

                    @include('admin.partials.publish-dates', ['record' => $post, 'showTrending' => $kind !== 'banners'])
                    <button class="btn btn-brand" type="submit">{{ $post ? 'Update' : 'Save' }}</button>
                </div>
            </div>

            @if($kind === 'blog' && \App\Support\ModuleManager::enabled('blog.categories'))
                {{-- Categories Card in Sidebar (WordPress style matching Image 2) --}}
                <div class="apex-card mb-3" data-editor-panel="categories">
                    <div class="apex-card-header d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Categories</h2>
                    </div>
                    <div class="apex-card-body p-3">
                        <ul class="nav nav-tabs nav-tabs-sm border-bottom mb-2" id="categoryTabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active py-1 px-2 small" id="all-cats-tab" data-bs-toggle="tab" data-bs-target="#all-cats" type="button" role="tab">All Categories</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1 px-2 small" id="most-used-tab" data-bs-toggle="tab" data-bs-target="#most-used-cats" type="button" role="tab">Most Used</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="categoryTabContent">
                            <div class="tab-pane fade show active category-checklist" id="all-cats" role="tabpanel" style="max-height: 190px; overflow-y: auto;">
                                <div id="category-checkboxes-container">
                                    @foreach($allCats as $cat)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input cat-input" type="checkbox" name="categories[]" value="{{ $cat->slug }}" id="cat-{{ $cat->id }}" @checked(in_array($cat->slug, $selectedCategories, true))>
                                            <label class="form-check-label small" for="cat-{{ $cat->id }}">{{ $cat->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade category-checklist" id="most-used-cats" role="tabpanel" style="max-height: 190px; overflow-y: auto;">
                                @foreach($mostUsedCats as $mCat)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input most-used-proxy" type="checkbox" data-slug="{{ $mCat->slug }}" id="most-cat-{{ $mCat->id }}" @checked(in_array($mCat->slug, $selectedCategories, true))>
                                        <label class="form-check-label small" for="most-cat-{{ $mCat->id }}">{{ $mCat->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-top">
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-primary" data-bs-toggle="collapse" data-bs-target="#newCategoryArea" aria-expanded="false">
                                + Add Category
                            </button>
                            <div class="collapse mt-2" id="newCategoryArea">
                                <div class="mb-2">
                                    <input type="text" id="new-category-name" class="form-control form-control-sm" placeholder="New Category Name">
                                </div>
                                <div class="mb-2">
                                    <select id="new-category-parent" class="form-select form-select-sm">
                                        <option value="">&mdash; Parent Category &mdash;</option>
                                        @foreach($allCats as $pCat)
                                            <option value="{{ $pCat->id }}">{{ $pCat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="button" id="btn-add-quick-category" class="btn btn-sm btn-outline-secondary w-100">Add New Category</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($kind === 'blog' && \App\Support\ModuleManager::enabled('blog.tags'))
                {{-- Tags Card in Sidebar (WordPress style matching Image 2) --}}
                <div class="apex-card mb-3" data-editor-panel="tags">
                    <div class="apex-card-header d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Tags</h2>
                    </div>
                    <div class="apex-card-body p-3">
                        <div class="d-flex gap-2 mb-2">
                            <input type="text" id="tag-input-field" class="form-control form-control-sm" placeholder="Add tag">
                            <button type="button" id="btn-add-tag" class="btn btn-sm btn-outline-primary px-3">Add</button>
                        </div>
                        <p class="text-muted small mb-2" style="font-size: 0.78rem;">Separate tags with commas</p>

                        <div id="active-tags-container" class="d-flex flex-wrap gap-1 mb-2"></div>
                        <input type="hidden" name="tags" id="tags-hidden-input" value="{{ old('tags', is_array($post?->tags) ? implode(', ', $post->tags) : ($post?->tags ?? '')) }}">

                        <div class="pt-2 border-top">
                            <a href="#popularTagsCloud" data-bs-toggle="collapse" class="small text-decoration-underline text-secondary d-inline-block mb-1">
                                Choose from the most used tags
                            </a>
                            <div class="collapse mt-2" id="popularTagsCloud">
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse($popTags as $pTag)
                                        <button type="button" class="badge bg-light text-dark border btn-popular-tag text-decoration-none" data-tag="{{ $pTag->name }}" style="cursor: pointer; font-weight: normal;">
                                            {{ $pTag->name }}
                                        </button>
                                    @empty
                                        <span class="text-muted small">No tags used yet</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($kind !== 'blog' || \App\Support\ModuleManager::enabled('blog.featured_image'))
                @include('admin.partials.cms-image', ['imageField' => 'image', 'imageValue' => $post?->image, 'imageLabel' => $kind === 'banners' ? 'Banner image' : 'Featured image'])
            @endif
            @if($kind === 'blog' && \App\Support\ModuleManager::enabled('blog.banner_image'))
                @include('admin.partials.cms-image', ['imageField' => 'banner_image', 'imageValue' => $post?->banner_image, 'imageLabel' => 'Banner image'])
            @endif
            @if($kind === 'banners')
                @include('admin.partials.cms-image', ['imageField' => 'mobile_image', 'imageValue' => $post?->mobile_image, 'imageLabel' => 'Mobile banner image'])
            @endif
        </aside>
    </div>
</form>
@include('admin.media.modal')

@if($kind === 'blog')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ---- Tags Management in Sidebar Card ----
    const tagInput = document.getElementById('tag-input-field');
    const tagAddBtn = document.getElementById('btn-add-tag');
    const tagsContainer = document.getElementById('active-tags-container');
    const hiddenTagsInput = document.getElementById('tags-hidden-input');

    let currentTags = [];
    if (hiddenTagsInput && hiddenTagsInput.value.trim()) {
        currentTags = hiddenTagsInput.value.split(',').map(t => t.trim()).filter(Boolean);
    }

    function renderTags() {
        if (!tagsContainer) return;
        tagsContainer.innerHTML = '';
        currentTags.forEach((tag, idx) => {
            const pill = document.createElement('span');
            pill.className = 'badge bg-light text-dark border d-inline-flex align-items-center gap-1 py-1 px-2';
            pill.style.fontSize = '0.78rem';
            pill.innerHTML = `<span>${tag}</span><button type="button" class="btn-close ms-1" style="font-size:0.5rem;" aria-label="Remove tag"></button>`;
            pill.querySelector('button').addEventListener('click', () => {
                currentTags.splice(idx, 1);
                syncTags();
            });
            tagsContainer.appendChild(pill);
        });
    }

    function syncTags() {
        currentTags = [...new Set(currentTags.map(t => t.trim()).filter(Boolean))];
        if (hiddenTagsInput) hiddenTagsInput.value = currentTags.join(', ');
        renderTags();
    }

    function addFromInput() {
        if (!tagInput) return;
        const val = tagInput.value.trim();
        if (!val) return;
        const parts = val.split(',').map(t => t.trim()).filter(Boolean);
        parts.forEach(p => {
            if (!currentTags.includes(p)) currentTags.push(p);
        });
        tagInput.value = '';
        syncTags();
    }

    if (tagAddBtn) tagAddBtn.addEventListener('click', addFromInput);
    if (tagInput) {
        tagInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addFromInput();
            }
        });
    }

    document.querySelectorAll('.btn-popular-tag').forEach(btn => {
        btn.addEventListener('click', function () {
            const tag = this.dataset.tag;
            if (tag && !currentTags.includes(tag)) {
                currentTags.push(tag);
                syncTags();
            }
        });
    });

    renderTags();

    // ---- Most Used Category Proxy Sync ----
    document.querySelectorAll('.most-used-proxy').forEach(proxy => {
        proxy.addEventListener('change', function () {
            const slug = this.dataset.slug;
            const mainCheckbox = document.querySelector(`.cat-input[value="${slug}"]`);
            if (mainCheckbox) {
                mainCheckbox.checked = this.checked;
            }
        });
    });

    document.querySelectorAll('.cat-input').forEach(input => {
        input.addEventListener('change', function () {
            const slug = this.value;
            const proxy = document.querySelector(`.most-used-proxy[data-slug="${slug}"]`);
            if (proxy) {
                proxy.checked = this.checked;
            }
        });
    });

    // ---- Quick Add Category in Sidebar Card ----
    const quickAddCatBtn = document.getElementById('btn-add-quick-category');
    const newCatNameInput = document.getElementById('new-category-name');
    const newCatParentSelect = document.getElementById('new-category-parent');
    const catCheckboxesContainer = document.getElementById('category-checkboxes-container');

    if (quickAddCatBtn) {
        quickAddCatBtn.addEventListener('click', async function () {
            const name = newCatNameInput.value.trim();
            if (!name) return;
            const parentId = newCatParentSelect ? newCatParentSelect.value : null;

            quickAddCatBtn.disabled = true;
            quickAddCatBtn.textContent = 'Adding...';

            try {
                const res = await fetch('{{ route('admin.blog.categories.quick-create') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name: name, parent_id: parentId })
                });
                const data = await res.json();
                if (data.success && data.category) {
                    const slug = data.category.slug;
                    const catId = data.category.id;
                    let existing = document.querySelector(`.cat-input[value="${slug}"]`);
                    if (existing) {
                        existing.checked = true;
                    } else {
                        const div = document.createElement('div');
                        div.className = 'form-check mb-1';
                        div.innerHTML = `<input class="form-check-input cat-input" type="checkbox" name="categories[]" value="${slug}" id="cat-${catId}" checked>
                                         <label class="form-check-label small" for="cat-${catId}">${data.category.name}</label>`;
                        catCheckboxesContainer.prepend(div);
                    }
                    newCatNameInput.value = '';
                    const collapseEl = document.getElementById('newCategoryArea');
                    if (collapseEl && window.bootstrap) {
                        bootstrap.Collapse.getInstance(collapseEl)?.hide();
                    }
                }
            } catch (err) {
                console.error('Failed to quick create category:', err);
            } finally {
                quickAddCatBtn.disabled = false;
                quickAddCatBtn.textContent = 'Add New Category';
            }
        });
    }
});
</script>
@endif
@endsection
