@php
    $paths = [
        'refresh' => 'M20 11a8 8 0 1 0-2 6m2-6V5m0 6h-6',
        'search' => 'm20 20-4-4m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z',
        'sun' => 'M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M19 5l-1.5 1.5m-11 11L5 19m11-7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
        'moon' => 'M20 15a8 8 0 0 1-11-11 8.5 8.5 0 1 0 11 11Z',
        'palette' => 'M12 3a9 9 0 0 0 0 18h1a2 2 0 0 0 1.5-3.3 1.4 1.4 0 0 1 1.1-2.2H18a3 3 0 0 0 3-3A9 9 0 0 0 12 3ZM7.5 12h.01M9 7.5h.01M14 7h.01M17 11h.01',
        'settings' => 'M4 7h4m4 0h8M4 17h9m4 0h3M12 7a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm5 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z',
        'user' => 'M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
        'shield' => 'm12 22 4-2a8 8 0 0 0 4-7V5l-8-3-8 3v8a8 8 0 0 0 4 7l4 2Zm-3-10 2 2 4-4',
        'bell' => 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0',
        'logout' => 'M10 17l5-5-5-5m5 5H3m11-8h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5',
    ];
@endphp
<svg class="admin-tool-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$icon] }}"/>
</svg>
