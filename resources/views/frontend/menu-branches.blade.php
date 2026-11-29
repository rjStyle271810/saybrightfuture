@php
    $depth = $depth ?? 2;
    $isFooter = $isFooter ?? false;
    $isMobile = $isMobile ?? false;
@endphp

@foreach($menuItemsByParent->get($parentId, []) as $link)
    @if($isMobile)
        @if($menuItemsByParent->has($link->id))
            <div class="mobile-nav-group" data-depth="{{ $depth }}">
                <div class="mobile-nav-row">
                    <a class="mobile-nav-link"
                       href="{{ $link->resolved_url }}"
                       target="{{ $link->target }}"
                       @if($link->target === '_blank') rel="noopener noreferrer" @endif
                       {!! request()->url() == $link->resolved_url ? 'aria-current="page"' : '' !!}>{{ $link->title }}</a>
                    <button type="button"
                            class="mobile-nav-toggle"
                            aria-expanded="false"
                            aria-label="Toggle {{ $link->title }} submenu">
                        <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                            <path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <div class="mobile-nav-submenu{{ ($depth + 1) >= 3 ? ' is-depth-3' : '' }}" data-depth="{{ $depth + 1 }}" hidden>
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => false, 'isMobile' => true])
                </div>
            </div>
        @else
            <a class="mobile-nav-link"
               href="{{ $link->resolved_url }}"
               target="{{ $link->target }}"
               @if($link->target === '_blank') rel="noopener noreferrer" @endif
               {!! request()->url() == $link->resolved_url ? 'aria-current="page"' : '' !!}>{{ $link->title }}</a>
        @endif
    @elseif($isFooter)
        <li>
            <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
            @if($menuItemsByParent->has($link->id))
                <ul class="footer-submenu">
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => true, 'isMobile' => false])
                </ul>
            @endif
        </li>
    @else
        @if($menuItemsByParent->has($link->id))
            <details class="nav-submenu">
                <summary>{{ $link->title }}</summary>
                <div class="dropdown-sub{{ $depth >= 3 ? ' is-depth-3' : '' }}" data-depth="{{ $depth }}">
                    @if($link->resolved_url !== '#')
                        <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
                    @endif
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => false, 'isMobile' => false])
                </div>
            </details>
        @else
            <a href="{{ $link->resolved_url }}" target="{{ $link->target }}">{{ $link->title }}</a>
        @endif
    @endif
@endforeach
