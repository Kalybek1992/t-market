@php
    // Фото: Pexels (Kampus Production #6667682 и #6721897), свободная лицензия Pexels.
@endphp

<div class="tm-visual tm-visual--pickup">
    <div class="tm-pickup-ring" aria-hidden="true"></div>

    <div class="tm-media-frame tm-media-frame--pickup">
        <picture>
            <source media="(max-width: 767px)" srcset="{{ $slide['image_mobile'] ?: ($slide['image_desktop'] ?: '/image/banners/pickup-mobile.jpg') }}">
            <img src="{{ $slide['image_desktop'] ?: '/image/banners/pickup-desktop.jpg' }}"
                 alt="{{ $slide['image_alt'] ?: 'Покупатель получает заказ — забота о заказе и поддержка T-MARKET' }}"
                 width="1150" height="873"
                 loading="eager" decoding="async">
        </picture>

        <div class="tm-pickup-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/>
                <circle cx="12" cy="10" r="2.5"/>
            </svg>
        </div>

        <div class="tm-media-tag">
            <span class="tm-media-tag__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z"/>
                    <path d="m4 8.5 8 4.5 8-4.5M12 13v7"/>
                </svg>
            </span>
            <span>Забота о заказе</span>
        </div>
    </div>
</div>
