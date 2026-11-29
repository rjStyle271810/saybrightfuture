<div class="seo-editor" data-seo-editor
     data-site="{{ \App\Models\Setting::get('site_name', 'Sayo Bright Future Support') }}"
     data-site-root="{{ url('/') }}"
     data-published-url="{{ $record?->slug ? \App\Support\ContentPermalink::url($record) : '' }}"
     data-base-url="{{ url($isService ? '/services' : '/') }}"
     data-default-image="{{ asset($isService ? ($record?->image ?: 'frontend/assets/images/hero.jpg') : 'frontend/assets/images/hero.jpg') }}">
    <section class="seo-section">
        <h3 class="seo-section-heading">Focus keyphrase</h3>
        <div class="seo-section-body">
            <label class="form-label" for="meta_keywords">Focus keyphrase</label>
            <input class="form-control" id="meta_keywords" name="meta_keywords"
                   maxlength="255" value="{{ old('meta_keywords', $record?->meta_keywords) }}">
        </div>
    </section>

    <section class="seo-section">
        <h3 class="seo-section-heading">Search appearance</h3>
        <div class="seo-section-body d-grid gap-3">
            <div class="seo-preview" aria-label="Search result preview">
                <div class="small mb-2">{{ \App\Models\Setting::get('site_name', 'Sayo Bright Future Support') }}</div>
                <div class="small text-muted text-break" data-search-url></div>
                <div class="seo-preview-title" data-search-title></div>
                <p class="small mt-1 mb-0" data-search-description></p>
            </div>
            <div>
                <label class="form-label" for="meta_title">SEO title</label>
                <input class="form-control" id="meta_title" name="meta_title" maxlength="255"
                       value="{{ old('meta_title', $record?->meta_title) }}">
            </div>
            @unless($slugInMainEditor ?? false)
            <div>
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" id="slug" @if($record?->exists) readonly @else name="slug" maxlength="255" placeholder="Generated from the title if left blank" @endif
                       value="{{ old('slug', $record?->slug) }}">
            </div>
            @endunless
            <div>
                <label class="form-label" for="meta_description">Meta description</label>
                <textarea class="form-control" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $record?->meta_description) }}</textarea>
            </div>
        </div>
    </section>

    @include('admin.partials.seo-share-section')

    <section class="seo-section">
        <h3 class="seo-section-heading">Canonical URL</h3>
        <div class="seo-section-body">
            <label class="form-label" for="canonical_url">Canonical URL override</label>
            <input class="form-control" id="canonical_url" name="canonical_url" maxlength="255"
                   value="{{ old('canonical_url', $record?->canonical_url) }}" placeholder="Uses the published URL if left blank">
        </div>
    </section>
</div>

@push('scripts')
<script src="{{ asset('backend/assets/js/admin-seo-editor.js') }}?v={{ filemtime(public_path('backend/assets/js/admin-seo-editor.js')) }}"></script>
@endpush
