@php
    $footerBrandName = $site_brand['site_name'] ?? null;
    $footerPhoneDisplay = $site_brand['phone'] ?? null;
    $footerPhoneRaw = $site_brand['phone_raw'] ?? null;
    $footerEmail = $site_brand['email'] ?? null;
    $footerAddress = $site_brand['office_address'] ?? null;
    $footerServiceArea = $site_brand['service_area'] ?? null;
    $footerAbn = $site_brand['abn'] ?? null;
    $footerAcn = $site_brand['acn'] ?? null;
    $footerTagline = $site_brand['footer_tagline'] ?? null;
    $footerIntro = $site_brand['footer_intro'] ?? null;
    $copyrightNotice = $site_brand['footer_copyright'] ?? null;

    $socialFollow = is_array($site_brand['social_follow'] ?? null) ? $site_brand['social_follow'] : [];
@endphp

<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a class="brand" href="{{ route('home') }}">
          <span class="brand-mark" aria-hidden="true">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="M4 13h16M7 13a5 5 0 0 1 10 0M12 3v3m-7.1-.1L7 8m12.1-2.1L17 8M6 17h12m-9 4h6"/>
            </svg>
          </span>
          @if(!empty($footerBrandName))
            <span>{{ Str::endsWith($footerBrandName, ' Support') ? Str::beforeLast($footerBrandName, ' Support') : $footerBrandName }}@if(Str::endsWith($footerBrandName, ' Support'))<small>Support</small>@endif</span>
          @endif
        </a>
        @if(!empty($footerTagline))
          <p><strong>{{ $footerTagline }}</strong></p>
        @endif
        @if(!empty($footerIntro))
          <p>{{ $footerIntro }}</p>
        @endif
        @if(count($socialFollow) > 0)
          <div class="footer-social" aria-label="Social media links" style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.85rem;">
            @foreach($socialFollow as $social)
              @php
                $linkData = $social['links'] ?? null;
                $socialUrl = is_array($linkData) ? ($linkData['url'] ?? '') : (is_string($linkData) ? $linkData : '');
                $socialTitle = is_array($linkData) && !empty($linkData['title']) ? $linkData['title'] : 'Follow us';
                $socialTarget = is_array($linkData) && !empty($linkData['target']) ? $linkData['target'] : '_blank';
                $socialIcon = is_string($social['icon'] ?? null) ? trim($social['icon']) : '';
              @endphp
              @if(!empty($socialUrl))
                <a href="{{ $socialUrl }}"
                   target="{{ $socialTarget }}"
                   @if($socialTarget === '_blank') rel="noopener noreferrer" @endif
                   aria-label="{{ $socialTitle }}"
                   title="{{ $socialTitle }}"
                   style="display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 50%; background: rgba(255, 255, 255, 0.12); color: #fff; text-decoration: none;">
                  @if(!empty($socialIcon) && (preg_match('/\.(svg|png|jpe?g|webp|gif|ico)(\?.*)?$/i', $socialIcon) || str_contains($socialIcon, '/')))
                    <img src="{{ Str::startsWith($socialIcon, ['http://', 'https://']) ? $socialIcon : asset($socialIcon) }}" alt="" width="18" height="18" style="display: block; object-fit: contain;">
                  @elseif(!empty($socialIcon) && str_contains($socialIcon, 'fa-'))
                    <i class="{{ $socialIcon }}" aria-hidden="true"></i>
                  @else
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <circle cx="12" cy="12" r="10"></circle>
                      <line x1="2" y1="12" x2="22" y2="12"></line>
                      <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                  @endif
                </a>
              @endif
            @endforeach
          </div>
        @endif
      </div>
      <div class="footer-col">
        <button type="button" class="footer-col-toggle" aria-expanded="false"><span>{{ $footerQuickMenu->name ?? 'Navigation' }}</span><svg class="footer-col-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="footer-col-body">
          <ul>
            @if(isset($footerQuickMenu) && $footerQuickMenu->items && $footerQuickMenu->items->count())
              @include('frontend.menu-branches', ['menuItemsByParent' => $footerQuickMenu->items->groupBy(fn ($item) => $item->parent_id ?? 0), 'parentId' => 0, 'depth' => 0, 'isFooter' => true])
            @else
              <li><a href="{{ route('home') }}">Home</a></li>
              <li><a href="{{ route('about') }}">About Us</a></li>
              <li><a href="{{ route('approach') }}">Our Approach</a></li>
              <li><a href="{{ route('faqs') }}">FAQs</a></li>
              <li><a href="{{ route('contact') }}">Contact Us</a></li>
            @endif
          </ul>
        </div>
      </div>
      <div class="footer-col">
        <button type="button" class="footer-col-toggle" aria-expanded="false"><span>{{ $footerServicesMenu->name ?? 'Our Services' }}</span><svg class="footer-col-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="footer-col-body">
          <ul>
            @if(isset($footerServicesMenu) && $footerServicesMenu->items && $footerServicesMenu->items->count())
              @include('frontend.menu-branches', ['menuItemsByParent' => $footerServicesMenu->items->groupBy(fn ($item) => $item->parent_id ?? 0), 'parentId' => 0, 'depth' => 0, 'isFooter' => true])
            @else
              <li><a href="{{ route('services.accommodation') }}">Accommodation Support</a></li>
              <li><a href="{{ route('services.cleaning') }}">Cleaning Services</a></li>
              <li><a href="{{ route('contact') }}">Make an Enquiry</a></li>
            @endif
          </ul>
        </div>
      </div>
      @if(!empty($footerAddress) || !empty($footerServiceArea) || !empty($footerPhoneDisplay) || !empty($footerEmail))
        <div class="footer-col">
          <button type="button" class="footer-col-toggle" aria-expanded="false"><span>Office</span><svg class="footer-col-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          <div class="footer-col-body">
            @if(!empty($footerAddress))
              <p>{{ $footerAddress }}</p>
            @endif
            @if(!empty($footerServiceArea))
              <p>Serving {{ $footerServiceArea }}.</p>
            @endif
            @if(!empty($footerPhoneDisplay))
              <p><strong>Phone:</strong> <a href="tel:{{ $footerPhoneRaw }}">{{ $footerPhoneDisplay }}</a></p>
            @endif
            @if(!empty($footerEmail))
              <p><strong>Email:</strong> <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a></p>
            @endif
          </div>
        </div>
      @endif
    </div>
    <div class="footer-bottom">
      <div>
        @if(!empty($footerBrandName))
          &copy; {{ date('Y') }} {{ $footerBrandName }}.
        @endif
        @if(!empty($footerAbn) || !empty($footerAcn))
          @if(!empty($footerAbn))ABN: {{ $footerAbn }}@endif
          @if(!empty($footerAbn) && !empty($footerAcn)) | @endif
          @if(!empty($footerAcn))ACN: {{ $footerAcn }}@endif.
        @endif
        @if(!empty($copyrightNotice))
          {{ $copyrightNotice }}
        @endif
      </div>
      <div>
        <a href="{{ route('privacy') }}">Privacy Policy</a> &bull; <a href="{{ route('blog.index') }}">Blog</a> &bull;
        <a href="{{ route('admin.dashboard') }}">Staff Portal</a>
      </div>
    </div>
  </div>
</footer>
