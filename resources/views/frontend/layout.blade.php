<!doctype html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
      $seoRecord = $service ?? $page ?? null;
      $defaultTitle = option_field('default_meta_title') ?: (!empty($site_brand['site_name']) ? $site_brand['site_name'] : ($data['site_name'] ?? config('app.name', '')));
      $defaultDescription = option_field('default_meta_description') ?: '';
      $defaultOgImage = option_field('default_og_image');
      $defaultTwitterCard = option_field('default_twitter_card') ?: 'summary_large_image';
      $sectionText = fn ($name, $fallback) => html_entity_decode($__env->yieldContent($name, $fallback), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $seoTitle = $seoRecord?->meta_title ?: $sectionText('meta_title', $defaultTitle);
      $seoDescription = $seoRecord?->meta_description ?: $sectionText('meta_description', $defaultDescription);
      $canonicalUrl = $seoRecord?->canonical_url ?: $sectionText('canonical_url', url()->current());
      $socialTitle = $seoRecord?->og_title ?: ($seoRecord?->meta_title ?: $sectionText('og_title', $seoTitle));
      $socialDescription = $seoRecord?->og_description ?: ($seoRecord?->meta_description ?: $sectionText('og_description', $seoDescription));
      $imageUrl = function (?string $image) {
          if (!$image) {
              return null;
          }
          if (Str::startsWith($image, ['http://', 'https://'])) {
              return $image;
          }

          return preg_match('/^[a-z][a-z0-9+.-]*:/i', $image) || str_starts_with($image, '//') ? null : asset($image);
      };
      $socialImage = $imageUrl($seoRecord?->og_image)
          ?? $imageUrl($service->image ?? null)
          ?? $imageUrl(is_string($defaultOgImage) ? $defaultOgImage : null)
          ?? asset('frontend/assets/images/hero.jpg');
      $faviconUrl = $site_brand['favicon_url'] ?? asset('frontend/assets/images/sayo.svg');
      $faviconType = Str::endsWith(strtolower($faviconUrl), '.svg')
          ? 'image/svg+xml'
          : (Str::endsWith(strtolower($faviconUrl), '.png')
              ? 'image/png'
              : (Str::endsWith(strtolower($faviconUrl), '.webp') ? 'image/webp' : 'image/x-icon'));
  @endphp
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  <link rel="canonical" href="{{ $canonicalUrl }}">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_AU">
  <meta property="og:site_name" content="{{ !empty($site_brand['site_name']) ? $site_brand['site_name'] : ($data['site_name'] ?? 'Sayo Bright Future Support') }}">
  <meta property="og:title" content="{{ $socialTitle }}">
  <meta property="og:description" content="{{ $socialDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="{{ $socialImage }}">
  @if($socialImage === asset('frontend/assets/images/hero.jpg'))
    <meta property="og:image:alt" content="A support worker greets an older woman at home">
  @endif
  <meta name="twitter:card" content="{{ $seoRecord?->twitter_card ?: $defaultTwitterCard }}">
  <meta name="twitter:title" content="{{ $seoRecord?->twitter_title ?: $socialTitle }}">
  <meta name="twitter:description" content="{{ $seoRecord?->twitter_description ?: $socialDescription }}">
  <meta name="twitter:image" content="{{ $imageUrl($seoRecord?->twitter_image) ?? $socialImage }}">
  <meta name="theme-color" content="#143e38">
  
  <link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&amp;family=Playfair+Display:ital,wght@1,500&amp;family=Plus+Jakarta+Sans:wght@700;800&amp;display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&amp;family=Playfair+Display:ital,wght@1,500&amp;family=Plus+Jakarta+Sans:wght@700;800&amp;display=swap" rel="stylesheet"></noscript>
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/styles.css') }}?v={{ filemtime(public_path('frontend/assets/css/styles.css')) }}">
  
  @php
      $schemaOrg = array_filter([
          '@context' => 'https://schema.org',
          '@type' => 'Organization',
          'name' => !empty($site_brand['site_name']) ? $site_brand['site_name'] : ($data['site_name'] ?? null),
          'telephone' => $site_brand['phone_raw'] ?? null,
          'email' => $site_brand['email'] ?? null,
          'address' => !empty($site_brand['address']) ? ['@type' => 'PostalAddress', 'streetAddress' => $site_brand['address'], 'addressCountry' => 'AU'] : null,
          'areaServed' => $site_brand['office_address'] ?? null,
      ], fn ($v) => $v !== null && $v !== '');
      $schemaIdentifiers = [];
      if (!empty($site_brand['abn'])) {
          $schemaIdentifiers[] = ['@type' => 'PropertyValue', 'propertyID' => 'ABN', 'value' => $site_brand['abn']];
      }
      if (!empty($site_brand['acn'])) {
          $schemaIdentifiers[] = ['@type' => 'PropertyValue', 'propertyID' => 'ACN', 'value' => $site_brand['acn']];
      }
      if (!empty($schemaIdentifiers)) {
          $schemaOrg['identifier'] = $schemaIdentifiers;
      }
  @endphp
  <script type="application/ld+json">
{!! json_encode($schemaOrg, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
  </script>
  <script src="{{ asset('frontend/assets/js/script.js') }}?v={{ filemtime(public_path('frontend/assets/js/script.js')) }}" defer></script>
  @stack('styles')
  @php
      $searchConsole = option_field('search_console');
      $headScript = option_field('head_script');
      $bodyScript = option_field('body_script');
      $customCss = option_field('custom_css');
      $customJs = option_field('custom_javascript');
  @endphp
  @if(!empty($searchConsole) && is_string($searchConsole))
    {!! $searchConsole !!}
  @endif
  @if(!empty($headScript) && is_string($headScript))
    {!! $headScript !!}
  @endif
  @if(!empty($customCss) && is_string($customCss))
    <style>{!! $customCss !!}</style>
  @endif
</head>
<body>
@if(!empty($bodyScript) && is_string($bodyScript))
  {!! $bodyScript !!}
@endif
<a class="skip" href="#main">Skip to content</a>

@include('frontend.partials.header')

<main id="main" tabindex="-1">
  @yield('content')
</main>

@include('frontend.partials.footer')

@if(!empty($customJs) && is_string($customJs))
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
{!! $customJs !!}
});
</script>
@endif
</body>
</html>
