@php
    $imageDesktop = $slide['image_desktop'] ?? null;
    $imageMobile = $slide['image_mobile'] ?? null;
    $imageAlt = $slide['image_alt'] ?? ($slide['label'] ?? $slide['title'] ?? '');
@endphp

<div class="tm-visual tm-visual--generic">
    <div class="tm-cargo-dots" aria-hidden="true"></div>
    @if($imageDesktop || $imageMobile)
        <div class="tm-media-frame tm-media-frame--generic">
            <picture>
                @if($imageMobile)
                    <source media="(max-width: 767px)" srcset="{{ $imageMobile }}">
                @endif
                <img src="{{ $imageDesktop ?: $imageMobile }}"
                     alt="{{ $imageAlt }}"
                     loading="eager" decoding="async">
            </picture>
        </div>
    @else
        <div class="tm-generic-mark" aria-hidden="true">
            <span class="tm-brand__mark">T</span>
            <span class="tm-brand__name">Market</span>
        </div>
    @endif
</div>
