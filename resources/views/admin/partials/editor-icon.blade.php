@php
    $icons = [
        'media' => 'fa-images',
        'visual' => 'fa-eye',
        'code' => 'fa-code',
        'undo' => 'fa-rotate-left',
        'redo' => 'fa-rotate-right',
        'bold' => 'fa-bold',
        'italic' => 'fa-italic',
        'underline' => 'fa-underline',
        'insertUnorderedList' => 'fa-list-ul',
        'insertOrderedList' => 'fa-list-ol',
        'justifyLeft' => 'fa-align-left',
        'justifyCenter' => 'fa-align-center',
        'justifyRight' => 'fa-align-right',
        'removeFormat' => 'fa-eraser',
        'link' => 'fa-link',
        'fullscreen' => 'fa-expand',
        'exit-fullscreen' => 'fa-compress',
    ];
    $faClass = $icons[$icon] ?? 'fa-circle';
@endphp
<i class="fa-solid {{ $faClass }} rich-editor-icon" aria-hidden="true"></i>
