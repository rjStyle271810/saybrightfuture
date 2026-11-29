@foreach($menuItemsByParent->get($parentId, []) as $link)
    @if($isFooter)
        <li>
            <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
            @if($menuItemsByParent->has($link->id))
                <ul class="footer-submenu">
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1])
                </ul>
            @endif
        </li>
    @else
        @if($menuItemsByParent->has($link->id))
            <details class="nav-submenu">
                <summary>{{ $link->title }}</summary>
                <div class="dropdown-sub">
                    @if($link->resolved_url !== '#')
                        <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
                    @endif
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1])
                </div>
            </details>
        @else
            <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
        @endif
    @endif
@endforeach
