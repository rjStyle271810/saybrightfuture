@php
    $paths = [
        'media' => 'M14 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-6M17 5h6m-3-3v6M3 16l5-5 4 4 3-3 6 6M8 8h.01',
        'visual' => 'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Zm13 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'code' => 'm8 6-6 6 6 6m8-12 6 6-6 6m-3-15-2 18',
        'undo' => 'M9 14 4 9l5-5M4 9h10a6 6 0 0 1 0 12',
        'redo' => 'm15 14 5-5-5-5m5 5H10a6 6 0 0 0 0 12',
        'bold' => 'M7 4h6a4 4 0 0 1 0 8H7m0 0h7a4 4 0 0 1 0 8H7V4',
        'italic' => 'M12 4h7M5 20h7m-3 0 6-16',
        'underline' => 'M6 4v7a6 6 0 0 0 12 0V4M4 21h16',
        'insertUnorderedList' => 'M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01',
        'insertOrderedList' => 'M10 6h10m-10 6h10m-10 6h10M4 4h1v4M4 8h2m-2 3h2v1l-2 2h2m-2 3h2v4H4m1-2h1',
        'justifyLeft' => 'M4 5h16M4 10h11M4 15h16M4 20h11',
        'justifyCenter' => 'M4 5h16M7 10h10M4 15h16M7 20h10',
        'justifyRight' => 'M4 5h16m-11 5h11M4 15h16m-11 5h11',
        'removeFormat' => 'M4 5h14m-7 0-5 14m-3 0h6m5-5 6 6m0-6-6 6',
        'link' => 'm10 13 4-4m-1-2 2-2a4 4 0 0 1 6 6l-2 2m-8 4-2 2a4 4 0 1 1-6-6l2-2',
        'fullscreen' => 'M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5',
        'exit-fullscreen' => 'M4 9h5V4m6 0v5h5m0 6h-5v5m-6 0v-5H4',
    ];
@endphp
<svg class="rich-editor-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$icon] }}"/></svg>
