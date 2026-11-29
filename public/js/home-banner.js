const banner = document.querySelector('[data-home-slider]');

if (banner && typeof Swiper === 'function') {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const swiper = new Swiper(banner.querySelector('[data-banner-viewport]'), {
        loop: true,
        speed: reducedMotion.matches ? 0 : 650,
        autoHeight: false,
        autoplay: {
            enabled: !reducedMotion.matches,
            delay: 7000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        a11y: { wrapperLiveRegion: false },
    });

    const prevBtn = banner.querySelector('[data-banner-prev]');
    const nextBtn = banner.querySelector('[data-banner-next]');
    if (prevBtn) prevBtn.addEventListener('click', () => swiper.slidePrev());
    if (nextBtn) nextBtn.addEventListener('click', () => swiper.slideNext());

    reducedMotion.addEventListener('change', event => {
        swiper.params.speed = event.matches ? 0 : 650;
        if (event.matches) swiper.autoplay.stop();
    });
}
