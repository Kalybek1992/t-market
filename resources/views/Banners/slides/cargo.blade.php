@php
    // Фото: Pexels (Artem Podrez #5025669, Kampus Production #7843996), свободная лицензия Pexels.
@endphp

<div class="tm-visual tm-visual--cargo">
    <div class="tm-cargo-dots" aria-hidden="true"></div>

    <div class="tm-media-frame tm-media-frame--cargo">
        <picture>
            <source media="(max-width: 767px)" srcset="{{ $slide['image_mobile'] ?: ($slide['image_desktop'] ?: '/image/banners/cargo-mobile.jpg') }}">
            <img src="{{ $slide['image_desktop'] ?: '/image/banners/cargo-desktop.jpg' }}"
                 alt="{{ $slide['image_alt'] ?: 'Коробки с товарами у фургона — карго-доставка товаров из Китая в Кыргызстан до пункта выдачи' }}"
                 width="1090" height="757"
                 loading="eager" decoding="async">
        </picture>

        <div class="tm-media-tag">
            <span class="tm-media-tag__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h11v9H3z"/>
                    <path d="M14 10h4l3 3v3h-7z"/>
                    <circle cx="7" cy="18" r="1.6"/>
                    <circle cx="17" cy="18" r="1.6"/>
                </svg>
            </span>
            <span>Карго из Китая</span>
        </div>
    </div>
</div>
