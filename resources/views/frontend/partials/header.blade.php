@if(!empty($site_brand['announcement']))
  <div class="announcement-bar" style="background: var(--ink, #143e38); color: #fff; text-align: center; padding: 7px 16px; font-size: 0.85rem; font-weight: 500; letter-spacing: 0.01em;">
    {{ $site_brand['announcement'] }}
  </div>
@endif

<header class="site-header">
  <div class="header-row wrap">
    <a class="brand" href="{{ route('home') }}">
      @if(!empty($site_brand['logo_url']))
        <img src="{{ $site_brand['logo_url'] }}" alt="{{ $site_brand['site_name'] ?? '' }}" width="36" height="36" style="height: 36px; width: auto;">
      @endif
      @if(!empty($site_brand['site_name']))
        <span>{{ Str::endsWith($site_brand['site_name'], ' Support') ? Str::beforeLast($site_brand['site_name'], ' Support') : $site_brand['site_name'] }}@if(Str::endsWith($site_brand['site_name'], ' Support'))<small>Support</small>@endif</span>
      @endif
    </a>
    <nav class="nav" id="navigation" aria-label="Main navigation">
      @php
        $headerItemsByParent = isset($headerMenu) && $headerMenu->items ? $headerMenu->items->groupBy(fn ($item) => $item->parent_id ?? 0) : collect();
      @endphp
      @if($headerItemsByParent->has(0))
        <ul class="nav-list">
          @include('frontend.menu-branches', ['menuItemsByParent' => $headerItemsByParent, 'parentId' => 0, 'depth' => 1, 'isFooter' => false, 'isMobile' => false])
        </ul>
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
        @php
          $ctaTarget = $site_brand['header_cta']['target'] ?? '';
          $ctaTitle = $site_brand['header_cta']['title'];
          $isGetInTouch = str_contains(strtolower($ctaTitle), 'get in touch') || str_starts_with($site_brand['header_cta']['url'], '#get-in-touch');
        @endphp
        <a class="button" href="{{ $site_brand['header_cta']['url'] }}" @if($isGetInTouch) data-open-inquiry-modal data-form-name="Get In Touch Form" @endif @if($ctaTarget !== '') target="{{ $ctaTarget }}" @endif @if($ctaTarget === '_blank') rel="noopener noreferrer" @endif>{{ $ctaTitle }}</a>
      @endif
      <button class="menu-toggle" id="mobileNavOpen" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNavDrawer">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>

<div class="mobile-nav-backdrop" id="mobileNavBackdrop" hidden></div>
<aside class="mobile-drawer" id="mobileNavDrawer" aria-label="Mobile navigation" aria-hidden="true">
  <div class="mobile-drawer-header">
    <a class="brand" href="{{ route('home') }}">
      @if(!empty($site_brand['logo_url']))
        <img src="{{ $site_brand['logo_url'] }}" alt="{{ $site_brand['site_name'] ?? '' }}" width="36" height="36" style="height: 36px; width: auto;">
      @endif
      @if(!empty($site_brand['site_name']))
        <span>{{ Str::endsWith($site_brand['site_name'], ' Support') ? Str::beforeLast($site_brand['site_name'], ' Support') : $site_brand['site_name'] }}@if(Str::endsWith($site_brand['site_name'], ' Support'))<small>Support</small>@endif</span>
      @endif
    </a>
    <button type="button" class="mobile-drawer-close" id="mobileNavClose" aria-label="Close menu">
      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
  </div>

  <nav class="mobile-drawer-body" aria-label="Mobile navigation menu">
    @if($headerItemsByParent->has(0))
      <ul class="mobile-nav-list">
        @include('frontend.menu-branches', ['menuItemsByParent' => $headerItemsByParent, 'parentId' => 0, 'depth' => 1, 'isFooter' => false, 'isMobile' => true])
      </ul>
    @endif
  </nav>

  @if(!empty($site_brand['social_follow']) && is_array($site_brand['social_follow']))
    <div class="mobile-drawer-footer">
      <p class="mobile-drawer-social-title">Social Follow</p>
      @include('frontend.partials.social-links', ['variant' => 'mobile'])
    </div>
  @endif
</aside>
