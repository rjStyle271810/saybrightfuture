@php
    $editorId = $editorId ?? $editorName;
    $oldKey = str_replace(['[', ']'], ['.', ''], $editorName);
    $editorText = old($oldKey, $editorValue);
@endphp
@if(!($hideEditorLabel ?? false))
    <label class="form-label fw-semibold" for="{{ $editorId }}">{{ $editorLabel ?? 'Content' }}</label>
@endif
<div class="classic-editor border rounded" data-media-base="{{ rtrim(asset('/'), '/').'/' }}">
    <div class="rich-editor-toolbar" data-rich-controls hidden>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            @if($editorMedia ?? true)
                <button type="button" class="btn btn-sm btn-outline-brand" data-rich-media>@include('admin.partials.editor-icon', ['icon' => 'media']) <span>Add media</span></button>
                <input type="hidden" id="{{ $editorId }}-rich-media">
            @endif
            <div class="btn-group btn-group-sm ms-auto" aria-label="Editor view">
                <button type="button" class="btn btn-outline-secondary" data-rich-mode="visual" aria-pressed="true">@include('admin.partials.editor-icon', ['icon' => 'visual']) <span>Visual</span></button>
                <button type="button" class="btn btn-outline-secondary" data-rich-mode="code" aria-pressed="false">@include('admin.partials.editor-icon', ['icon' => 'code']) <span>Code</span></button>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-1" data-rich-format role="toolbar" aria-label="Text formatting">
            <button type="button" class="btn btn-sm btn-outline-secondary rich-editor-icon-button" data-rich-command="undo" title="Undo" aria-label="Undo">@include('admin.partials.editor-icon', ['icon' => 'undo'])</button>
            <button type="button" class="btn btn-sm btn-outline-secondary rich-editor-icon-button" data-rich-command="redo" title="Redo" aria-label="Redo">@include('admin.partials.editor-icon', ['icon' => 'redo'])</button>
            <select class="form-select form-select-sm w-auto" data-rich-block aria-label="Paragraph format">
                <option value="p">Paragraph</option>
                @for($level = 1; $level <= 6; $level++)
                    <option value="h{{ $level }}">Heading {{ $level }}</option>
                @endfor
                <option value="blockquote">Quote</option>
            </select>
            @foreach(['bold' => 'Bold', 'italic' => 'Italic', 'underline' => 'Underline', 'insertUnorderedList' => 'Bullets', 'insertOrderedList' => 'Numbered list', 'justifyLeft' => 'Align left', 'justifyCenter' => 'Center', 'justifyRight' => 'Align right', 'removeFormat' => 'Clear format'] as $command => $label)
                <button type="button" class="btn btn-sm btn-outline-secondary rich-editor-icon-button" data-rich-command="{{ $command }}" title="{{ $label }}" aria-label="{{ $label }}">@include('admin.partials.editor-icon', ['icon' => $command])</button>
            @endforeach
            <button type="button" class="btn btn-sm btn-outline-secondary rich-editor-icon-button" data-rich-link title="Insert link" aria-label="Insert link">@include('admin.partials.editor-icon', ['icon' => 'link'])</button>
            <button type="button" class="btn btn-sm btn-outline-secondary rich-editor-icon-button ms-auto" data-rich-fullscreen aria-pressed="false" title="Full screen" aria-label="Full screen">
                <span data-fullscreen-enter>@include('admin.partials.editor-icon', ['icon' => 'fullscreen'])</span>
                <span data-fullscreen-exit hidden>@include('admin.partials.editor-icon', ['icon' => 'exit-fullscreen'])</span>
            </button>
        </div>
        <div class="mt-2" data-rich-link-fields hidden>
            <label class="form-label" for="{{ $editorId }}-link">Link destination</label>
            <div class="input-group">
                <input id="{{ $editorId }}-link" class="form-control" placeholder="https://example.com">
                <button type="button" class="btn btn-outline-brand" data-rich-link-apply>Apply link</button>
            </div>
        </div>
    </div>
    <div class="rich-editor-visual" contenteditable="true" role="textbox" aria-label="Visual content"
         aria-multiline="true" data-rich-visual hidden>{!! \App\Support\RichText::render($editorText) !!}</div>
    <textarea class="form-control border-0" id="{{ $editorId }}" name="{{ $editorName }}" rows="{{ $editorRows ?? 9 }}" @if($editorRequired ?? false) required @endif>{{ $editorText }}</textarea>
    <div class="rich-editor-status small text-muted" data-rich-status hidden></div>
</div>
@once
    @push('scripts')
        <script src="{{ asset('backend/assets/js/classic-editor.js') }}?v={{ filemtime(public_path('backend/assets/js/classic-editor.js')) }}" defer></script>
    @endpush
@endonce
