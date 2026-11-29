@php
    $selectedCategories = old('categories', $record?->categoryNames() ?? ['general']);
    $serviceTerms = \App\Models\Term::where('taxonomy', 'service_category')->orderBy('name')->get();
    $termSlugs = $serviceTerms->pluck('slug')->all();
    foreach (['general', 'accommodation', 'cleaning'] as $fallbackSlug) {
        if (!in_array($fallbackSlug, $termSlugs, true)) {
            $serviceTerms->push((object) [
                'id' => 'fallback-' . $fallbackSlug,
                'slug' => $fallbackSlug,
                'name' => \Illuminate\Support\Str::headline($fallbackSlug),
            ]);
        }
    }
    $mostUsedCats = $serviceTerms->take(8);
@endphp

<div class="apex-card mb-3" data-editor-panel="categories">
    <div class="apex-card-header d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0">Categories</h2>
    </div>
    <div class="apex-card-body p-3">
        <ul class="nav nav-tabs nav-tabs-sm border-bottom mb-2" id="serviceCategoryTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active py-1 px-2 small" id="service-all-cats-tab" data-bs-toggle="tab" data-bs-target="#service-all-cats" type="button" role="tab">All Categories</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-1 px-2 small" id="service-most-used-tab" data-bs-toggle="tab" data-bs-target="#service-most-used-cats" type="button" role="tab">Most Used</button>
            </li>
        </ul>
        <div class="tab-content" id="serviceCategoryTabContent">
            <div class="tab-pane fade show active category-checklist" id="service-all-cats" role="tabpanel" style="max-height: 190px; overflow-y: auto;">
                <div id="service-category-checkboxes-container">
                    @foreach($serviceTerms as $cat)
                        <div class="form-check mb-1">
                            <input class="form-check-input service-cat-input" type="checkbox" name="categories[]" value="{{ $cat->slug }}" id="service-cat-{{ $cat->id }}" @checked(in_array($cat->slug, $selectedCategories, true))>
                            <label class="form-check-label small" for="service-cat-{{ $cat->id }}">{{ $cat->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane fade category-checklist" id="service-most-used-cats" role="tabpanel" style="max-height: 190px; overflow-y: auto;">
                @foreach($mostUsedCats as $mCat)
                    <div class="form-check mb-1">
                        <input class="form-check-input service-most-used-proxy" type="checkbox" data-slug="{{ $mCat->slug }}" id="service-most-cat-{{ $mCat->id }}" @checked(in_array($mCat->slug, $selectedCategories, true))>
                        <label class="form-check-label small" for="service-most-cat-{{ $mCat->id }}">{{ $mCat->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-3 pt-2 border-top">
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-primary" data-bs-toggle="collapse" data-bs-target="#newServiceCategoryArea" aria-expanded="false">
                + Add Category
            </button>
            <div class="collapse mt-2" id="newServiceCategoryArea">
                <div class="mb-2">
                    <input type="text" id="new-service-category-name" class="form-control form-control-sm" placeholder="New Category Name">
                </div>
                <div class="mb-2">
                    <select id="new-service-category-parent" class="form-select form-select-sm">
                        <option value="">&mdash; Parent Category &mdash;</option>
                        @foreach($serviceTerms as $pCat)
                            @if(is_int($pCat->id))
                                <option value="{{ $pCat->id }}">{{ $pCat->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <button type="button" id="btn-add-quick-service-category" class="btn btn-sm btn-outline-secondary w-100">Add New Category</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.service-most-used-proxy').forEach(proxy => {
        proxy.addEventListener('change', function () {
            const target = document.querySelector(`.service-cat-input[value="${this.dataset.slug}"]`);
            if (target) target.checked = this.checked;
        });
    });

    const addBtn = document.getElementById('btn-add-quick-service-category');
    const nameInput = document.getElementById('new-service-category-name');
    const parentSelect = document.getElementById('new-service-category-parent');
    const container = document.getElementById('service-category-checkboxes-container');

    if (addBtn && nameInput && container) {
        addBtn.addEventListener('click', async function () {
            const name = nameInput.value.trim();
            if (!name) return;
            const parentId = parentSelect ? parentSelect.value : null;

            addBtn.disabled = true;
            addBtn.textContent = 'Adding...';
            try {
                const res = await fetch('{{ route('admin.terms.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name,
                        taxonomy: 'service_category',
                        parent_id: parentId || null
                    })
                });
                const data = await res.json();
                if (data.success && data.term) {
                    const slug = data.term.slug;
                    const termId = data.term.id;
                    const existing = document.querySelector(`.service-cat-input[value="${slug}"]`);
                    if (existing) {
                        existing.checked = true;
                    } else {
                        const div = document.createElement('div');
                        div.className = 'form-check mb-1';
                        div.innerHTML = `<input class="form-check-input service-cat-input" type="checkbox" name="categories[]" value="${slug}" id="service-cat-${termId}" checked>
                                         <label class="form-check-label small" for="service-cat-${termId}">${data.term.name}</label>`;
                        container.prepend(div);
                    }
                    nameInput.value = '';
                    const collapseEl = document.getElementById('newServiceCategoryArea');
                    if (collapseEl && window.bootstrap) {
                        bootstrap.Collapse.getInstance(collapseEl)?.hide();
                    }
                }
            } catch (err) {
                console.error('Failed to add service category:', err);
            } finally {
                addBtn.disabled = false;
                addBtn.textContent = 'Add New Category';
            }
        });
    }
});
</script>
@endpush
