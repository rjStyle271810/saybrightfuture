@php
    $selectedCategories = old('categories', $record?->categoryNames() ?? ['general']);
    $categoryOptions = array_unique(array_merge(['general', 'accommodation', 'cleaning'], $selectedCategories));
@endphp
<fieldset>
    <legend class="form-label fw-semibold fs-6">Categories</legend>
    <div class="d-flex flex-wrap gap-3">
        @foreach($categoryOptions as $category)
            <label class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category }}" @checked(in_array($category, $selectedCategories, true))>
                <span class="form-check-label">{{ Str::headline($category) }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
