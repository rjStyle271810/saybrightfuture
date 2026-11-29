@php
    $socialList = is_array($site_brand['social_follow'] ?? null) ? $site_brand['social_follow'] : [];
    $variant = $variant ?? 'footer'; // 'footer' | 'mobile' | 'contact'
@endphp

@if(count($socialList) > 0)
  <div class="sbf-social-links sbf-social-links--{{ $variant }}" aria-label="Social media links">
    @foreach($socialList as $social)
      @php
        $linkData = $social['links'] ?? null;
        $socialUrl = is_array($linkData) ? ($linkData['url'] ?? '') : (is_string($linkData) ? $linkData : '');
        $socialIcon = strtolower(trim((string) ($social['icon'] ?? '')));
        $socialTitle = is_array($linkData) && !empty($linkData['title'])
            ? $linkData['title']
            : ($socialIcon ? ucfirst($socialIcon) : 'Follow us');
        $socialTarget = is_array($linkData) && !empty($linkData['target']) ? $linkData['target'] : '_blank';
      @endphp
      @if(!empty($socialUrl))
        <a class="sbf-social-btn"
           href="{{ $socialUrl }}"
           target="{{ $socialTarget }}"
           @if($socialTarget === '_blank') rel="noopener noreferrer" @endif
           aria-label="{{ $socialTitle }}"
           title="{{ $socialTitle }}">
          @if(str_contains($socialIcon, 'facebook'))
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          @elseif(str_contains($socialIcon, 'instagram'))
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          @elseif(str_contains($socialIcon, 'linkedin'))
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
          @elseif(str_contains($socialIcon, 'twitter') || $socialIcon === 'x')
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          @elseif(str_contains($socialIcon, 'youtube'))
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          @elseif(!empty($socialIcon) && (preg_match('/\.(svg|png|jpe?g|webp|gif|ico)(\?.*)?$/i', $socialIcon) || str_contains($socialIcon, '/')))
            <img src="{{ Str::startsWith($socialIcon, ['http://', 'https://']) ? $socialIcon : asset($socialIcon) }}" alt="" width="18" height="18" style="display: block; object-fit: contain;">
          @else
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          @endif
        </a>
      @endif
    @endforeach
  </div>
@endif
