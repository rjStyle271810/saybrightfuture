@extends('layouts.admin')
@section('title', $sections[$section]['label'])
@section('page-title', $sections[$section]['label'])
@section('content')
@include('admin.settings.tabs')
<form class="apex-card" method="POST" action="{{ route('admin.settings.update', ['section' => $section]) }}">
    @csrf
    <div class="apex-card-body">
        <p class="text-muted">These settings update the section wherever it appears. Leave a field blank to use the existing website copy.</p>
        @if($section === 'faq')
            <p>Questions and answers come from the <a href="{{ route('admin.faqs.index') }}">FAQs module</a>. Edit them there.</p>
        @endif
        @foreach($sections[$section]['fields'] as $key => $label)
            @php($value = old($key, $values[$section.'_'.$key] ?? null))
            @if($key === 'button_label')
                @include('admin.partials.link-field', [
                    'label' => 'Section button', 'labelName' => 'button_label', 'urlName' => 'button_url',
                    'linkLabel' => $value, 'linkUrl' => old('button_url', $values[$section.'_button_url'] ?? null),
                ])
            @elseif($key === 'button_url')
                @continue
            @elseif($key === 'image')
                @include('admin.partials.cms-image', ['imageField' => $key, 'imageValue' => $value, 'imageLabel' => $label])
            @else
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="{{ $key }}">{{ $label }}</label>
                    @if(str_ends_with($key, 'content'))
                        <textarea class="form-control" rows="3" id="{{ $key }}" name="{{ $key }}">{{ $value }}</textarea>
                    @else
                        <input class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ $value }}" maxlength="255">
                    @endif
                </div>
            @endif
        @endforeach
        @if($section === 'process')
            @include('admin.settings.process-repeater')
        @endif
        <button type="submit" class="btn btn-brand">Save section</button>
    </div>
</form>
@if(isset($sections[$section]['fields']['image'])) @include('admin.media.modal') @endif
@endsection
