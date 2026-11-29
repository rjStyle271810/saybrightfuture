@extends('layouts.admin')

@section('title', 'Navigation Menus')
@section('page-title', 'Navigation & Menus')

@section('content')
<!-- Menu Selector Strip -->
<div class="apex-card mb-4">
    <div class="apex-card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <form method="GET" action="{{ route('admin.menus.index') }}" class="d-flex align-items-center gap-2">
            <label class="small fw-bold text-uppercase text-secondary m-0">Select a menu to edit:</label>
            <select name="menu" class="form-select form-select-sm" style="width: 240px;">
                @foreach($menus as $m)
                    <option value="{{ $m->id }}" {{ ($currentMenu?->id === $m->id) ? 'selected' : '' }}>
                        {{ $m->name }} ({{ $m->location ?? 'Custom' }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center" style="min-height: 31px; line-height: 1;">Select</button>
        </form>

        <button type="button" class="btn btn-sm btn-brand" data-bs-toggle="collapse" data-bs-target="#createMenuBox">
            + Create New Menu
        </button>
    </div>
</div>

<!-- Create Menu Collapse Box -->
<div class="collapse mb-4" id="createMenuBox">
    <div class="apex-card">
        <div class="apex-card-header">
            <h6 class="fw-bold m-0">Create New Menu</h6>
        </div>
        <div class="apex-card-body p-3">
            <form method="POST" action="{{ route('admin.menus.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-secondary">Menu Name *</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Footer Secondary Menu" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Display Location</label>
                    <select name="location" class="form-select form-select-sm">
                        <option value="">None (Custom)</option>
                        <option value="header">Main Header Navigation</option>
                        <option value="footer_quick">Footer Column 1 (Quick Links)</option>
                        <option value="footer_services">Footer Column 2 (Services)</option>
                        <option value="footer_copyright">Footer Copyright Menu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-brand w-100">Create Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($currentMenu)
<details class="apex-card menu-screen-options mb-3">
    <summary class="fw-semibold">Screen options</summary>
    <div class="d-flex flex-wrap gap-3 pt-2">
        @foreach(['menuSourcePages' => 'Pages', 'menuSourceServices' => 'Services', 'menuSourceServiceCategories' => 'Service categories', 'menuSourceArticles' => 'Blog', 'menuSourceCategories' => 'Blog categories', 'menuSourceCustom' => 'Custom links'] as $panel => $label)
            <label class="d-inline-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input mt-0" data-menu-panel="{{ $panel }}" checked>
                {{ $label }}
            </label>
        @endforeach
    </div>
</details>
<div class="row g-4">
    <!-- Left Column: Add Menu Items Accordion -->
    <div class="col-lg-4">
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Add Menu Items</h6>
            </div>
            <div class="accordion accordion-flush" id="menuItemsAccordion">
                @foreach([
                    ['Pages', 'Pages', 'page', 'page_ids', $pages->pluck('title', 'id'), true],
                    ['Services', 'Services', 'service', 'service_ids', $services->pluck('title', 'id'), false],
                    ['ServiceCategories', 'Service categories', 'public-link', 'link_keys', collect($publicLinks['service_categories'])->map(fn ($link) => $link['title']), false],
                    ['Articles', 'Blog', 'article', 'article_ids', $articles->pluck('title', 'id'), false],
                    ['Categories', 'Blog categories', 'public-link', 'link_keys', collect($publicLinks['categories'])->map(fn ($link) => $link['title']), false],
                ] as [$panel, $title, $type, $field, $choices, $isOpen])
                    <div class="accordion-item" id="menuSource{{ $panel }}">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }} fw-bold small text-dark" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#acc{{ $panel }}"
                                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="acc{{ $panel }}">{{ $title }}</button>
                        </h2>
                        <div id="acc{{ $panel }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}" data-bs-parent="#menuItemsAccordion">
                            <div class="accordion-body p-3">
                                @if($choices->isEmpty())
                                    <p class="small text-muted mb-0">No published items to add.</p>
                                @else
                                    <form method="POST" action="{{ route('admin.menus.add-item', $currentMenu) }}">
                                        @csrf
                                        <input type="hidden" name="type" value="{{ $type }}">
                                        <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active py-1 px-2 small" data-bs-toggle="tab" data-bs-target="#tab_{{ $panel }}_recent" type="button" role="tab">Most Recent</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link py-1 px-2 small" data-bs-toggle="tab" data-bs-target="#tab_{{ $panel }}_all" type="button" role="tab">View All</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link py-1 px-2 small" data-bs-toggle="tab" data-bs-target="#tab_{{ $panel }}_search" type="button" role="tab">Search</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content mb-3">
                                            <div class="tab-pane fade show active overflow-auto" id="tab_{{ $panel }}_recent" style="max-height: 210px;">
                                                @foreach($choices->take(5) as $id => $label)
                                                    <label class="form-check d-flex align-items-center gap-2 mb-2" style="font-size: 0.92rem; cursor: pointer;">
                                                        <input class="form-check-input menu-item-chk mt-0" style="width: 1.05rem; height: 1.05rem;" type="checkbox" name="{{ $field }}[]" value="{{ $id }}">
                                                        <span class="form-check-label">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="tab-pane fade overflow-auto" id="tab_{{ $panel }}_all" style="max-height: 210px;">
                                                @foreach($choices as $id => $label)
                                                    <label class="form-check d-flex align-items-center gap-2 mb-2" style="font-size: 0.92rem; cursor: pointer;">
                                                        <input class="form-check-input menu-item-chk mt-0" style="width: 1.05rem; height: 1.05rem;" type="checkbox" name="{{ $field }}[]" value="{{ $id }}">
                                                        <span class="form-check-label">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="tab-pane fade" id="tab_{{ $panel }}_search">
                                                <input type="search" class="form-control form-control-sm mb-2" placeholder="Search {{ strtolower($title) }}..." oninput="menuFilterChoices(this)">
                                                <div class="overflow-auto menu-search-list" style="max-height: 175px;">
                                                    @foreach($choices as $id => $label)
                                                        <label class="form-check d-flex align-items-center gap-2 mb-2 menu-search-choice" style="font-size: 0.92rem; cursor: pointer;">
                                                            <input class="form-check-input menu-item-chk mt-0" style="width: 1.05rem; height: 1.05rem;" type="checkbox" name="{{ $field }}[]" value="{{ $id }}">
                                                            <span class="form-check-label">{{ $label }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                            <label class="d-inline-flex align-items-center gap-2 mb-0 text-brand fw-semibold" style="cursor: pointer; font-size: 0.92rem;">
                                                <input type="checkbox" class="form-check-input mt-0" style="width: 1.15rem; height: 1.15rem;" onchange="menuToggleSelectAll(this, 'acc{{ $panel }}')">
                                                <span>Select All</span>
                                            </label>
                                            <button type="submit" class="btn btn-sm btn-outline-brand">Add to Menu</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Custom Links Accordion -->
                <div class="accordion-item" id="menuSourceCustom">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold small text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#accCustom" aria-expanded="false" aria-controls="accCustom">
                            Custom Links
                        </button>
                    </h2>
                    <div id="accCustom" class="accordion-collapse collapse" data-bs-parent="#menuItemsAccordion">
                        <div class="accordion-body p-3">
                            <form method="POST" action="{{ route('admin.menus.add-item', $currentMenu) }}">
                                @csrf
                                <input type="hidden" name="type" value="custom">
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Link Text *</label>
                                    <input type="text" name="link_text" class="form-control form-control-sm" placeholder="e.g. Client Portal" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">URL *</label>
                                    <input type="text" name="link_url" class="form-control form-control-sm" placeholder="https://..." required>
                                </div>
                                <div class="d-flex justify-content-end pt-2 border-top">
                                    <button type="submit" class="btn btn-sm btn-outline-brand">Add to Menu</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Interactive Menu Structure (Drag & Drop Submenus) -->
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.menus.update', $currentMenu) }}" id="saveMenuForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="menu_structure" id="menuStructureInput">

            <div class="apex-card mb-4">
                <div class="apex-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold m-0">Menu structure</h6>
                        <small class="text-muted">Drag the handle up or down to reorder. Drag right onto an item to nest it. Drag left to move it out.</small>
                    </div>
                    <button type="submit" class="btn btn-sm btn-brand">Save Menu</button>
                </div>
                <div class="apex-card-body p-4">
                    <!-- Menu Settings Row -->
                    <div class="row g-3 mb-4 pb-3 border-bottom">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Menu name</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $currentMenu->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Theme Location</label>
                            <select name="location" class="form-select form-select-sm">
                                <option value="">None (Custom placement)</option>
                                <option value="header" {{ $currentMenu->location === 'header' ? 'selected' : '' }}>Main Header Navigation</option>
                                <option value="footer_quick" {{ $currentMenu->location === 'footer_quick' ? 'selected' : '' }}>Footer Column 1 (Quick Links)</option>
                                <option value="footer_services" {{ $currentMenu->location === 'footer_services' ? 'selected' : '' }}>Footer Column 2 (Services)</option>
                                <option value="footer_copyright" {{ $currentMenu->location === 'footer_copyright' ? 'selected' : '' }}>Footer Copyright Menu</option>
                            </select>
                        </div>
                    </div>

                    @php
                        $itemsById = $currentMenu->items->keyBy('id');
                        $menuItemsByParent = $currentMenu->items->groupBy(fn ($item) => $itemsById->has($item->parent_id) ? $item->parent_id : 0);
                    @endphp
                    <ul id="menuItemsTree" class="menu-builder-list">
                        @include('admin.menus.items', ['parentId' => 0])
                    </ul>
                    @if($currentMenu->items->isEmpty())
                        <p class="text-muted small my-3">Add items from the panels on the left to get started.</p>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-brand px-4">Save Menu</button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Hidden removal forms -->
        @foreach($currentMenu->items as $item)
            <form method="POST" action="{{ route('admin.menus.remove-item', $item) }}" id="remove_item_{{ $item->id }}" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script src="{{ asset('backend/assets/js/admin-menu-builder.js') }}" defer></script>
@endpush
@endsection