<div class="publish-dates">
    <label class="form-label fw-semibold" for="published_at">Publish Date</label>
    @php($publishDate = $record?->published_at ?? ($record?->status === 'published' ? $record->created_at : null))
    <input class="form-control" type="datetime-local" name="published_at" id="published_at"
           value="{{ old('published_at', $publishDate?->format('Y-m-d\TH:i')) }}" aria-describedby="publish-date-help">
    <div id="publish-date-help" class="small text-muted mt-1">
        {{ config('app.timezone') }}. With Published selected, a future date schedules the post.
    </div>
    <div class="mt-3">
        <div class="fw-semibold">Update Date</div>
        <time class="small text-muted d-block" @if($record?->updated_at) datetime="{{ $record->updated_at->toIso8601String() }}" @endif>
            {{ $record?->updated_at?->format('M j, Y g:i A') ?? 'After first save' }}
        </time>
    </div>
    @if($showTrending ?? false)
        <div class="mt-3 pt-3 border-top">
            <input type="hidden" name="is_trending" value="0">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_trending" name="is_trending" value="1"
                       @checked(old('is_trending', $record?->is_trending ?? false))>
                <label class="form-check-label fw-semibold" for="is_trending">
                    Trending (Show on Homepage)
                </label>
            </div>
            <div class="small text-muted mt-1">Checked items are displayed on the public homepage.</div>
        </div>
    @endif
</div>
