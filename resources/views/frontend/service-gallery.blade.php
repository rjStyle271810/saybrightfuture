@php
    $galleryRecord = $galleryRecord ?? $service ?? $article ?? $page ?? $record ?? null;
    $galleryItems = [];
    if ($galleryRecord) {
        if (method_exists($galleryRecord, 'get_field')) {
            $galleryItems = $galleryRecord->get_field('service_gallery')
                ?: $galleryRecord->get_field('blog_gallery')
                ?: $galleryRecord->get_field('gallery')
                ?: [];
        }
        if (empty($galleryItems) && !empty($galleryRecord->gallery)) {
            $galleryItems = $galleryRecord->gallery;
        }
        if (is_string($galleryItems)) {
            $decoded = json_decode($galleryItems, true);
            $galleryItems = is_array($decoded) ? $decoded : array_filter([$galleryItems]);
        }
        $galleryItems = is_array($galleryItems) ? array_values(array_filter($galleryItems)) : [];
    }
@endphp

@if(!empty($galleryItems))
@pushOnce('styles')
<link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
@endPushOnce

<section class="section service-gallery-section">
    <div class="wrap stack">
        <div class="service-gallery-header">
            <div>
                <p class="eyebrow">Gallery</p>
                <h2>Inside Our {{ $galleryRecord->title ?? 'Service' }}</h2>
            </div>
            <div class="gallery-slider-controls">
                <button type="button" class="gallery-slider-btn gallery-slider-prev" aria-label="Previous gallery image">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" class="gallery-slider-btn gallery-slider-next" aria-label="Next gallery image">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>

        <div class="swiper service-gallery-swiper" data-gallery-swiper>
            <div class="swiper-wrapper">
                @foreach($galleryItems as $image)
                    <div class="swiper-slide">
                        <a class="gallery-slide-card" href="{{ asset($image) }}" target="_blank" rel="noopener">
                            <img src="{{ asset($image) }}" alt="{{ $galleryRecord->title ?? 'Gallery' }} image {{ $loop->iteration }}" loading="lazy" decoding="async">
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination gallery-slider-pagination"></div>
        </div>
    </div>
</section>

@once
<script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}" defer></script>
@endonce
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-gallery-swiper]').forEach(function (el) {
        if (el.dataset.swiperInit === '1' || typeof Swiper === 'undefined') return;
        el.dataset.swiperInit = '1';
        var section = el.closest('.service-gallery-section');
        var slidesCount = el.querySelectorAll('.swiper-slide').length;
        new Swiper(el, {
            slidesPerView: 1.15,
            spaceBetween: 16,
            grabCursor: true,
            simulateTouch: true,
            loop: slidesCount > 3,
            navigation: {
                prevEl: section ? section.querySelector('.gallery-slider-prev') : null,
                nextEl: section ? section.querySelector('.gallery-slider-next') : null
            },
            pagination: {
                el: el.querySelector('.gallery-slider-pagination'),
                clickable: true
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 18 },
                992: { slidesPerView: Math.min(3, slidesCount), spaceBetween: 22 }
            }
        });
    });
});
</script>
@endif
