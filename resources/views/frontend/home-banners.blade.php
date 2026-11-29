@if($banners->isNotEmpty())
    @php
        $hasSlider = $banners->count() > 1;
    @endphp
    @if($hasSlider)
        @push('styles')
            <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">
            <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/fontawesome.min.css') }}" media="print" onload="this.media='all'">
            <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/solid.min.css') }}" media="print" onload="this.media='all'">
            <noscript>
                <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
                <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/fontawesome.min.css') }}">
                <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/solid.min.css') }}">
            </noscript>
        @endpush
    @endif
    <section class="hero home-banner" aria-label="Homepage banner" @if($hasSlider) data-home-slider @endif>
        @if($hasSlider)<div class="swiper" data-banner-viewport><div class="swiper-wrapper">@endif
        @foreach($banners as $banner)
            @php
                $highlightText = $banner->get_field('highlight_text') ?: $banner->get_field('banner_highlight_text') ?: $banner->highlight_text;
                $primaryButton = \App\Support\LinkField::format(
                    $banner->get_field('primary_button') ?: $banner->get_field('banner_primary_button'),
                    $banner->button_label,
                    $banner->button_url
                );
                $secondaryButton = \App\Support\LinkField::format(
                    $banner->get_field('secondary_button') ?: $banner->get_field('banner_secondary_button'),
                    $banner->secondary_label ?: 'Contact Our Team',
                    $banner->secondary_url ?: route('contact')
                );
                $imageCaption = $banner->get_field('banner_caption') ?: $banner->get_field('banner_image_caption') ?: ($banner->caption ?: 'Practical Support. Brighter Living.');
            @endphp
            @if($hasSlider)<div class="swiper-slide" data-banner-slide>@endif
            <div class="hero-layout wrap">
                <div class="hero-content">
                    @if($banner->eyebrow)<p class="eyebrow">{{ $banner->eyebrow }}</p>@endif
                    @if($loop->first)<h1>@else<h2 class="home-banner-title">@endif
                        {{ $banner->title }}@if($highlightText)<em>{{ $highlightText }}</em>@endif
                    @if($loop->first)</h1>@else</h2>@endif
                    @if($banner->content)
                        <div class="intro">{!! \App\Support\RichText::render($banner->content) !!}</div>
                    @endif
                    <div class="actions">
                        @if($primaryButton)
                            <a class="button bright" href="{{ $primaryButton['url'] }}"@if(!empty($primaryButton['target'])) target="{{ $primaryButton['target'] }}"@if($primaryButton['target'] === '_blank') rel="noopener noreferrer"@endif @endif>{{ $primaryButton['title'] }}</a>
                        @endif
                        @if($secondaryButton)
                            <a class="button secondary" href="{{ $secondaryButton['url'] }}"@if(!empty($secondaryButton['target'])) target="{{ $secondaryButton['target'] }}"@if($secondaryButton['target'] === '_blank') rel="noopener noreferrer"@endif @endif>{{ $secondaryButton['title'] }}</a>
                        @endif
                    </div>
                </div>
                <figure class="hero-visual">
                    @if($imageCaption)
                        <figcaption>{{ $imageCaption }}</figcaption>
                    @endif
                    <picture>
                        @if($banner->mobile_image)
                            <source media="(max-width: 700px)" srcset="{{ asset($banner->mobile_image) }}">
                        @endif
                        <img src="{{ asset($banner->image ?: 'frontend/assets/images/hero.jpg') }}" alt="{{ $bannerImages->has($banner->image) ? ($bannerImages->get($banner->image)->alt_text ?? '') : ($banner->image_alt ?? '') }}"
                             @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </picture>
                </figure>
            </div>
            @if($hasSlider)</div>@endif
        @endforeach
        @if($hasSlider)
            </div></div>
            <button class="home-banner-arrow home-banner-arrow--prev" type="button" data-banner-prev aria-label="Previous banner" title="Previous banner"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
            <button class="home-banner-arrow home-banner-arrow--next" type="button" data-banner-next aria-label="Next banner" title="Next banner"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
            <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}" defer></script>
            <script src="{{ asset('frontend/assets/js/home-banner.js') }}?v={{ filemtime(public_path('frontend/assets/js/home-banner.js')) }}" defer></script>
        @endif
    </section>
@endif
