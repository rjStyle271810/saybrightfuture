@php
    $depth = $depth ?? 2;
    $isFooter = $isFooter ?? false;
    $isMobile = $isMobile ?? false;
@endphp

@foreach($menuItemsByParent->get($parentId, []) as $link)
    @php
        $hasChildren = $menuItemsByParent->has($link->id);
        $isActive = $link->isCurrentUrl();
        $isParentActive = $hasChildren && $link->hasActiveDescendant($menuItemsByParent);
        $liClasses = ['menu-item'];
        if ($isMobile && $hasChildren) {
            $liClasses[] = 'mobile-nav-group';
        }
        if ($hasChildren) {
            $liClasses[] = 'children';
            $liClasses[] = 'menu';
        }
        if ($isActive) {
            $liClasses[] = 'active';
        }
        if ($isParentActive) {
            $liClasses[] = 'parent-active';
        }
        if (filled($link->css_class)) {
            $liClasses[] = $link->css_class;
        }
        $liClassAttr = implode(' ', $liClasses);
    @endphp

    @if($isMobile)
        @if($hasChildren)
            <li class="{{ $liClassAttr }}" data-depth="{{ $depth }}">
                <div class="mobile-nav-row">
                    <a class="mobile-nav-link"
                       href="{{ $link->resolved_url }}"
                       target="{{ $link->target }}"
                       @if($link->target === '_blank') rel="noopener noreferrer" @endif
                       @if($isActive) aria-current="page" @endif>{{ $link->title }}</a>
                    <button type="button"
                            class="mobile-nav-toggle"
                            aria-expanded="false"
                            aria-label="Toggle {{ $link->title }} submenu">
                        <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                            <path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <ul class="mobile-nav-submenu submenu{{ ($depth + 1) >= 3 ? ' is-depth-3' : '' }}" data-depth="{{ $depth + 1 }}" hidden>
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => false, 'isMobile' => true])
                </ul>
            </li>
        @else
            <li class="{{ $liClassAttr }}" data-depth="{{ $depth }}">
                <a class="mobile-nav-link"
                   href="{{ $link->resolved_url }}"
                   target="{{ $link->target }}"
                   @if($link->target === '_blank') rel="noopener noreferrer" @endif
                   @if($isActive) aria-current="page" @endif>{{ $link->title }}</a>
            </li>
        @endif
    @elseif($isFooter)
        <li class="{{ $liClassAttr }}">
            <a href="{{ $link->resolved_url }}"
               target="{{ $link->target }}"
               @if($link->target === '_blank') rel="noopener noreferrer" @endif
               @if($isActive) aria-current="page" @endif>{{ $link->title }}</a>
            @if($hasChildren)
                <ul class="footer-submenu submenu">
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => true, 'isMobile' => false])
                </ul>
            @endif
        </li>
    @else
        <li class="{{ $liClassAttr }}">
            <a href="{{ $link->resolved_url }}"
               target="{{ $link->target }}"
               @if($link->target === '_blank') rel="noopener noreferrer" @endif
               @if($isActive) aria-current="page" @endif>
                <span>{{ $link->title }}</span>
                @if($hasChildren && $depth === 1)
                    <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                        <path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                @endif
            </a>
            @if($hasChildren)
                <ul class="{{ $depth === 1 ? 'dropdown' : 'dropdown-sub' }} submenu{{ $depth >= 3 ? ' is-depth-3' : '' }}" data-depth="{{ $depth }}">
                    @include('frontend.menu-branches', ['parentId' => $link->id, 'depth' => $depth + 1, 'isFooter' => false, 'isMobile' => false])
                </ul>
            @endif
        </li>
    @endif
@endforeach
