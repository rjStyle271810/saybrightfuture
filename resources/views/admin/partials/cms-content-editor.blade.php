@php
    $groups = $matchingGroups ?? collect();
    $slug = $record?->slug;
    $origSlug = $record?->original_slug ?? $slug;
    $tpl = $record?->template ?? 'default';
    $isStructuredPage = !$isService && (
        in_array($origSlug, ['home', 'about', 'our-approach', 'contact', 'faqs'], true)
        || in_array($tpl, ['home', 'about', 'approach', 'contact', 'faqs'], true)
    );
    $permalink = $slug ? \App\Support\ContentPermalink::url($record) : null;
@endphp
<div class="apex-card mb-3">
    @if($permalink)
        <div class="apex-card-header">
            <h2 class="h6 mb-0">Content</h2>
            <a class="btn btn-sm btn-outline-brand d-inline-flex align-items-center gap-2" href="{{ $permalink }}" target="_blank" rel="noopener">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M13 5h6v6m0-6-9 9m7-1v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h5"/></svg>
                View
            </a>
        </div>
    @endif
    <div class="apex-card-body">
        <label class="form-label fw-semibold" for="title">Title</label>
        <input class="form-control form-control-lg fw-semibold" id="title" name="title"
               value="{{ old('title', $record?->title) }}" maxlength="255" required>
        <div class="mt-2 cms-permalink">
            @if(!$isService && $slug === 'home')
                <span class="small text-muted"><strong>Permalink</strong> {{ route('home') }}</span>
            @elseif($record?->exists)
                <div class="small text-muted text-break"><strong>Permalink</strong> {{ $permalink }}</div>
                <details class="mt-1" @error('slug') open @enderror>
                    <summary class="small">Edit slug</summary>
                    <label class="visually-hidden" for="slug">Permalink slug</label>
                    <div class="input-group input-group-sm mt-1">
                        <span class="input-group-text">{{ \App\Support\ContentPermalink::prefix($record) }}</span>
                        <input class="form-control" id="slug" name="slug" maxlength="191"
                               value="{{ old('slug', \App\Support\ContentPermalink::editableSlug($record)) }}">
                    </div>
                </details>
            @else
                <label class="form-label small fw-semibold" for="slug">Permalink slug</label>
                <div class="input-group">
                    <span class="input-group-text">{{ rtrim(url($isService ? 'services' : '/'), '/').'/' }}</span>
                    <input class="form-control" id="slug" name="slug" maxlength="191" value="{{ old('slug') }}"
                           placeholder="Generated from the title if blank">
                </div>
            @endif
        </div>
        @if($isService)
            <div class="mt-3">
                <label class="form-label fw-semibold" for="short_description">Summary</label>
                <textarea class="form-control" id="short_description" name="short_description" rows="2">{{ old('short_description', $record?->short_description) }}</textarea>
            </div>
        @endif
        @if($isStructuredPage)
            <input type="hidden" name="content" value="{{ old('content', $record?->content) }}">
        @else
            @if(!$isService)
                <div class="mt-3">
                    <label class="form-label fw-semibold" for="banner_content">Banner Content</label>
                    <textarea class="form-control" id="banner_content" name="banner_content" rows="2" placeholder="Short intro text displayed inside the top page banner (below the title)">{{ old('banner_content', trim(strip_tags((string) $record?->banner_content))) }}</textarea>
                    <div class="form-text">Displayed inside the top hero banner. Main page body content below appears in its own section under the banner.</div>
                </div>
            @endif
            <div class="mt-3">
                @include('admin.partials.classic-editor', ['editorName' => $isService ? 'full_description' : 'content', 'editorValue' => $isService ? $record?->full_description : $record?->content])
            </div>
        @endif
    </div>
</div>

<div class="apex-card">
    <div class="apex-card-header p-2">
        <div class="nav nav-pills content-editor-tabs gap-1 flex-wrap" role="tablist" aria-label="Content sections">
            @foreach($groups as $group)
                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-bs-toggle="pill" data-bs-target="#cms-group-{{ $group->id }}" aria-controls="cms-group-{{ $group->id }}">{{ $group->title }}</button>
            @endforeach
            <button class="nav-link {{ $groups->isEmpty() ? 'active' : '' }}" type="button" role="tab" aria-selected="{{ $groups->isEmpty() ? 'true' : 'false' }}" data-bs-toggle="pill" data-bs-target="#cms-seo" aria-controls="cms-seo">SEO &amp; Social Media</button>
        </div>
    </div>
    <div class="apex-card-body tab-content">
        @foreach($groups as $group)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="cms-group-{{ $group->id }}" role="tabpanel">
                @include('admin.acf.metabox', ['matchingGroups' => collect([$group])])
            </div>
        @endforeach
        <div class="tab-pane fade {{ $groups->isEmpty() ? 'show active' : '' }}" id="cms-seo" role="tabpanel">
            @include('admin.partials.seo-editor', ['slugInMainEditor' => true])
        </div>
    </div>
</div>
