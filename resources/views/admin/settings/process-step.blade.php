<div class="border rounded p-3" data-process-row>
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start">
        <label class="flex-grow-1">
            <span class="form-label fw-semibold d-block">Title</span>
            <input class="form-control" name="steps[{{ $index }}][title]" maxlength="255" value="{{ $step['title'] ?? '' }}">
        </label>
        <button type="button" class="btn btn-sm btn-outline-danger" data-process-remove>Remove step</button>
    </div>
    <label class="d-block mt-2">
        <span class="form-label fw-semibold d-block">Content</span>
        <textarea class="form-control" name="steps[{{ $index }}][content]" rows="2" maxlength="10000">{{ $step['content'] ?? '' }}</textarea>
    </label>
</div>
