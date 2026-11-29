@extends('layouts.admin')

@section('title', 'Module Management')
@section('page-title', 'Module Management')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Module Management</h1>
        <p class="text-muted small mb-0">Enable or disable CMS modules and sub-features across the admin dashboard and public website. Disabled routes return a 404 page.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.modules.update') }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
        @foreach($definitions as $moduleKey => $meta)
            @php $isEnabled = $states[$moduleKey] ?? true; @endphp
            <div class="col-md-6 col-xl-4">
                <div class="apex-card h-100" data-module-card="{{ $moduleKey }}">
                    <div class="apex-card-header d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h6 fw-bold mb-0">{{ $meta['label'] }}</h2>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input module-master-toggle" type="checkbox" role="switch"
                                   id="mod_{{ $moduleKey }}" name="modules[{{ $moduleKey }}]" value="1"
                                   data-module-key="{{ $moduleKey }}"
                                   @checked($isEnabled)>
                        </div>
                    </div>
                    <div class="apex-card-body">
                        <p class="text-muted small mb-3">{{ $meta['description'] }}</p>

                        @if(!empty($meta['features']))
                            <div class="border-top pt-3 d-grid gap-2 module-features-list" data-features-for="{{ $moduleKey }}">
                                @foreach($meta['features'] as $featureKey => $featureLabel)
                                    @php $featureEnabled = $states[$featureKey] ?? true; @endphp
                                    <label class="form-check d-flex align-items-center justify-content-between gap-2 mb-0 px-2 py-1 rounded bg-light" style="cursor: pointer;">
                                        <span class="small fw-semibold">{{ $featureLabel }}</span>
                                        <input class="form-check-input m-0 module-feature-toggle" type="checkbox"
                                               name="modules[{{ $featureKey }}]" value="1"
                                               @checked($featureEnabled)
                                               @disabled(!$isEnabled)>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="small text-muted fst-italic">No sub-features</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-brand px-4">Save Module Settings</button>
    </div>
</form>

@push('scripts')
<script>
document.querySelectorAll('.module-master-toggle').forEach(toggle => {
    const sync = () => {
        const list = document.querySelector(`[data-features-for="${toggle.dataset.moduleKey}"]`);
        if (!list) return;
        list.style.opacity = toggle.checked ? '1' : '0.45';
        list.querySelectorAll('.module-feature-toggle').forEach(cb => {
            cb.disabled = !toggle.checked;
        });
    };
    sync();
    toggle.addEventListener('change', sync);
});
</script>
@endpush
@endsection
