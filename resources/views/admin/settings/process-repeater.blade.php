<fieldset class="mb-4" data-process-repeater>
    <legend class="h6 mb-2">Process steps</legend>
    <input type="hidden" name="steps_present" value="1" data-track-changes>
    @php
        $steps = old('steps_present')
            ? old('steps', [])
            : \App\Support\ProcessSteps::fromSettings($values);
    @endphp
    <div class="d-grid gap-2" data-process-rows>
        @foreach($steps as $index => $step)
            @include('admin.settings.process-step', ['index' => $index, 'step' => $step])
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-outline-brand mt-2" data-process-add>Add step</button>
    <template data-process-template>
        @include('admin.settings.process-step', ['index' => '__INDEX__', 'step' => []])
    </template>
</fieldset>
@push('scripts')
<script src="{{ asset('backend/assets/js/process-repeater.js') }}" defer></script>
@endpush
