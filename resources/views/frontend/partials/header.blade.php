@if(!empty($site_brand['announcement']))
  <div class="announcement-bar" style="background: var(--ink, #143e38); color: #fff; text-align: center; padding: 7px 16px; font-size: 0.85rem; font-weight: 500; letter-spacing: 0.01em;">
    {{ $site_brand['announcement'] }}
  </div>
@endif

<header class="site-header">
  <div class="header-row wrap">
    <a class="brand" href="{{ route('home') }}">
      @if(!empty($site_brand['logo_url']))
        <img src="{{ $site_brand['logo_url'] }}" alt="{{ $site_brand['site_name'] ?? '' }}" style="height: 36px; width: auto;">
      @endif
      @if(!empty($site_brand['site_name']))
        <span>{{ Str::endsWith($site_brand['site_name'], ' Support') ? Str::beforeLast($site_brand['site_name'], ' Support') : $site_brand['site_name'] }}@if(Str::endsWith($site_brand['site_name'], ' Support'))<small>Support</small>@endif</span>
      @endif
    </a>
    <nav class="nav" id="navigation" aria-label="Main navigation">
      @php($headerItemsByParent = isset($headerMenu) && $headerMenu->items ? $headerMenu->items->groupBy(fn ($item) => $item->parent_id ?? 0) : collect())
      @if($headerItemsByParent->has(0))
        @foreach($headerItemsByParent->get(0) as $item)
          @if($headerItemsByParent->has($item->id))
            <details>
              <summary>
                <span>{{ $item->title }}</span>
                <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                  <path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </summary>
              <div class="dropdown">
                @if($item->resolved_url !== '#')
                  <a href="{{ $item->resolved_url }}" target="{{ $item->target }}">{{ $item->title }}</a>
                @endif
                @include('frontend.menu-branches', ['menuItemsByParent' => $headerItemsByParent, 'parentId' => $item->id, 'depth' => 0, 'isFooter' => false])
              </div>
            </details>
          @else
            <a href="{{ $item->resolved_url }}" target="{{ $item->target }}" {!! request()->url() == $item->resolved_url ? 'aria-current="page"' : '' !!}>{{ $item->title }}</a>
          @endif
        @endforeach
      @endif
    </nav>
    <div class="header-actions">
      @if(!empty($site_brand['phone']))
        <a class="phone" href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="m7 3 3 4-2.1 2.5a13 13 0 0 0 6.6 6.6L17 14l4 3-1.3 3c-.3.7-1 1-1.7 1C10 20.5 3.5 14 3 6c0-.7.3-1.4 1-1.7L7 3Z"/>
          </svg>{{ $site_brand['phone'] }}
        </a>
      @endif
      @if(!empty($site_brand['header_cta']) && is_array($site_brand['header_cta']) && !empty($site_brand['header_cta']['url']) && !empty($site_brand['header_cta']['title']))
        <a class="button" href="{{ $site_brand['header_cta']['url'] }}"@if(!empty($site_brand['header_cta']['target'])) target="{{ $site_brand['header_cta']['target'] }}"@if($site_brand['header_cta']['target'] === '_blank') rel="noopener noreferrer"@endif @endif>{{ $site_brand['header_cta']['title'] }}</a>
      @endif
      <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="navigation">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>
