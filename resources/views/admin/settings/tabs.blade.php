<nav class="nav nav-pills content-editor-tabs gap-2 mb-3" aria-label="Settings sections">
    <a class="nav-link @if(empty($section)) active @endif" href="{{ route('admin.settings.index') }}">General</a>
    @foreach($sections as $key => $definition)
        <a class="nav-link @if(($section ?? null) === $key) active @endif" href="{{ route('admin.settings.index', ['section' => $key]) }}">{{ $definition['label'] }}</a>
    @endforeach
</nav>
