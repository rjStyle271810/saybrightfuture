<section class="seo-section" data-share-section="og">
    <h3 class="seo-section-heading">Social appearance</h3>
    <div class="seo-section-body d-grid gap-3">
        <div class="seo-preview seo-share-preview">
            <img class="seo-share-image" data-share-image alt="">
            <div class="seo-share-copy">
                <div class="small text-muted text-break" data-share-url></div>
                <div class="seo-preview-title" data-share-title></div>
                <p class="small mb-0 mt-1" data-share-description></p>
            </div>
        </div>
        <p class="small text-muted mb-0">The social title, description and image also apply to X unless an existing override is set.</p>
        <div>
            <div class="form-label fw-semibold">Social image</div>
            @include('admin.partials.image-field', ['fieldName' => 'og_image', 'fieldId' => 'og_image',
                'fieldValue' => old('og_image', $record?->og_image), 'fieldLabel' => 'Social image'])
        </div>
        <div>
            <label class="form-label" for="og_title">Social title</label>
            <input class="form-control" id="og_title" name="og_title" maxlength="255" value="{{ old('og_title', $record?->og_title) }}">
        </div>
        <div>
            <label class="form-label" for="og_description">Social description</label>
            <textarea class="form-control" id="og_description" name="og_description" rows="3">{{ old('og_description', $record?->og_description) }}</textarea>
        </div>
        @php
            $xCard = old('twitter_card', $record?->twitter_card ?? 'summary_large_image');
            $xTitle = old('twitter_title', $record?->twitter_title);
            $xDescription = old('twitter_description', $record?->twitter_description);
            $xImage = old('twitter_image', $record?->twitter_image);
        @endphp
        @if($xCard === 'summary' || filled($xTitle) || filled($xDescription) || filled($xImage))
            <details class="seo-x-overrides">
                <summary>Existing X overrides</summary>
                <div class="d-grid gap-2 mt-2">
                    <p class="small text-muted mb-0">Clear an override to use the shared social value.</p>
                    <div>
                        <label class="form-label" for="twitter_title">X title</label>
                        <input class="form-control" id="twitter_title" name="twitter_title" maxlength="255" value="{{ $xTitle }}">
                    </div>
                    <div>
                        <label class="form-label" for="twitter_description">X description</label>
                        <textarea class="form-control" id="twitter_description" name="twitter_description" rows="2">{{ $xDescription }}</textarea>
                    </div>
                    <div>
                        <div class="form-label fw-semibold">X image</div>
                        @include('admin.partials.image-field', ['fieldName' => 'twitter_image', 'fieldId' => 'twitter_image',
                            'fieldValue' => $xImage, 'fieldLabel' => 'X image'])
                    </div>
                    <div>
                        <label class="form-label" for="twitter_card">X card type</label>
                        <select class="form-select" id="twitter_card" name="twitter_card">
                            <option value="summary_large_image" @selected($xCard === 'summary_large_image')>Large image</option>
                            <option value="summary" @selected($xCard === 'summary')>Summary</option>
                        </select>
                    </div>
                </div>
            </details>
        @endif
    </div>
</section>
