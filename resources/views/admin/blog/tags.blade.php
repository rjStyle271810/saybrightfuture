@extends('layouts.admin')

@section('title', 'Tags')
@section('page-title', 'Tags')

@section('content')
<div class="row g-4">
    <!-- Left Column: Add Tag (Matching Image 3) -->
    <div class="col-lg-4">
        <div class="apex-card">
            <div class="apex-card-header">
                <h2 class="h6 mb-0 fw-bold">Add Tag</h2>
            </div>
            <div class="apex-card-body p-3">
                <form method="POST" action="{{ route('admin.blog.tags.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-name">Name</label>
                        <input type="text" id="tag-name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="191">
                        <small class="text-muted d-block mt-1">The name is how it appears on your site.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-slug">Slug</label>
                        <input type="text" id="tag-slug" name="slug" class="form-control" value="{{ old('slug') }}" maxlength="191">
                        <small class="text-muted d-block mt-1">The &ldquo;slug&rdquo; is the URL-friendly version of the name. It is usually all lowercase and contains only letters, numbers, and hyphens.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tag-description">Description</label>
                        <textarea id="tag-description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        <small class="text-muted d-block mt-1">The description is not prominent by default; however, some themes may show it.</small>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2">Add Tag</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Tags Table (Matching Image 3) -->
    <div class="col-lg-8">
        <div class="apex-card">
            <div class="apex-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <form method="GET" action="{{ route('admin.blog.tags') }}" class="d-flex align-items-center gap-2">
                    <input type="text" name="s" class="form-control form-control-sm" placeholder="Search tags..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
                    @if($search)
                        <a href="{{ route('admin.blog.tags') }}" class="btn btn-sm btn-link text-decoration-none">Clear</a>
                    @endif
                </form>
                <div class="text-muted small">
                    {{ $tags->total() }} {{ Str::plural('item', $tags->total()) }}
                </div>
            </div>

            <div class="apex-card-body p-0">
                <div class="table-responsive">
                    <table class="table apex-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 32px;" class="ps-3">
                                    <input type="checkbox" class="form-check-input" id="select-all-tags">
                                </th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col" style="width: 40px;" title="SEO status">
                                    <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;" title="SEO Good"></span>
                                </th>
                                <th scope="col" style="width: 40px;" title="Readability status">
                                    <span class="d-inline-block rounded-circle bg-secondary" style="width: 8px; height: 8px;" title="Readability OK"></span>
                                </th>
                                <th scope="col">Slug</th>
                                <th scope="col" class="text-end pe-3">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tags as $tag)
                                @php
                                    $postCount = $tag->posts_count;
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <input type="checkbox" class="form-check-input tag-select-checkbox" value="{{ $tag->id }}">
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.blog.tags.edit', $tag) }}" class="fw-semibold text-decoration-none">
                                            {{ $tag->name }}
                                        </a>
                                        <div class="cms-row-actions d-flex flex-wrap align-items-center gap-2 mt-1 small">
                                            <a href="{{ route('admin.blog.tags.edit', $tag) }}">Edit</a>
                                            <form method="POST" action="{{ route('admin.blog.tags.destroy', $tag) }}" class="d-inline"
                                                  onsubmit="event.preventDefault(); showCustomConfirm('Delete tag?', 'Are you sure you want to delete this tag?', () => this.submit());">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 small">Delete</button>
                                            </form>
                                            <a href="{{ route('admin.blog.index', ['tag' => $tag->slug]) }}" title="View specific posts with this tag">View Posts</a>
                                        </div>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $tag->description ? Str::limit($tag->description, 50) : '&mdash;' }}
                                    </td>
                                    <td>
                                        <span class="d-inline-block rounded-circle bg-success" style="width: 9px; height: 9px;" title="Good"></span>
                                    </td>
                                    <td>
                                        <span class="d-inline-block rounded-circle bg-secondary" style="width: 9px; height: 9px;" title="OK"></span>
                                    </td>
                                    <td>
                                        <code class="text-muted" style="font-size: 0.82rem;">{{ $tag->slug }}</code>
                                    </td>
                                    <td class="text-end pe-3">
                                        @if($postCount > 0)
                                            <a href="{{ route('admin.blog.index', ['tag' => $tag->slug]) }}" class="badge bg-brand-subtle text-brand border text-decoration-none fw-bold px-2 py-1" title="View {{ $postCount }} {{ Str::plural('post', $postCount) }}">
                                                {{ $postCount }}
                                            </a>
                                        @else
                                            <span class="text-muted small">0</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No tags found. Create your first tag on the left.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($tags->hasPages())
                <div class="p-3 border-top">
                    {{ $tags->links('vendor.pagination.admin-compact') }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all-tags');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.tag-select-checkbox').forEach(cb => cb.checked = selectAll.checked);
        });
    }
});
</script>
@endsection
