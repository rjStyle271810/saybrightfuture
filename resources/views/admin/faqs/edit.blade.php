@extends('layouts.admin')

@php
    $matchingGroups = $matchingGroups ?? collect();
    $fieldValues = $fieldValues ?? [];
@endphp

@section('title', $faq?->question ?? 'Add FAQ')
@section('page-title', $faq?->question ?? 'Add FAQ')

@section('content')
<form method="POST" action="{{ $faq?->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
    @csrf
    @if($faq?->exists) @method('PUT') @endif
    <div class="cms-editor-layout">
        <div>
            <div class="apex-card mb-4">
                <div class="apex-card-body">
                    <label for="question" class="form-label fw-semibold">Title</label>
                    <input class="form-control form-control-lg mb-3" id="question" name="question"
                           value="{{ old('question', $faq?->question) }}" maxlength="255" required>
                    @include('admin.partials.classic-editor', ['editorName' => 'answer', 'editorValue' => $faq?->answer, 'editorRequired' => true, 'editorMedia' => false])
                </div>
            </div>

            @if(isset($matchingGroups) && $matchingGroups->isNotEmpty())
                @include('admin.acf.metabox', ['matchingGroups' => $matchingGroups, 'fieldValues' => $fieldValues ?? []])
            @endif
        </div>
        <aside class="apex-card">
            <div class="apex-card-header"><h2 class="h6 mb-0">Publish</h2></div>
            <div class="apex-card-body d-grid gap-2">
                <label for="status" class="fw-semibold">Status</label>
                <select name="status" id="status" class="form-select">
                    @foreach(['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $faq?->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label for="sort_order" class="fw-semibold">Display order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $faq?->sort_order ?? 1) }}">

                @include('admin.partials.publish-dates', ['record' => $faq, 'showTrending' => true])
                <button type="submit" class="btn btn-brand">{{ $faq?->exists ? 'Update' : 'Save' }}</button>
            </div>
        </aside>
    </div>
</form>

@include('admin.media.modal')
@endsection
