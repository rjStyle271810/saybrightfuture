@extends('layouts.admin')

@section('title', 'Custom Fields (ACF)')
@section('page-title', 'Advanced Custom Fields (ACF)')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div class="d-flex align-items-center gap-3">
        <h4 class="fw-bold m-0">Field Groups</h4>
        <a href="{{ route('admin.acf.create') }}" class="btn btn-sm btn-brand d-inline-flex align-items-center gap-1">
            <span>+ Add Field Group</span>
        </a>
    </div>
    <form method="GET" action="{{ route('admin.acf.index') }}" class="d-flex align-items-center gap-2">
        @if($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="search" name="s" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search field groups..." style="width: 220px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary">Search Field Groups</button>
    </form>
</div>

{{-- WordPress-Style Status Tabs --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <ul class="nav nav-pills gap-1 small">
        <li class="nav-item">
            <a class="nav-link py-1 px-2.5 {{ $status === 'all' ? 'active btn-brand text-white' : 'text-secondary' }}"
               href="{{ route('admin.acf.index') }}">All <span class="opacity-75">({{ $counts['all'] }})</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-1 px-2.5 {{ $status === 'active' ? 'active btn-brand text-white' : 'text-secondary' }}"
               href="{{ route('admin.acf.index', ['status' => 'active']) }}">Active <span class="opacity-75">({{ $counts['active'] }})</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-1 px-2.5 {{ $status === 'inactive' ? 'active btn-brand text-white' : 'text-secondary' }}"
               href="{{ route('admin.acf.index', ['status' => 'inactive']) }}">Inactive <span class="opacity-75">({{ $counts['inactive'] }})</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-1 px-2.5 {{ $status === 'trash' ? 'active btn-brand text-white' : 'text-secondary' }}"
               href="{{ route('admin.acf.index', ['status' => 'trash']) }}">Trash <span class="opacity-75">({{ $counts['trash'] }})</span></a>
        </li>
    </ul>

    <div class="d-flex align-items-center gap-2">
        <select id="acfBulkSelect" class="form-select form-select-sm" style="width: 170px;">
            <option value="">Bulk actions</option>
            @if($status === 'trash')
                <option value="restore">Restore</option>
                <option value="force_delete">Delete Permanently</option>
            @else
                <option value="activate">Activate</option>
                <option value="deactivate">Deactivate</option>
                <option value="trash">Move to Trash</option>
            @endif
        </select>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="submitAcfBulkAction()">Apply</button>
    </div>
</div>

<form id="acfBulkForm" method="POST" action="{{ route('admin.acf.bulk-action') }}" class="d-none">
    @csrf
    <input type="hidden" name="bulk_action" id="acfBulkActionInput">
    <div id="acfBulkIdsContainer"></div>
</form>

<div class="apex-card">
    <div class="apex-table-container">
        @if($fieldGroups->isEmpty())
            <div class="text-center py-5">
                <div class="mb-3">
                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" class="text-muted" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zM9 9h6M9 13h4M9 17h2"></path></svg>
                </div>
                <h6 class="fw-bold">No Field Groups Found</h6>
                <p class="text-muted small mb-3">Create custom field groups to attach fields to Pages, Services, FAQs, Categories/Tags, or Options Pages.</p>
                <a href="{{ route('admin.acf.create') }}" class="btn btn-sm btn-brand">+ Add Field Group</a>
            </div>
        @else
            <table class="table apex-table align-middle mb-0 acf-wp-list-table">
                <thead>
                    <tr>
                        <th style="width: 36px;" class="ps-3">
                            <input type="checkbox" class="form-check-input" id="acfSelectAll" onchange="toggleAcfSelectAll(this)">
                        </th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Key</th>
                        <th>Location</th>
                        <th class="text-center">Fields</th>
                        <th class="text-end pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fieldGroups as $group)
                        @php
                            $locationLabels = [];
                            foreach (($group->location_rules ?? []) as $rGroup) {
                                foreach ($rGroup as $rule) {
                                    $p = $rule['param'] ?? '';
                                    $v = $rule['value'] ?? '';
                                    if ($p === 'page') {
                                        $locationLabels[] = ['icon' => '📄', 'text' => 'Pages (' . $v . ')'];
                                    } elseif ($p === 'post_type') {
                                        $locationLabels[] = ['icon' => '📑', 'text' => ucfirst($v)];
                                    } elseif ($p === 'taxonomy') {
                                        $locationLabels[] = ['icon' => '🏷️', 'text' => str_replace('_', ' ', ucfirst($v))];
                                    } elseif ($p === 'options_page') {
                                        $optTitle = $optionsPagesMap[$v] ?? str_replace('_', ' ', ucwords($v, '_'));
                                        $locationLabels[] = ['icon' => '⚙️', 'text' => $optTitle];
                                    }
                                }
                            }
                        @endphp
                        <tr class="acf-group-row">
                            <td class="ps-3">
                                <input type="checkbox" class="form-check-input acf-row-check" value="{{ $group->id }}">
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($status === 'trash')
                                        <span class="fw-bold text-dark">{{ $group->title }}</span>
                                    @else
                                        <a href="{{ route('admin.acf.edit', $group) }}" class="fw-bold text-decoration-none text-brand">
                                            {{ $group->title }}
                                        </a>
                                    @endif
                                    @if(!$group->is_active)
                                        <span class="badge bg-secondary-subtle text-secondary small">— Inactive</span>
                                    @endif
                                </div>
                                <div class="acf-row-actions small mt-1">
                                    @if($status === 'trash')
                                        <form method="POST" action="{{ route('admin.acf.restore', $group->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link p-0 text-decoration-none small text-brand">Restore</button>
                                        </form>
                                        <span class="text-muted mx-1">|</span>
                                        <form method="POST" action="{{ route('admin.acf.force-delete', $group->id) }}" class="d-inline" onsubmit="event.preventDefault(); showCustomConfirm('Delete Permanently', 'Permanently delete this field group?', () => this.submit());">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-decoration-none small text-danger">Delete Permanently</button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.acf.edit', $group) }}" class="text-decoration-none text-secondary">Edit</a>
                                        <span class="text-muted mx-1">|</span>
                                        <form method="POST" action="{{ route('admin.acf.duplicate', $group) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link p-0 text-decoration-none small text-secondary">Duplicate</button>
                                        </form>
                                        <span class="text-muted mx-1">|</span>
                                        <form method="POST" action="{{ route('admin.acf.destroy', $group) }}" class="d-inline" onsubmit="event.preventDefault(); showCustomConfirm('Move to Trash', 'Move this field group to Trash?', () => this.submit());">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-decoration-none small text-danger">Trash</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td class="text-muted small">
                                {{ $group->description ? Str::limit($group->description, 60) : '—' }}
                            </td>
                            <td>
                                <code class="small text-secondary">{{ $group->key }}</code>
                            </td>
                            <td>
                                @if(!empty($locationLabels))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(collect($locationLabels)->unique('text')->take(3) as $loc)
                                            <span class="badge bg-light text-dark border fw-normal small">
                                                {{ $loc['icon'] }} {{ $loc['text'] }}
                                            </span>
                                        @endforeach
                                        @if(count($locationLabels) > 3)
                                            <span class="badge bg-light text-muted border fw-normal small">+{{ count($locationLabels) - 3 }} more</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">All Screens</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-body-secondary text-body border fw-semibold px-2 py-1">{{ $group->fields_count }}</span>
                            </td>
                            <td class="text-end pe-3">
                                @if($status !== 'trash')
                                    <form method="POST" action="{{ route('admin.acf.toggle', $group) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm p-0 border-0" title="Click to toggle status">
                                            <span class="status-pill {{ $group->is_active ? 'published' : 'draft' }}">
                                                ● {{ $group->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Trashed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<style>
.acf-wp-list-table .acf-row-actions {
    opacity: 0.75;
    transition: opacity 0.15s ease;
}
.acf-wp-list-table tr:hover .acf-row-actions {
    opacity: 1;
}
</style>

<script>
function toggleAcfSelectAll(master) {
    document.querySelectorAll('.acf-row-check').forEach(cb => cb.checked = master.checked);
}

function submitAcfBulkAction() {
    const action = document.getElementById('acfBulkSelect').value;
    const checked = Array.from(document.querySelectorAll('.acf-row-check:checked')).map(cb => cb.value);
    if (!action || checked.length === 0) return;

    document.getElementById('acfBulkActionInput').value = action;
    const container = document.getElementById('acfBulkIdsContainer');
    container.innerHTML = '';
    checked.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        container.appendChild(input);
    });
    document.getElementById('acfBulkForm').submit();
}
</script>
@endsection
