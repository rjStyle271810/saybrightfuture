@foreach($menuItemsByParent->get($parentId, []) as $item)
    <li class="menu-builder-item" data-id="{{ $item->id }}">
        <div class="menu-builder-row">
            <span class="menu-drag-handle" draggable="true" title="Drag to move" aria-hidden="true">&#8942;&#8942;</span>
            <button type="button" class="menu-item-toggle" aria-expanded="false" aria-controls="menu-item-{{ $item->id }}">
                <span class="menu-item-title">{{ $item->title }}</span>
                <small class="menu-sub-item text-muted" @if(!$item->parent_id) hidden @endif>Submenu item</small>
                <span class="menu-item-type">{{ ucfirst($item->type) }}</span>
                <span class="menu-item-arrow" aria-hidden="true"></span>
            </button>
        </div>
        <div class="menu-item-fields" id="menu-item-{{ $item->id }}" hidden>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="menu-label-{{ $item->id }}">Navigation label</label>
                <input class="form-control menu-label-input" id="menu-label-{{ $item->id }}"
                       value="{{ $item->title }}" maxlength="255" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="menu-class-{{ $item->id }}">CSS Classes (optional)</label>
                <input class="form-control menu-class-input" id="menu-class-{{ $item->id }}"
                       value="{{ $item->css_class }}" maxlength="255" placeholder="e.g. nav-highlight btn-cta">
            </div>
            <div class="row g-2 mb-3">
                <label class="col-sm-6">
                    <span class="form-label fw-semibold d-block">Menu parent</span>
                    <select class="form-select menu-parent-select" aria-label="Menu parent for {{ $item->title }}"></select>
                </label>
                <label class="col-sm-6">
                    <span class="form-label fw-semibold d-block">Menu order</span>
                    <select class="form-select menu-order-select" aria-label="Menu order for {{ $item->title }}"></select>
                </label>
            </div>
            <div class="small text-muted text-break mb-3">Destination: {{ $item->resolved_url }}</div>
            <button type="button" class="btn btn-sm btn-outline-danger menu-remove-item" data-remove-form="remove_item_{{ $item->id }}">Remove</button>
        </div>
        <ul class="menu-builder-list">
            @include('admin.menus.items', ['parentId' => $item->id])
        </ul>
    </li>
@endforeach
