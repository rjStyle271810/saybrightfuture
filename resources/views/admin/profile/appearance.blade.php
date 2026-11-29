<form method="POST" action="{{ route('admin.profile.appearance') }}" class="apex-card mb-4" id="appearanceForm">
    @csrf
    <div class="apex-card-header">
        <h2 class="h6 fw-bold m-0">Appearance</h2>
    </div>
    <div class="apex-card-body p-4">
        @php
            $selectedTheme = old('theme', $user->adminTheme());
            $selectedMode = old('display_mode', $user->display_mode ?? 'light');
            $colorFields = [
                'body' => ['Page background', '#ece9f7'],
                'surface' => ['Card background', '#ffffff'],
                'button' => ['Accent', '#90347f'],
                'text' => ['Text', '#0f172a'],
            ];
        @endphp
        <fieldset class="appearance-section">
            <legend>Color scheme</legend>
            @foreach (config('admin-themes') as $group => $presets)
                <h3 class="appearance-group">{{ $group }}</h3>
                <div class="appearance-options">
                    @foreach ($presets as $key => $preset)
                        <label class="appearance-option">
                            <input type="radio" name="theme" value="{{ $key }}" @checked($selectedTheme === $key)>
                            <span>{{ $preset[0] }}</span>
                            <span class="appearance-swatch" aria-hidden="true" style="--swatch: {{ $key === 'default' ? 'var(--admin-default-gradient)' : (isset($preset[2]) ? 'linear-gradient(105deg, '.$preset[1].', '.$preset[2].')' : $preset[1]) }}"></span>
                        </label>
                    @endforeach
                </div>
            @endforeach
        </fieldset>

        <fieldset class="appearance-section">
            <legend>Custom colors</legend>
            <label class="d-inline-flex align-items-center gap-2 mb-3">
                <input type="radio" name="theme" value="custom" id="appearance-custom" @checked($selectedTheme === 'custom')>
                Use custom colors
            </label>
            <div class="row g-3">
                @foreach ($colorFields as $key => [$label, $fallback])
                    @php($value = old('colors.'.$key, $user->custom_admin_colors[$key] ?? $fallback))
                    <label class="col-6 col-xl-3">
                        <span class="d-block small fw-semibold mb-1">{{ $label }}</span>
                        <input class="form-control form-control-color" type="color" name="colors[{{ $key }}]" value="{{ $value }}" data-color="{{ $key }}">
                        <code>{{ $value }}</code>
                    </label>
                @endforeach
            </div>
            <div class="appearance-preview mt-3" id="customThemePreview">
                <div class="appearance-preview-inner">
                    <span>Sample text</span>
                    <span class="appearance-preview-button">Sample button</span>
                </div>
            </div>
        </fieldset>

        <fieldset class="appearance-section">
            <legend>Display mode</legend>
            <div class="d-flex flex-wrap gap-3">
                @foreach (['light' => 'Light', 'dark' => 'Dark'] as $mode => $label)
                    <label class="d-inline-flex align-items-center gap-2">
                        <input type="radio" name="display_mode" value="{{ $mode }}" @checked($selectedMode === $mode)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <button class="btn btn-brand" type="submit">Save appearance</button>
    </div>
</form>
