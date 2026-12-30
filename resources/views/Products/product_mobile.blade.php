@php
    $mobileHasVariants = count($variantAttributesMobile ?? []) > 0;
    $mobileInStock = (int) ($product->quantity ?? 0) > 0;
    $mobileImagesCount = count($productImages ?? []);
    $mobileVideoUrls = array_values(array_filter(array_map(
        static fn ($url) => trim((string) $url),
        (array) ($product->video_urls ?? [])
    )));
    if (count($mobileVideoUrls) === 0) {
        $legacyMobileVideoUrl = trim((string) ($product->video_url ?? ''));
        if ($legacyMobileVideoUrl !== '') {
            $mobileVideoUrls = [$legacyMobileVideoUrl];
        }
    }
    $mobileHasVideo = count($mobileVideoUrls) > 0;
    $mobileMediaCount = $mobileImagesCount + ($mobileHasVideo ? count($mobileVideoUrls) : 0);
    $mobileVideoPoster = $productImages[0] ?? '/image/TestProductImg/product-test.png';
    $mobileInCart = !empty($isInCart ?? false);
@endphp

<div class="product-mobile" data-stock="{{ (int) ($product->quantity ?? 0) }}">
    <div class="gallery pm-gallery">
        <div class="gallery-main pm-gallery-main">
            <span class="pm-gallery-counter" id="pmGalleryCounter">1 / {{ max(1, $mobileMediaCount) }}</span>
            <img id="mobileProductImage"
                 src="{{ $productImages[0] }}"
                 width="700" height="700"
                 alt="{{ $product->name }}"
                 role="button"
                 tabindex="0"
                 aria-label="Открыть фото товара: {{ $product->name }}"
                 data-lightbox-group="product-{{ (int) $product->id }}"
                 data-lightbox-caption="{{ $product->name }}"
                 data-lightbox-trigger>
            @if($mobileHasVideo)
                <video id="mobileProductVideo"
                       class="gallery-video pm-gallery-video"
                       playsinline
                       preload="metadata"
                       poster="{{ $mobileVideoPoster }}"
                       aria-label="Видео товара: {{ $product->name }}"
                       hidden>
                    <source src="{{ $mobileVideoUrls[0] }}">
                    Ваш браузер не поддерживает воспроизведение видео.
                </video>
            @endif
            <a class="pm-image-rating"
               href="#reviews-and-description-section"
               aria-label="Рейтинг {{ number_format((float) $productRating, 1) }} из 5">
                <img src="/icon/rating-img.svg" alt="" width="14" height="13">
                <span>{{ number_format((float) $productRating, 1) }}</span>
            </a>
            <button class="pm-heart-btn {{ $isFavorite ? 'active' : '' }}"
                    type="button"
                    aria-label="В избранное"
                    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    data-favorite-product="{{ (int) $product->id }}">
                <img class="heart-img" src="{{ $isFavorite ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg' }}" width="24" height="24" alt="Избранное">
            </button>
            <button type="button"
                    class="gallery-zoom"
                    data-lightbox-group="product-{{ (int) $product->id }}"
                    data-lightbox-caption="{{ $product->name }}"
                    aria-label="Открыть фото товара в увеличенном виде">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 3H3v6M15 3h6v6M21 15v6h-6M3 15v6h6"/>
                </svg>
            </button>
        </div>
        <div class="gallery-thumbs-shell pm-gallery-thumbs-shell">
            <div class="gallery-thumbs pm-gallery-thumbs" aria-label="Фотографии товара">
                @foreach($productImages as $index => $image)
                    <div class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                         data-image="{{ $image }}"
                         data-lightbox-group="product-{{ (int) $product->id }}"
                         data-lightbox-caption="{{ $product->name }}"
                         role="button"
                         tabindex="0"
                         aria-label="Фото {{ $loop->iteration }} из {{ $mobileImagesCount }}"
                         aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                        <img src="{{ $image }}" alt="" width="104" height="104">
                    </div>
                @endforeach
                @if($mobileHasVideo)
                    @foreach($mobileVideoUrls as $videoIndex => $videoUrl)
                        <div class="gallery-thumb gallery-thumb--video"
                             data-video="{{ $videoUrl }}"
                             role="button"
                             tabindex="0"
                             aria-label="Видео {{ $loop->iteration }} из {{ count($mobileVideoUrls) }}: {{ $product->name }}"
                             aria-pressed="false">
                            <img src="{{ $mobileVideoPoster }}" alt="" width="104" height="104">
                            <span class="gallery-thumb__play" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.54.84l10.3-6.86a1 1 0 0 0 0-1.68L9.54 4.3A1 1 0 0 0 8 5.14Z"/></svg>
                            </span>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="gallery-thumbs-arrow gallery-thumbs-arrow--prev" aria-label="Показать предыдущие фото" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="gallery-thumbs-arrow gallery-thumbs-arrow--next" aria-label="Показать следующие фото" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </button>
        </div>
    </div>

    <section class="pm-card pm-info-card" aria-labelledby="pm-product-title">
        <h1 class="pm-title" id="pm-product-title">{{ $product->name }}</h1>

        <div class="pm-price-row">
            <div>
                <div class="pm-price{{ product_has_active_sale($product) ? ' is-sale-price' : '' }}">{{ number_format(product_current_price($product), 0, ',', ' ') }} KGS</div>
                @if(product_has_active_sale($product))<del class="tm-sale-old">{{ number_format((float) $product->price, 0, ',', ' ') }} KGS</del>@endif
                <div class="pm-price-note">Оплата после обработки заказа · доставка по Кыргызстану</div>
            </div>
            @if($mobileInStock)
                <span class="pm-stock"><i class="pm-dot" aria-hidden="true"></i>В наличии: {{ (int) $product->quantity }} шт.</span>
            @else
                <span class="pm-stock is-out"><i class="pm-dot" aria-hidden="true"></i>Нет в наличии</span>
            @endif
        </div>

        <div class="pm-buy-row">
            <div class="pm-qty" role="group" aria-label="Количество товара">
                <button type="button" class="pm-qty-btn" data-mobile-qty="-1" aria-label="Уменьшить количество">&minus;</button>
                <output id="mobileQuantityValue" aria-live="polite">1</output>
                <button type="button" class="pm-qty-btn" data-mobile-qty="1" aria-label="Увеличить количество">+</button>
            </div>
            <button type="button" class="pm-btn-secondary {{ $mobileInCart ? 'is-in-cart' : '' }}" data-mobile-cart title="{{ $mobileInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-label="{{ $mobileInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-pressed="{{ $mobileInCart ? 'true' : 'false' }}">
                <img src="{{ $mobileInCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg' }}" alt="" aria-hidden="true" width="24" height="24">
                <span data-cart-label>{{ $mobileInCart ? 'В корзине' : 'В корзину' }}</span>
            </button>
            <button type="button" class="pm-btn-primary" data-mobile-buy>Купить</button>
        </div>

        @if(config('tmarket.show_shops', false) && isset($seller) && $seller)
            <div class="pm-seller-line">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10v10h16V10M3 10l2-6h14l2 6M9 20v-6h6v6"/></svg>
                Магазин: <a href="{{ url('/shops/' . $seller['id']) }}">{{ $seller['name'] }}</a>
            </div>
        @endif
    </section>
</div>

<div class="pm-buybar" id="pmBuybar" role="region" aria-label="Покупка товара" aria-hidden="true" inert>
    <div class="pm-buybar__price">
        <strong class="{{ product_has_active_sale($product) ? 'is-sale-price' : '' }}">{{ number_format(product_current_price($product), 0, ',', ' ') }} KGS</strong>
        @if($mobileInStock)
            <span><i class="pm-dot" aria-hidden="true"></i>В наличии · {{ (int) $product->quantity }} шт.</span>
        @else
            <span class="is-out"><i class="pm-dot" aria-hidden="true"></i>Нет в наличии</span>
        @endif
    </div>
    <button type="button" class="pm-buybar__cart {{ $mobileInCart ? 'is-in-cart' : '' }}" data-mobile-cart title="{{ $mobileInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-label="{{ $mobileInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-pressed="{{ $mobileInCart ? 'true' : 'false' }}">
        <img src="{{ $mobileInCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg' }}" alt="" aria-hidden="true" width="24" height="24">
    </button>
    <button type="button" class="pm-buybar__buy" data-mobile-buy>
        Купить
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </button>
</div>
