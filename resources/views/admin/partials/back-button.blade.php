@php
    $sizeClass = !empty($sm) ? ' btn-admin-back--sm' : '';
    $extraClass = !empty($class) ? ' ' . $class : '';
@endphp
<a href="{{ $url }}" class="btn-admin-back{{ $sizeClass }}{{ $extraClass }}">
    <svg class="btn-admin-back-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="19" y1="12" x2="5" y2="12"/>
        <polyline points="12 19 5 12 12 5"/>
    </svg>
    <span>{{ $label ?? 'Back' }}</span>
</a>
