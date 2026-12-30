@php
    $productImages = json_decode($product->image_urls ?? '[]', true);
    if (!is_array($productImages) || count($productImages) === 0) {
        $productImages = ['/image/TestProductImg/product-test.png'];
    }
    $productRating = $product->rating ?? 0;
    $productVideoUrls = array_values(array_filter(array_map(
        static fn ($url) => trim((string) $url),
        (array) ($product->video_urls ?? [])
    )));
    if (count($productVideoUrls) === 0) {
        $legacyVideoUrl = trim((string) ($product->video_url ?? ''));
        if ($legacyVideoUrl !== '') {
            $productVideoUrls = [$legacyVideoUrl];
        }
    }
    $hasProductVideo = count($productVideoUrls) > 0;
    $productVideoPoster = $productImages[0];
    $decodedAttributes = json_decode($product->attributes ?? '{}', true);
    if (!is_array($decodedAttributes)) {
        $decodedAttributes = [];
    }
    $isFavorite = in_array((int) $product->id, $favorite_ids ?? [], true);
    $isInCart = !empty($isInCart ?? false);
    $showShops = (bool) config('tmarket.show_shops', false);
    $seller = $showShops ? shop_data((int) $product->shop_id) : null;
    $productReviews = product_reviews((int) $product->id);
    $productReviewsCount = count($productReviews);
    $productRatingBars = product_rating_breakdown((int) $product->id, (float) $productRating);
    $variantAttributesMobile = [];
    $characteristicAttributesMobile = [];
    foreach ($decodedAttributes as $attrKey => $attrValue) {
        if (is_array($attrValue)) {
            $variantAttributesMobile[$attrKey] = $attrValue;
        } else {
            $characteristicAttributesMobile[$attrKey] = $attrValue;
        }
    }
@endphp

<div class="product">
    <!-- ДЕСКТОПНАЯ ВЕРСИЯ -->
    <div class="product-desktop">
        <div class="product-title">
            {{ $product->name }}
        </div>

        <div class="product-body">
            <!-- Левая колонка (галерея) -->
            <div class="product-left">
                <div class="gallery">
                    <!-- Главная картинка  -->
                    <div class="gallery-main">
                        <img id="mainProductImage"
                             src="{{ $productImages[0] }}"
                             width="700" height="700"
                             alt="{{ $product->name }}"
                             role="button"
                             tabindex="0"
                             aria-label="Открыть фото товара: {{ $product->name }}"
                             data-lightbox-group="product-{{ (int) $product->id }}"
                             data-lightbox-caption="{{ $product->name }}"
                             data-lightbox-trigger>
                        @if($hasProductVideo)
                            <video id="mainProductVideo"
                                   class="gallery-video"
                                   playsinline
                                   preload="metadata"
                                   poster="{{ $productVideoPoster }}"
                                   aria-label="Видео товара: {{ $product->name }}"
                                   hidden>
                                <source src="{{ $productVideoUrls[0] }}">
                                Ваш браузер не поддерживает воспроизведение видео.
                            </video>
                        @endif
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

                    <!-- Топ картинок слайдер снизу -->
                    <div class="gallery-thumbs-shell">
                        <div class="gallery-thumbs">
                            @foreach($productImages as $index => $image)
                                <div class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                                     data-image="{{ $image }}"
                                     data-lightbox-group="product-{{ (int) $product->id }}"
                                     data-lightbox-caption="{{ $product->name }}"
                                     role="button"
                                     tabindex="0"
                                     aria-label="Фото {{ $loop->iteration }} из {{ count($productImages) }}"
                                     aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                    <img src="{{ $image }}" alt="{{ $product->name }}" width="104" height="104">
                                </div>
                            @endforeach
                            @if($hasProductVideo)
                                @foreach($productVideoUrls as $videoIndex => $videoUrl)
                                    <div class="gallery-thumb gallery-thumb--video"
                                         data-video="{{ $videoUrl }}"
                                         role="button"
                                         tabindex="0"
                                         aria-label="Видео {{ $loop->iteration }} из {{ count($productVideoUrls) }}: {{ $product->name }}"
                                         aria-pressed="false">
                                        <img src="{{ $productVideoPoster }}" alt="" width="104" height="104">
                                        <span class="gallery-thumb__play" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.54.84l10.3-6.86a1 1 0 0 0 0-1.68L9.54 4.3A1 1 0 0 0 8 5.14Z"/></svg>
                                        </span>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <button type="button" class="gallery-thumbs-arrow gallery-thumbs-arrow--prev" aria-label="Показать предыдущие миниатюры" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" class="gallery-thumbs-arrow gallery-thumbs-arrow--next" aria-label="Показать следующие миниатюры" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Правая колонка -->
            <div class="product-right">
                <div class="content-box">
                    <div class="product-info">
                        <div class="product-info-left">
                            <div class="product-description">
                                {{ product_description($product) }}
                            </div>

                            @include('Products.product_attributes', ['attributesPart' => 'variants'])
                        </div>

                        <div class="product-card-section">
                            <div class="product-card-row">
                                <div class="product-card-left">
                                    <div class="product-price-section">
                                        <span class="product-price-section-new{{ product_has_active_sale($product) ? ' is-sale-price' : '' }}">{{ number_format(product_current_price($product), 0, ',', ' ') }} KGS</span>
                                        @if(product_has_active_sale($product))<del class="product-price-section-old tm-sale-old">{{ number_format($product->price, 0, ',', ' ') }} KGS</del>@endif
                                    </div>
                                </div>
                                <div class="product-card-right">
                                    <div class="product-rating">
                                        <img class="product-rating-img" src="/icon/rating-img.svg" width="14" height="13" alt="звезда">
                                        {{ number_format($productRating, 1) }}
                                    </div>
                                </div>
                            </div>

                            <div class="quantity-wrapper">
                                <div class="quantity" role="group" aria-label="Количество товара">
                                    <button class="quantity-btn" type="button" data-delta="-1" aria-label="Уменьшить количество">&minus;</button>
                                    <input class="quantity-input" id="productQuantityInput" data-max-stock="{{ (int) ($product->quantity ?? 0) }}" type="text" value="1" readonly aria-label="Количество">
                                    <button class="quantity-btn" type="button" data-delta="1" aria-label="Увеличить количество">+</button>
                                </div>
                                <div class="product-delivery product-stock">В наличии: {{ $product->quantity }} шт.</div>
                            </div>

                            <div class="product-actions">
                                <button class="action-btn action-cart {{ $isInCart ? 'is-in-cart' : '' }}" id="addToCartBtn" type="button" title="{{ $isInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-label="{{ $isInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-pressed="{{ $isInCart ? 'true' : 'false' }}">
                                    <img class="basket-img" src="{{ $isInCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg' }}" width="24" height="24" alt="В корзину">
                                </button>
                                <button class="action-btn action-buy" id="buyNowBtn" type="button">Купить</button>
                                <button class="action-btn action-favorite {{ $isFavorite ? 'active' : '' }}" type="button" data-favorite-product="{{ $product->id }}" aria-label="В избранное" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
                                    <img class="heart-img" src="{{ $isFavorite ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg' }}" width="24" height="24" alt="Избранное">
                                </button>
                            </div>

                            <div class="product-delivery">Доставка до пункта выдачи — {{ product_delivery_period_label($product) }}</div>
                            @if($showShops && $seller)
                                <div class="product-seller mt-2">
                                    Магазин: <a href="{{ url('/shops/' . $seller['id']) }}">{{ $seller['name'] }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @include('Products.product_attributes', ['attributesPart' => 'characteristics'])

                <a href="#reviews-and-description-section" class="product-reviews-link" data-open-product-tab="reviews">
                    <div class="product-reviews">
                        <div class="reviews-preview-title">
                            <img class="reviews-preview-icon" src="/icon/reviews.svg" alt="" aria-hidden="true" width="18" height="15">
                            <span>Отзывы: {{ $productReviewsCount }}</span>
                        </div>
                        @if($productReviews)
                            @php $previewReview = $productReviews[0]; @endphp
                            <div class="reviews-preview-meta">
                                <span class="reviews-preview-avatar">{{ $previewReview['initial'] }}</span>
                                <span class="reviews-preview-author">{{ $previewReview['author'] }}</span>
                                <span class="reviews-preview-dots" aria-hidden="true"></span>
                                <span class="reviews-preview-date">{{ $previewReview['date'] }}</span>
                                <span class="reviews-preview-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <img src="{{ $i <= $previewReview['rating'] ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="17" height="15">
                                    @endfor
                                </span>
                            </div>
                            <div class="review-text-main">{{ $previewReview['text'] }}</div>
                        @else
                            <div class="review-text-main">Отзывов пока нет. Оформите заказ — после поступления в пункт выдачи можно будет оставить отзыв в разделе «Мои заказы».</div>
                        @endif
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- МОБИЛЬНАЯ ВЕРСИЯ: единый поток (шаблон A) -->
    @include('Products.product_mobile')
</div>

<!-- Попап выбора обязательных параметров товара -->
<dialog class="product-attr-dialog" id="productAttrDialog" aria-labelledby="productAttrDialogTitle">
    <div class="product-attr-dialog__card">
        <div class="product-attr-dialog__head">
            <h3 id="productAttrDialogTitle">Выберите параметры товара</h3>
            <button type="button" class="product-attr-dialog__close" data-attr-close aria-label="Закрыть">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <p class="product-attr-dialog__text">Чтобы продолжить, выберите:</p>
        <div class="product-attr-dialog__groups" id="productAttrDialogGroups"></div>
        <p class="product-attr-dialog__error" id="productAttrDialogError" role="alert" hidden></p>
        <div class="product-attr-dialog__actions">
            <button type="button" class="product-attr-dialog__btn product-attr-dialog__btn--ghost" data-attr-close>Отмена</button>
            <button type="button" class="product-attr-dialog__btn" id="productAttrDialogSubmit">Купить</button>
        </div>
    </div>
</dialog>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- другие мета-теги -->
</head>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productId = {{ (int) $product->id }};
        const productStock = {{ (int) ($product->quantity ?? 0) }};
        const quantityInput = document.getElementById('productQuantityInput');
        const mainImage = document.getElementById('mainProductImage');
        const mobileImage = document.getElementById('mobileProductImage');
        const mainVideo = document.getElementById('mainProductVideo');
        const mobileVideo = document.getElementById('mobileProductVideo');
        const mainGalleryMain = mainImage ? mainImage.closest('.gallery-main') : null;
        const mobileGalleryMain = mobileImage ? mobileImage.closest('.gallery-main') : null;

        function getQuantity() {
            if (!quantityInput) return 1;
            const value = parseInt(quantityInput.value, 10);
            return Number.isFinite(value) && value > 0 ? value : 1;
        }

        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function () {
                if (!quantityInput) return;
                const maxQty = productStock > 0 ? productStock : 1;
                const next = Math.max(1, Math.min(maxQty, getQuantity() + parseInt(this.dataset.delta, 10)));
                quantityInput.value = next;
            });
        });

        function getThumbImage(thumb) {
            if (!thumb || thumb.dataset.video) return '';
            return thumb.dataset.image || thumb.querySelector('img')?.getAttribute('src') || '';
        }

        function pauseGalleryVideos() {
            [mainVideo, mobileVideo].forEach(video => {
                if (!video) return;
                try { video.pause(); } catch (error) {}
            });
        }

        function setGalleryVideoState(active) {
            [mainImage, mobileImage].forEach(image => {
                if (image) image.hidden = active;
            });
            [mainVideo, mobileVideo].forEach(video => {
                if (video) video.hidden = !active;
            });
            [mainGalleryMain, mobileGalleryMain].forEach(wrap => {
                if (wrap) wrap.classList.toggle('is-video', active);
            });
        }

        function setGalleryVideoSource(videoUrl) {
            [mainVideo, mobileVideo].forEach(video => {
                if (!video) return;
                const source = video.querySelector('source');
                const current = source ? source.getAttribute('src') : video.getAttribute('src');
                if (current === videoUrl) return;
                if (source) {
                    source.setAttribute('src', videoUrl);
                } else {
                    video.setAttribute('src', videoUrl);
                }
                try { video.load(); } catch (error) {}
            });
        }

        function activateGalleryVideo(videoUrl) {
            if (!videoUrl) return;
            pauseGalleryVideos();
            setGalleryVideoSource(videoUrl);
            setGalleryVideoState(true);
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                const isActive = !!thumb.dataset.video && thumb.dataset.video === videoUrl;
                thumb.classList.toggle('active', isActive);
                thumb.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
            const isRendered = (el) => !!(el && el.getClientRects().length > 0);
            const activeVideo = (isRendered(mobileGalleryMain) && mobileVideo)
                ? mobileVideo
                : ((isRendered(mainGalleryMain) && mainVideo) ? mainVideo : (mainVideo || mobileVideo));
            if (activeVideo && typeof activeVideo.play === 'function') {
                try {
                    const playPromise = activeVideo.play();
                    if (playPromise && typeof playPromise.catch === 'function') playPromise.catch(() => {});
                } catch (error) {}
            }
        }

        function activateGalleryImage(image) {
            if (!image) return;
            pauseGalleryVideos();
            setGalleryVideoState(false);
            if (mainImage) mainImage.src = image;
            if (mobileImage) mobileImage.src = image;
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                const isActive = getThumbImage(thumb) === image;
                thumb.classList.toggle('active', isActive);
                thumb.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        document.querySelectorAll('.gallery-thumb').forEach(thumb => {
            const selectThumb = function () {
                if (thumb.dataset.video) {
                    activateGalleryVideo(thumb.dataset.video);
                } else {
                    activateGalleryImage(getThumbImage(thumb));
                }
            };
            thumb.addEventListener('click', selectThumb);
            thumb.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectThumb();
                }
            });
        });

        function formatVideoTime(seconds) {
            if (!Number.isFinite(seconds) || seconds < 0) return '0:00';
            const total = Math.floor(seconds);
            const minutes = Math.floor(total / 60);
            const secs = total % 60;
            return minutes + ':' + String(secs).padStart(2, '0');
        }

        function createGalleryVideoControls(video) {
            if (!video || video.dataset.playerReady === '1') return;
            video.dataset.playerReady = '1';
            video.removeAttribute('controls');
            video.controls = false;
            const host = video.closest('.gallery-main');
            if (!host) return;

            const icons = {
                play: '<svg class="tm-icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.54.84l10.3-6.86a1 1 0 0 0 0-1.68L9.54 4.3A1 1 0 0 0 8 5.14Z"/></svg>',
                pause: '<svg class="tm-icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6.5" y="5" width="4" height="14" rx="1"/><rect x="13.5" y="5" width="4" height="14" rx="1"/></svg>',
                volumeOn: '<svg class="tm-icon-volume-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9.5v5h3.5L12 18V6L7.5 9.5H4Z" fill="currentColor" stroke="none"/><path d="M15.5 9a4.5 4.5 0 0 1 0 6M18.2 6.5a8 8 0 0 1 0 11"/></svg>',
                volumeOff: '<svg class="tm-icon-volume-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9.5v5h3.5L12 18V6L7.5 9.5H4Z" fill="currentColor" stroke="none"/><path d="m16 9.5 5 5m0-5-5 5"/></svg>',
                fullscreen: '<svg class="tm-icon-fullscreen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3H3v5M16 3h5v5M21 16v5h-5M3 16v5h5"/></svg>'
            };

            const controls = document.createElement('div');
            controls.className = 'tm-video-controls is-paused';
            controls.innerHTML =
                '<button type="button" class="tm-video-big-play" data-video-toggle aria-label="Воспроизвести видео">' + icons.play + '</button>' +
                '<div class="tm-video-bar">' +
                    '<button type="button" class="tm-video-btn" data-video-toggle aria-label="Воспроизвести видео">' + icons.play + icons.pause + '</button>' +
                    '<span class="tm-video-time" data-video-time>0:00 / 0:00</span>' +
                    '<input type="range" class="tm-video-progress" data-video-progress min="0" max="1000" step="1" value="0" aria-label="Перемотка видео">' +
                    '<button type="button" class="tm-video-btn" data-video-mute aria-label="Выключить звук" aria-pressed="false">' + icons.volumeOn + icons.volumeOff + '</button>' +
                    '<button type="button" class="tm-video-btn" data-video-fullscreen aria-label="На весь экран">' + icons.fullscreen + '</button>' +
                '</div>';
            host.appendChild(controls);

            const toggleButtons = controls.querySelectorAll('[data-video-toggle]');
            const timeEl = controls.querySelector('[data-video-time]');
            const progress = controls.querySelector('[data-video-progress]');
            const muteBtn = controls.querySelector('[data-video-mute]');
            const fullscreenBtn = controls.querySelector('[data-video-fullscreen]');

            const syncPlayState = () => {
                const paused = video.paused || video.ended;
                controls.classList.toggle('is-paused', paused);
                controls.classList.toggle('is-playing', !paused);
                toggleButtons.forEach(button => {
                    button.setAttribute('aria-label', paused ? 'Воспроизвести видео' : 'Пауза');
                });
            };

            const syncMuteState = () => {
                const muted = video.muted || video.volume === 0;
                controls.classList.toggle('is-muted', muted);
                muteBtn.setAttribute('aria-label', muted ? 'Включить звук' : 'Выключить звук');
                muteBtn.setAttribute('aria-pressed', muted ? 'true' : 'false');
            };

            const syncTime = () => {
                const duration = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
                const current = Number.isFinite(video.currentTime) ? video.currentTime : 0;
                const percent = duration > 0 ? Math.min(100, Math.max(0, (current / duration) * 100)) : 0;
                if (document.activeElement !== progress) {
                    progress.value = String(Math.round(percent * 10));
                }
                progress.style.setProperty('--tm-video-progress', percent.toFixed(2) + '%');
                timeEl.textContent = formatVideoTime(current) + ' / ' + formatVideoTime(duration);
            };

            const syncFullscreenState = () => {
                const active = document.fullscreenElement === host || document.webkitFullscreenElement === host;
                fullscreenBtn.setAttribute('aria-label', active ? 'Выйти из полноэкранного режима' : 'На весь экран');
            };

            const togglePlay = (event) => {
                if (event) event.stopPropagation();
                if (video.paused || video.ended) {
                    try {
                        const playPromise = video.play();
                        if (playPromise && typeof playPromise.catch === 'function') playPromise.catch(() => {});
                    } catch (error) {}
                } else {
                    video.pause();
                }
            };

            const toggleFullscreen = (event) => {
                if (event) event.stopPropagation();
                const current = document.fullscreenElement || document.webkitFullscreenElement;
                if (current) {
                    const exit = document.exitFullscreen || document.webkitExitFullscreen;
                    if (exit) {
                        try {
                            const result = exit.call(document);
                            if (result && typeof result.catch === 'function') result.catch(() => {});
                        } catch (error) {}
                    }
                    return;
                }
                const request = host.requestFullscreen || host.webkitRequestFullscreen;
                if (request) {
                    try {
                        const result = request.call(host);
                        if (result && typeof result.catch === 'function') {
                            result.catch(() => {
                                if (typeof video.webkitEnterFullscreen === 'function') {
                                    video.webkitEnterFullscreen();
                                }
                            });
                        }
                        return;
                    } catch (error) {}
                }
                if (typeof video.webkitEnterFullscreen === 'function') {
                    video.webkitEnterFullscreen();
                }
            };

            toggleButtons.forEach(button => button.addEventListener('click', togglePlay));
            video.addEventListener('click', togglePlay);

            muteBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                const willMute = !(video.muted || video.volume === 0);
                video.muted = willMute;
                if (!willMute && video.volume === 0) video.volume = 1;
            });

            fullscreenBtn.addEventListener('click', toggleFullscreen);

            progress.addEventListener('input', () => {
                const duration = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
                if (duration > 0) {
                    video.currentTime = (Number(progress.value) / 1000) * duration;
                }
                const percent = Number(progress.value) / 10;
                progress.style.setProperty('--tm-video-progress', percent.toFixed(2) + '%');
                timeEl.textContent = formatVideoTime(video.currentTime) + ' / ' + formatVideoTime(duration);
            });
            progress.addEventListener('change', syncTime);
            progress.addEventListener('blur', syncTime);

            ['play', 'playing', 'pause', 'ended', 'emptied', 'loadstart'].forEach(eventName => {
                video.addEventListener(eventName, syncPlayState);
            });
            ['timeupdate', 'loadedmetadata', 'durationchange', 'seeked', 'canplay'].forEach(eventName => {
                video.addEventListener(eventName, syncTime);
            });
            video.addEventListener('volumechange', syncMuteState);
            document.addEventListener('fullscreenchange', syncFullscreenState);
            document.addEventListener('webkitfullscreenchange', syncFullscreenState);

            syncPlayState();
            syncMuteState();
            syncTime();
        }

        [mainVideo, mobileVideo].forEach(createGalleryVideoControls);

        function initThumbScroller(shell) {
            if (!shell || shell.dataset.thumbsScrollerReady === '1') return;
            shell.dataset.thumbsScrollerReady = '1';
            const scroller = shell.querySelector('.gallery-thumbs');
            const prev = shell.querySelector('.gallery-thumbs-arrow--prev');
            const next = shell.querySelector('.gallery-thumbs-arrow--next');
            if (!scroller || !prev || !next) return;

            const isVertical = () => window.getComputedStyle(scroller).flexDirection === 'column';

            const updateArrows = () => {
                const vertical = isVertical();
                const maxScroll = vertical
                    ? scroller.scrollHeight - scroller.clientHeight
                    : scroller.scrollWidth - scroller.clientWidth;
                const hasOverflow = maxScroll > 2;
                shell.classList.toggle('has-thumbs-overflow', hasOverflow);
                if (!hasOverflow) {
                    prev.hidden = true;
                    next.hidden = true;
                    return;
                }
                const position = vertical ? scroller.scrollTop : scroller.scrollLeft;
                prev.hidden = position <= 2;
                next.hidden = position >= maxScroll - 2;
            };

            const scrollThumbs = (direction) => {
                const vertical = isVertical();
                const viewport = vertical ? scroller.clientHeight : scroller.clientWidth;
                const amount = Math.max(120, Math.round(viewport * 0.72));
                scroller.scrollBy({
                    left: vertical ? 0 : direction * amount,
                    top: vertical ? direction * amount : 0,
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
                });
            };

            const handleWheel = (event) => {
                if (isVertical()) return;
                const maxScroll = scroller.scrollWidth - scroller.clientWidth;
                if (maxScroll <= 2) return;
                const rawDelta = Math.abs(event.deltaY) >= Math.abs(event.deltaX) ? event.deltaY : event.deltaX;
                if (!rawDelta) return;
                let delta = rawDelta;
                if (event.deltaMode === 1) delta *= 16;
                else if (event.deltaMode === 2) delta *= scroller.clientWidth;
                const atStart = scroller.scrollLeft <= 1 && delta < 0;
                const atEnd = scroller.scrollLeft >= maxScroll - 1 && delta > 0;
                if (atStart || atEnd) return;
                event.preventDefault();
                scroller.scrollLeft += delta;
            };

            prev.addEventListener('click', () => scrollThumbs(-1));
            next.addEventListener('click', () => scrollThumbs(1));
            shell.addEventListener('wheel', handleWheel, { passive: false });
            scroller.addEventListener('scroll', updateArrows, { passive: true });
            window.addEventListener('resize', updateArrows);
            if (typeof ResizeObserver === 'function') {
                const observer = new ResizeObserver(updateArrows);
                observer.observe(scroller);
                Array.from(scroller.children).forEach(child => observer.observe(child));
            }
            updateArrows();
            window.setTimeout(updateArrows, 100);
            window.setTimeout(updateArrows, 500);
        }

        document.querySelectorAll('.gallery-thumbs-shell').forEach(initThumbScroller);

        function getSelectedAttributes() {
            const attributes = {};
            document.querySelectorAll('.button-value.active').forEach(element => {
                const name = element.getAttribute('data-name_properties');
                const value = element.getAttribute('data-attribute');
                if (name && value) {
                    attributes[name] = value;
                }
            });
            return attributes;
        }

        function updateBasketBadge(quantity) {
            const badge = document.getElementById('basket-count');
            if (!badge) return;
            badge.textContent = quantity;
            badge.classList.toggle('active', Number(quantity) > 0);
        }

        const attrDialog = document.getElementById('productAttrDialog');
        const attrDialogGroups = document.getElementById('productAttrDialogGroups');
        const attrDialogError = document.getElementById('productAttrDialogError');
        const attrDialogSubmit = document.getElementById('productAttrDialogSubmit');
        let lastMissingAttrGroup = '';
        let pendingProductAction = '';
        let suppressAttrDialogScroll = false;

        function getRequiredAttributeGroups() {
            const groups = [];
            document.querySelectorAll('.button-value[data-name_properties]').forEach(btn => {
                const name = btn.getAttribute('data-name_properties');
                if (name && !groups.includes(name)) groups.push(name);
            });
            return groups;
        }

        function getAttributeOptions(group) {
            const values = [];
            document.querySelectorAll('.button-value[data-name_properties]').forEach(btn => {
                if (btn.getAttribute('data-name_properties') !== group) return;
                const value = btn.getAttribute('data-attribute');
                if (value !== null && !values.includes(value)) values.push(value);
            });
            return values;
        }

        function getSelectedAttributeNames() {
            const selected = new Set();
            document.querySelectorAll('.button-value.active').forEach(btn => {
                const name = btn.getAttribute('data-name_properties');
                if (name) selected.add(name);
            });
            return selected;
        }

        function updateVariantLabels() {
            document.querySelectorAll('[data-variant-current]').forEach(el => {
                const group = el.getAttribute('data-variant-current');
                const active = Array.from(document.querySelectorAll('.button-value.active')).find(btn =>
                    btn.getAttribute('data-name_properties') === group
                );
                const value = active ? active.getAttribute('data-attribute') : '';
                const label = active ? (active.getAttribute('data-label') || value) : '';
                el.textContent = label || '';
                el.classList.toggle('is-empty', !value);
            });
        }

        window.updateProductVariantLabels = updateVariantLabels;
        updateVariantLabels();

        function syncAttributeSelection(group, value) {
            document.querySelectorAll('.button-value').forEach(btn => {
                if (btn.getAttribute('data-name_properties') !== group) return;
                const isActive = btn.getAttribute('data-attribute') === value;
                btn.classList.toggle('active', isActive);
                btn.classList.remove('is-missing');
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
            updateVariantLabels();

            document.querySelectorAll('.product-attr-dialog__option').forEach(btn => {
                if (btn.getAttribute('data-name_properties') !== group) return;
                const isActive = btn.getAttribute('data-attribute') === value;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            document.querySelectorAll('.product-attr-dialog__group').forEach(block => {
                if (block.getAttribute('data-attr-group') === group) {
                    block.classList.remove('is-missing');
                }
            });

            if (attrDialogError) attrDialogError.hidden = true;
        }

        function renderAttrDialogGroups(missing) {
            if (!attrDialogGroups) return;
            attrDialogGroups.innerHTML = '';

            missing.forEach(group => {
                const block = document.createElement('div');
                block.className = 'product-attr-dialog__group';
                block.setAttribute('data-attr-group', group);

                const groupButton = document.querySelector('.button-value[data-name_properties="' + CSS.escape(group) + '"]');
                const title = document.createElement('div');
                title.className = 'product-attr-dialog__group-name';
                title.textContent = groupButton?.getAttribute('data-group-label') || group;

                const optionsWrap = document.createElement('div');
                optionsWrap.className = 'product-attr-dialog__options';

                getAttributeOptions(group).forEach(value => {
                    const sourceButton = Array.from(document.querySelectorAll('.button-value[data-name_properties="' + CSS.escape(group) + '"]'))
                        .find(btn => btn.getAttribute('data-attribute') === value);
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'product-attr-dialog__option';
                    option.textContent = sourceButton?.getAttribute('data-label') || value;
                    option.setAttribute('data-name_properties', group);
                    option.setAttribute('data-attribute', value);
                    option.setAttribute('aria-pressed', 'false');
                    optionsWrap.appendChild(option);
                });

                block.append(title, optionsWrap);
                attrDialogGroups.appendChild(block);
            });
        }

        function markMissingAttributes(missing) {
            document.querySelectorAll('.button-value').forEach(btn => {
                const group = btn.getAttribute('data-name_properties');
                btn.classList.toggle('is-missing', missing.includes(group));
            });
            if (!attrDialogGroups) return;
            attrDialogGroups.querySelectorAll('.product-attr-dialog__group').forEach(block => {
                const group = block.getAttribute('data-attr-group');
                block.classList.toggle('is-missing', missing.includes(group));
            });
        }

        function validateProductAttributes(action = '') {
            if (action) pendingProductAction = action;

            const required = getRequiredAttributeGroups();
            if (!required.length) return true;

            const selected = getSelectedAttributeNames();
            const missing = required.filter(name => !selected.has(name));

            markMissingAttributes(missing);
            if (!missing.length) return true;

            lastMissingAttrGroup = missing[0];
            renderAttrDialogGroups(missing);

            if (attrDialogError) attrDialogError.hidden = true;
            if (attrDialogSubmit) {
                attrDialogSubmit.textContent = pendingProductAction === 'cart' ? 'Добавить в корзину' : 'Купить';
            }

            if (attrDialog && typeof attrDialog.showModal === 'function') {
                if (!attrDialog.open) attrDialog.showModal();
            } else if (attrDialog) {
                attrDialog.setAttribute('open', '');
            }
            return false;
        }

        attrDialogGroups?.addEventListener('click', (event) => {
            const option = event.target.closest('.product-attr-dialog__option');
            if (!option) return;
            const group = option.getAttribute('data-name_properties');
            const value = option.getAttribute('data-attribute');
            if (group !== null && value !== null) {
                syncAttributeSelection(group, value);
            }
        });

        attrDialogSubmit?.addEventListener('click', () => {
            const required = getRequiredAttributeGroups();
            const selected = getSelectedAttributeNames();
            const missing = required.filter(name => !selected.has(name));

            if (missing.length) {
                markMissingAttributes(missing);
                if (attrDialogError) {
                    attrDialogError.hidden = false;
                    attrDialogError.textContent = 'Выберите: ' + missing.join(', ');
                }
                const firstMissingGroup = attrDialogGroups?.querySelector('.product-attr-dialog__group.is-missing') || attrDialogGroups?.querySelector('.product-attr-dialog__group');
                firstMissingGroup?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                return;
            }

            const action = pendingProductAction;
            pendingProductAction = '';
            lastMissingAttrGroup = '';
            suppressAttrDialogScroll = true;

            if (attrDialog && typeof attrDialog.close === 'function') {
                attrDialog.close();
            } else {
                attrDialog?.removeAttribute('open');
            }

            if (action === 'cart') {
                proceedAddToCart();
            } else if (action === 'buy') {
                proceedBuyNow();
            }
        });

        document.querySelectorAll('[data-attr-close]').forEach(button => {
            button.addEventListener('click', () => {
                if (attrDialog && typeof attrDialog.close === 'function') {
                    attrDialog.close();
                } else {
                    attrDialog?.removeAttribute('open');
                }
            });
        });

        if (attrDialog) {
            attrDialog.addEventListener('click', (event) => {
                if (event.target === attrDialog) attrDialog.close?.();
            });
            attrDialog.addEventListener('close', () => {
                if (suppressAttrDialogScroll) {
                    suppressAttrDialogScroll = false;
                    return;
                }
                pendingProductAction = '';
                if (!lastMissingAttrGroup) return;
                const target = Array.from(document.querySelectorAll('.button-value')).find(btn =>
                    btn.getAttribute('data-name_properties') === lastMissingAttrGroup && btn.offsetParent !== null
                );
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                lastMissingAttrGroup = '';
            });
        }

        let cartBusy = false;

        function setCartState(isInCart) {
            const activeSrc = '/icon/basket-product-btn-active.svg';
            const inactiveSrc = '/icon/basket-product-btn-inactive.svg';
            const nextLabel = isInCart ? 'Убрать из корзины' : 'Добавить в корзину';
            document.querySelectorAll('[data-mobile-cart]').forEach(button => {
                button.classList.toggle('is-in-cart', isInCart);
                button.setAttribute('aria-pressed', isInCart ? 'true' : 'false');
                button.setAttribute('aria-label', nextLabel);
                button.setAttribute('title', nextLabel);
                const img = button.querySelector('img');
                if (img) img.src = isInCart ? activeSrc : inactiveSrc;
                const label = button.querySelector('[data-cart-label]');
                if (label) label.textContent = isInCart ? 'В корзине' : 'В корзину';
            });
            const desktopButton = document.getElementById('addToCartBtn');
            if (desktopButton) {
                desktopButton.classList.toggle('is-in-cart', isInCart);
                desktopButton.setAttribute('aria-pressed', isInCart ? 'true' : 'false');
                desktopButton.setAttribute('aria-label', nextLabel);
                desktopButton.setAttribute('title', nextLabel);
                const img = desktopButton.querySelector('img');
                if (img) img.src = isInCart ? activeSrc : inactiveSrc;
            }
            if (typeof window.tmSyncMobileBuyRow === 'function') {
                window.tmSyncMobileBuyRow();
            }
        }

        let cartToastTimer = null;
        function showCartToast(message) {
            let toast = document.getElementById('tmProductToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'tmProductToast';
                toast.className = 'tm-product-toast';
                toast.setAttribute('role', 'status');
                toast.setAttribute('aria-live', 'polite');
                document.body.appendChild(toast);
            }
            toast.textContent = message;
            toast.classList.add('is-visible');
            window.clearTimeout(cartToastTimer);
            cartToastTimer = window.setTimeout(function () {
                toast.classList.remove('is-visible');
            }, 2200);
        }

        function addToCart() {
            if (!validateProductAttributes('cart')) return;
            proceedAddToCart();
        }

        function proceedAddToCart() {
            if (cartBusy) return;
            cartBusy = true;
            const attributes = getSelectedAttributes();

            fetch('/user/addCart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: getQuantity(),
                    attributes: JSON.stringify(attributes)
                })
            })
                .then(async response => {
                    let data = null;
                    try {
                        data = await response.json();
                    } catch (error) {
                        data = null;
                    }
                    return { ok: response.ok, status: response.status, data: data || {} };
                })
                .then(result => {
                    if (result.status === 401) {
                        window.location.href = '/login';
                        return;
                    }
                    if (!result.ok || result.data.error) {
                        if (result.data.message) showCartToast(result.data.message);
                        return;
                    }
                    if (result.data.quantity !== undefined) {
                        updateBasketBadge(result.data.quantity);
                        setCartState(true);
                        showCartToast('Товар добавлен в корзину');
                    }
                })
                .catch(error => console.error('Ошибка добавления в корзину:', error))
                .finally(() => {
                    cartBusy = false;
                });
        }

        function removeFromCart() {
            if (cartBusy) return;
            cartBusy = true;

            fetch('/user/removeCart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId })
            })
                .then(response => {
                    if (response.status === 401) {
                        window.location.href = '/login';
                        return null;
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data || !data.success) return;
                    updateBasketBadge(data.quantity ?? 0);
                    setCartState(false);
                    showCartToast('Товар удалён из корзины');
                })
                .catch(error => console.error('Ошибка удаления из корзины:', error))
                .finally(() => {
                    cartBusy = false;
                });
        }

        function toggleCart() {
            if (cartBusy) return;
            const isInCart = !!document.querySelector('#addToCartBtn.is-in-cart, [data-mobile-cart].is-in-cart');
            if (isInCart) {
                removeFromCart();
            } else {
                addToCart();
            }
        }

        function buyNow() {
            if (!validateProductAttributes('buy')) return;
            proceedBuyNow();
        }

        function proceedBuyNow() {
            const attributes = getSelectedAttributes();
            const url = '/checkout/product?product_id=' + productId
                + '&quantity=' + getQuantity()
                + '&attributes=' + encodeURIComponent(JSON.stringify(attributes));

            window.location.href = url;
        }

        document.getElementById('addToCartBtn')?.addEventListener('click', toggleCart);
        document.querySelectorAll('[data-mobile-cart]').forEach(button => {
            button.addEventListener('click', toggleCart);
        });
        document.getElementById('buyNowBtn')?.addEventListener('click', buyNow);
        document.querySelectorAll('[data-mobile-buy]').forEach(button => {
            button.addEventListener('click', buyNow);
        });

        document.querySelectorAll('[data-favorite-product]').forEach(button => {
            button.addEventListener('click', function () {
                fetch('/favorites/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                    .then(response => {
                        if (response.status === 401) {
                            window.location.href = '/login';
                            return null;
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data || data.favorited === undefined) return;
                        document.querySelectorAll('[data-favorite-product]').forEach(btn => {
                            btn.classList.toggle('active', data.favorited);
                            btn.setAttribute('aria-pressed', data.favorited ? 'true' : 'false');
                            const img = btn.querySelector('.heart-img');
                            if (img) {
                                img.src = data.favorited ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg';
                            }
                        });
                        const badge = document.getElementById('favorites-count');
                        if (badge) {
                            badge.textContent = data.count;
                            badge.classList.toggle('active', Number(data.count) > 0);
                        }
                    })
                    .catch(error => console.error('Ошибка избранного:', error));
            });
        });
    });
</script>


<style>
    /* Общий контейнер */
    .product {
        padding: 20px 12px;
    }

    /* ===== ДЕСКТОПНАЯ ВЕРСИЯ ===== */
    .product-mobile {
        display: none;
    }

    .product-desktop {
        width: 100%;
        max-width: 1440px;
        margin-left: auto;
        margin-right: auto;
    }

    .product-title {
        width: 100%;
        margin-bottom: 20px;
        color: #16211c;
        font-size: clamp(24px, 1.9vw, 30px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.015em;
        text-wrap: balance;
    }

    /* контейнер 2 колонок */
    .product-body {
        display: flex;
        gap: 20px;
    }

    .product-left {
        flex: 1;
        min-width: 0;
    }

    .product-right {
        flex: 1;
        min-width: 0;
    }

    /* Галерея */
    .gallery {
        width: 100%;
    }

    /* Главная картинка */
    .gallery-main {
        position: relative;
        width: 100%;
        height: auto;
        aspect-ratio: 1 / 1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }

    .gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: zoom-in;
    }

    .gallery-main img:focus-visible {
        outline: 3px solid #14955C;
        outline-offset: -3px;
    }

    .gallery-main img[hidden],
    .gallery-video[hidden] {
        display: none !important;
    }

    .gallery-video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 12px;
        background: #0f1512;
        cursor: pointer;
    }

    .gallery-main.is-video .gallery-zoom {
        display: none;
    }

    /* Кастомный видеоплеер */
    .gallery-main:not(.is-video) .tm-video-controls {
        display: none;
    }

    .tm-video-controls {
        position: absolute;
        inset: 0;
        z-index: 5;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        pointer-events: none;
        font-family: inherit;
    }

    .tm-video-big-play {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 68px;
        height: 68px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.94);
        color: #008148;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        pointer-events: auto;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28);
        transition: opacity 0.2s ease, transform 0.2s ease, background-color 0.2s ease;
    }

    .tm-video-big-play:hover {
        background: #ffffff;
        transform: translate(-50%, -50%) scale(1.05);
    }

    .tm-video-big-play:active {
        transform: translate(-50%, -50%) scale(0.97);
    }

    .tm-video-big-play svg {
        display: block;
        width: 28px;
        height: 28px;
    }

    .tm-video-controls.is-playing .tm-video-big-play {
        opacity: 0;
        pointer-events: none;
        transform: translate(-50%, -50%) scale(0.9);
    }

    .tm-video-bar {
        pointer-events: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 28px 12px 10px;
        color: #ffffff;
        background: linear-gradient(to top, rgba(8, 12, 10, 0.84), rgba(8, 12, 10, 0.42) 60%, rgba(8, 12, 10, 0));
    }

    .tm-video-btn {
        flex: 0 0 auto;
        width: 34px;
        height: 34px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.18s ease, transform 0.18s ease;
    }

    .tm-video-btn:hover {
        background: rgba(255, 255, 255, 0.16);
    }

    .tm-video-btn:active {
        transform: scale(0.94);
    }

    .tm-video-btn svg {
        display: block;
        width: 18px;
        height: 18px;
    }

    .tm-video-btn:focus-visible,
    .tm-video-big-play:focus-visible,
    .tm-video-progress:focus-visible {
        outline: 2px solid #7ee2b0;
        outline-offset: 2px;
    }

    .tm-video-btn .tm-icon-pause {
        display: none;
    }

    .tm-video-controls.is-playing .tm-video-bar .tm-icon-play {
        display: none;
    }

    .tm-video-controls.is-playing .tm-video-bar .tm-icon-pause {
        display: block;
    }

    .tm-video-btn .tm-icon-volume-off {
        display: none;
    }

    .tm-video-controls.is-muted .tm-video-btn .tm-icon-volume-on {
        display: none;
    }

    .tm-video-controls.is-muted .tm-video-btn .tm-icon-volume-off {
        display: block;
    }

    .tm-video-time {
        flex: 0 0 auto;
        min-width: 74px;
        color: rgba(255, 255, 255, 0.92);
        font-size: 11px;
        line-height: 1;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .tm-video-progress {
        flex: 1 1 auto;
        min-width: 0;
        height: 18px;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        appearance: none;
        -webkit-appearance: none;
        accent-color: #2fb979;
        cursor: pointer;
    }

    .tm-video-progress::-webkit-slider-runnable-track {
        height: 4px;
        border-radius: 99px;
        background: linear-gradient(
            to right,
            #47d695 0%,
            #47d695 var(--tm-video-progress, 0%),
            rgba(255, 255, 255, 0.35) var(--tm-video-progress, 0%),
            rgba(255, 255, 255, 0.35) 100%
        );
    }

    .tm-video-progress::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 12px;
        height: 12px;
        margin-top: -4px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        background: #14955c;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
    }

    .tm-video-progress::-moz-range-track {
        height: 4px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.35);
    }

    .tm-video-progress::-moz-range-progress {
        height: 4px;
        border-radius: 99px;
        background: #47d695;
    }

    .tm-video-progress::-moz-range-thumb {
        width: 12px;
        height: 12px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        background: #14955c;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
    }

    .gallery-main:fullscreen {
        border-radius: 0;
        background: #0f1512;
    }

    .gallery-main:fullscreen .gallery-video {
        border-radius: 0;
    }

    .gallery-thumb--video {
        position: relative;
    }

    .gallery-thumb--video > img {
        filter: brightness(0.86);
    }

    .gallery-thumb__play {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #008148;
        pointer-events: none;
    }

    .gallery-thumb__play svg {
        width: 34px;
        height: 34px;
        padding: 7px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
    }

    .gallery-zoom {
        position: absolute;
        right: 12px;
        bottom: 12px;
        z-index: 4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        color: #333334;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
        cursor: zoom-in;
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }

    .gallery-zoom:hover {
        background: #ffffff;
        color: #008148;
        transform: scale(1.05);
    }

    .gallery-zoom:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .gallery-zoom svg {
        display: block;
        width: 18px;
        height: 18px;
    }

    /* Слайдер */
    .gallery-thumbs-shell {
        position: relative;
        width: 100%;
        min-width: 0;
        margin: 10px 0 0 0;
    }

    .gallery-thumbs {
        margin: 0;
        padding: 1px 0 5px 1px;
        display: flex;
        gap: 13px;
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .gallery-thumbs::-webkit-scrollbar {
        display: none;
    }

    .gallery-thumbs-arrow {
        position: absolute;
        z-index: 4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid #d7e4dc;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.96);
        color: #008148;
        box-shadow: 0 4px 14px rgba(18, 58, 40, 0.22);
        cursor: pointer;
        transition: background-color 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
    }

    .gallery-thumbs-arrow[hidden] {
        display: none !important;
    }

    .gallery-thumbs-arrow:hover {
        background: #f2faf6;
        box-shadow: 0 6px 18px rgba(18, 58, 40, 0.28);
    }

    .gallery-thumbs-arrow:active {
        background: #e6f4ec;
    }

    .gallery-thumbs-arrow:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .gallery-thumbs-arrow svg {
        display: block;
        width: 16px;
        height: 16px;
    }

    .gallery-thumbs-arrow--prev {
        left: 2px;
        top: 50%;
        margin-top: -15px;
    }

    .gallery-thumbs-arrow--next {
        right: 2px;
        top: 50%;
        margin-top: -15px;
    }

    /* Превью */
    .gallery-thumb {
        flex: 0 0 104px;
        width: 104px;
        height: 104px;
        aspect-ratio: 1 / 1;
        border-radius: 12px;
        overflow: hidden;
        margin: 1px 0 5px 1px;
        cursor: pointer;
        transition: box-shadow 0.18s ease;
    }

    .gallery-thumb:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
    }

    .gallery-thumb.active {
        box-shadow: 0 0 0 2px #14955C;
    }

    /* Большой десктоп: превью слева от главного фото, сама галерея компактнее */
    @media (min-width: 1440px) {
        .product-body {
            display: grid;
            grid-template-columns: minmax(0, 640px) minmax(0, 1fr);
            gap: 32px;
            align-items: start;
        }

        .product-left,
        .product-right {
            min-width: 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: 104px minmax(0, 1fr);
            grid-template-areas: "thumbs main";
            gap: 12px;
            align-items: start;
        }

        .gallery-main {
            grid-area: main;
            min-width: 0;
        }

        .gallery-thumbs-shell {
            grid-area: thumbs;
            width: 104px;
            margin: 0;
        }

        .gallery-thumbs {
            flex-direction: column;
            gap: 10px;
            width: 104px;
            margin: 0;
            padding: 3px;
            max-height: 524px;
            box-sizing: border-box;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .gallery-thumbs-arrow {
            left: 50%;
            right: auto;
            width: 28px;
            height: 28px;
            margin-left: -14px;
            margin-top: 0;
            transform: rotate(90deg);
        }

        .gallery-thumbs-arrow--prev {
            top: 2px;
            bottom: auto;
        }

        .gallery-thumbs-arrow--next {
            top: auto;
            bottom: 2px;
        }

        .gallery-thumb {
            flex: 0 0 auto;
            width: 98px;
            height: 98px;
            aspect-ratio: 1 / 1;
            margin: 0;
        }
    }

    /* Правая часть - контент */
    .content-box {
        width: 100%;
    }

    /* Контейнер названия и цены */
    .product-info {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .product-info-left {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .product-info-left .product-description {
        flex: 0 0 auto;
    }

    .product-info-left .product-attributes-block {
        width: 100%;
        max-width: none;
        margin-top: 0;
    }

    .product-info-left .product-variants:last-child {
        margin-bottom: 0;
    }

    .product-description {
        font-size: clamp(15px, 0.28vw + 12.1px, 17.5px);
        line-height: 1.5;
        color: #6C6A6A;
        font-weight: 450;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-width: 0;
    }

    .product-description {
        flex: 1 1 auto;
    }

    .product-card-section {
        flex: 0 0 clamp(248px, 56%, 300px);
        min-width: 0;
        border-radius: 16px;
        border: 1px solid var(--border-soft, #cfd8dc);
        padding: 16px;
        background: #ffffff;
        box-shadow: 0 10px 26px -20px rgba(18, 58, 40, 0.18);
    }

    /* На больших экранах блок покупки чуть шире и гибче */
    @media (min-width: 1440px) {
        .product-card-section {
            flex: 0 0 clamp(300px, 52%, 336px);
        }
    }

    /* Цена */
    .product-price-section {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-price-section-new {
        font-weight: 700;
        font-size: clamp(22px, 0.35vw + 18.6px, 26px);
        color: rgba(51, 51, 52, 1);
    }

    .product-price-section-old {
        font-weight: 500;
        font-size: clamp(14px, 0.2vw + 12px, 16px);
        color: rgba(51, 51, 52, 1);
        opacity: 0.6;
        text-decoration: line-through;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: clamp(15px, 0.24vw + 12.5px, 17px);
        font-weight: 600;
        color: rgba(240, 172, 47, 1);
    }

    .product-rating-img {
        width: 16px;
        height: 16px;
    }

    .product-card-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .product-card-left {
        flex: 1;
    }

    /* Количество */
    .quantity-wrapper {
        margin-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px 12px;
        flex-wrap: wrap;
    }
    .quantity-wrapper .product-delivery {
        flex: 1 1 auto;
        margin-top: 0;
        text-align: right;
        white-space: nowrap;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 500;
        color: #5e6d66;
    }

    .quantity {
        display: inline-flex;
        align-items: center;
        height: 44px;
        border: 1px solid var(--border-soft, #cfd8dc);
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
        flex-shrink: 0;
    }

    .quantity-btn {
        width: 40px;
        height: 100%;
        padding: 0;
        border: 0;
        background: transparent;
        color: #333334;
        font-family: inherit;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.18s ease, color 0.18s ease, transform 0.15s ease;
    }

    .quantity-btn:hover {
        background: #eef5f1;
        color: #0d7a4c;
    }

    .quantity-btn:active {
        transform: scale(0.94);
    }

    .quantity-input {
        width: 46px;
        height: 100%;
        padding: 0;
        border: 0;
        background: transparent;
        color: #333334;
        font-family: inherit;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        outline: none;
    }

    .quantity-input:focus-visible {
        outline: 2px solid #14955C;
        outline-offset: -2px;
        border-radius: 8px;
    }

    /* Кнопки действий */
    .product-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin-top: 16px;
    }

    .action-btn {
        height: 46px;
        border-radius: 12px;
        border: 1px solid transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition:
            transform 0.18s ease,
            background-color 0.2s ease,
            border-color 0.2s ease,
            color 0.2s ease,
            box-shadow 0.2s ease;
    }

    .action-btn:active {
        transform: scale(0.96);
    }

    .action-btn:focus-visible {
        outline: 2px solid #14955C;
        outline-offset: 2px;
    }

    .action-cart {
        width: 46px;
        flex-shrink: 0;
        border: 1px solid #14955C;
        background: #ffffff;
    }

    .action-cart:hover {
        background: #eef7f2;
    }

    .action-cart.is-in-cart {
        background: #008148;
        border-color: #008148;
    }

    .action-cart.is-in-cart:hover {
        background: #006b3c;
        border-color: #006b3c;
    }

    .action-cart .basket-img {
        width: 22px;
        height: 22px;
        object-fit: contain;
    }

    .tm-product-toast {
        position: fixed;
        left: 50%;
        bottom: 36px;
        z-index: 100000;
        max-width: min(420px, calc(100% - 32px));
        padding: 11px 18px;
        border-radius: 12px;
        background: rgba(22, 33, 28, 0.94);
        color: #ffffff;
        font-family: 'Onest', -apple-system, 'Segoe UI', sans-serif;
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.4;
        text-align: center;
        opacity: 0;
        pointer-events: none;
        transform: translate(-50%, 10px);
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .tm-product-toast.is-visible {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    @media (max-width: 1024px) {
        .tm-product-toast {
            bottom: calc(152px + env(safe-area-inset-bottom, 0px));
        }
    }

    .action-buy {
        flex: 1;
        min-width: 0;
        background: #14955C;
        border-color: #14955C;
        color: #ffffff;
        font-family: inherit;
        font-size: 20px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
    }

    .action-buy:hover {
        background: #0d834f;
        border-color: #0d834f;
    }

    .action-favorite {
        width: 46px;
        flex-shrink: 0;
        border-radius: 50%;
        border: 1px solid var(--border-soft, #cfd8dc);
        background: #ffffff;
        box-shadow: none;
    }

    .action-favorite:hover {
        border-color: #14955C;
        background: #f7fbf9;
    }

    .action-favorite.active {
        border-color: #14955C;
        background: #eef7f2;
    }

    .action-favorite .heart-img {
        width: 22px;
        height: 22px;
        object-fit: contain;
    }

    .product-delivery {
        margin-top: 12px;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 500;
        line-height: 1.4;
        color: #68686b;
        text-align: center;
    }

    .product-card-section .product-seller {
        margin-top: 10px !important;
        font-size: clamp(12.5px, 0.28vw + 9.6px, 15px);
        line-height: 1.4;
        color: #5e6d66;
    }

    .product-card-section .product-seller a {
        color: #008148;
        font-weight: 600;
        text-decoration: none;
    }

    .product-card-section .product-seller a:hover {
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    /* Характеристики товара */
    .product-spec-title {
        font-size: 18px;
        color: #6C6A6A;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .product-spec-value {
        color: #000;
        font-weight: 600;
    }

    .product-spec-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        max-width: 100%;
    }

    .spec-btn {
        width: 59px;
        height: 49px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        font-weight: 500;
        background: #fff;
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.04);
    }

    .spec-active {
        background: #14955C;
        color: #fff;
    }

    .spec-btn:not(.spec-active) {
        background: #fff;
    }

    .spec-btn.spec-gray {
        background: #DEDBDB;
    }

    .product-characteristics-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
        margin-top: 20px;
    }

    .characteristic-row {
        display: flex;
        align-items: baseline;
        margin-bottom: 8px;
        font-weight: 400;
    }

    .char-key {
        color: #6C6A6A;
        font-size: 18px;
        white-space: nowrap;
        font-weight: 450;
    }

    .char-dots {
        flex: 1;
        min-width: 16px;
        align-self: flex-end;
        height: 5px;
        margin: 0 8px 2px;
        border: 0;
        background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
        background-size: 8px 5px;
        background-repeat: repeat-x;
        background-position: left bottom;
        transform: none;
    }

    .char-value {
        color: #333333;
        font-size: 18px;
        white-space: nowrap;
        font-weight: 450;
    }

    .characteristics-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .js-tab-link:hover {
        color: inherit;
    }

    .go-to-description {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #F5F3F3;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 600;
    }

    .go-to-description-icon {
        width: 16px;
        height: 16px;
    }

    /* Отзывы (превью под галереей) */
    .product-reviews-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }

    .product-reviews {
        width: 100%;
        max-width: 560px;
        margin-top: 14px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #f5f5f5;
        box-sizing: border-box;
    }

    .reviews-preview-title {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
        color: #8a8a8a;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 500;
        line-height: 1.3;
    }

    .reviews-preview-icon {
        display: block;
        width: 15px;
        height: auto;
        flex-shrink: 0;
        opacity: 0.9;
    }

    .reviews-preview-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        color: #333333;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
    }

    .reviews-preview-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #e2e2e2;
        color: #333333;
        font-size: clamp(12px, 0.25vw + 7.8px, 14px);
        font-weight: 700;
        flex-shrink: 0;
    }

    .reviews-preview-author {
        color: #008148;
        font-size: clamp(13px, 0.3vw + 10.2px, 16px);
        font-weight: 600;
        white-space: nowrap;
    }

    .reviews-preview-dots {
        flex: 1;
        min-width: 12px;
        align-self: flex-end;
        height: 5px;
        margin-bottom: 7px;
        border: 0;
        background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
        background-size: 8px 5px;
        background-repeat: repeat-x;
        background-position: left bottom;
        transform: none;
    }

    .reviews-preview-date {
        color: #333333;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        white-space: nowrap;
    }

    .reviews-preview-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        flex-shrink: 0;
    }

    .reviews-preview-stars img {
        display: block;
        width: clamp(13px, 0.22vw + 10.7px, 16px);
        height: clamp(13px, 0.22vw + 10.7px, 16px);
    }

    .review-text-main {
        margin-top: 8px;
        color: #333333;
        font-size: clamp(13px, 0.3vw + 10.2px, 16px);
        font-weight: 400;
        line-height: 1.55;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow-wrap: anywhere;
    }

    /* ===== МОБИЛЬНАЯ ВЕРСИЯ ===== */
    @media (max-width: 1024px) {
        .product-desktop {
            display: none;
        }

        .product-mobile {
            display: block;
            padding-bottom: 24px;
            overflow-x: clip;
        }

        .product-title {
            font-size: 20px;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        /* Галерея */
        .product-mobile .gallery-main {
            position: relative;
            height: auto;
            aspect-ratio: 1 / 1;
            margin-top: -22px;
        }

        .product-mobile .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .product-mobile .gallery-thumb {
            flex: 0 0 calc((100% - 39px) / 4);
            width: auto;
            height: auto;
            aspect-ratio: 1;
            margin: 1px 0 5px 1px;
        }

        .mobile-product-heart-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 5;
            width: 32px;
            height: 32px;
            padding: 3px;
            border: 1px solid var(--border-soft, #cfd8dc);
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .mobile-product-heart-btn.active {
            border-color: #14955C;
            background: #f3fbf7;
        }

        .mobile-product-heart-btn img {
            width: 22px;
            height: 22px;
        }

        .mobile-product-rating-card {
            position: absolute;
            bottom: 0;
            left: 12px;
            z-index: 5;
            min-width: 53px;
            height: 24px;
            padding: 2px 7px;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            color: rgba(240, 172, 47, 1);
            font-size: 14px;
            font-weight: 500;
            background: #ffffff;
            border-top: 1px solid #cfd8dc;
            border-left: 1px solid #cfd8dc;
            border-right: 1px solid #cfd8dc;
            box-sizing: border-box;
            pointer-events: none;
        }

        .mobile-product-rating-card img {
            width: 14px;
            height: 14px;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            display: inline;
        }

        /* Вкладки */
        .product-tabs-mobile {
            margin-top: 20px;
        }

        .product-tabs-mobile .tabs-wrapper {
            display: flex;
            gap: 10px;
        }

        .product-tabs-mobile .tab-block {
            display: flex;
            justify-content: center;
        }

        .product-tabs-mobile .tab-block {
            width: auto;
        }

        .product-tabs-mobile .tabs-wrapper {
            display: flex;
            gap: 10px;
        }

        .product-tabs-mobile .tab-block {
            display: flex;
            justify-content: center;
        }

        .product-tabs-mobile .tab-btn-mobile.active {
            background: #14955C;
            color: #ffffff;
            border: none;
        }

        .product-tabs-mobile .tab-btn-mobile:not(.active) {
            background: transparent;
            border: 1px solid #14955C;
            color: #14955C;
        }


        .tab-content {
            display: none;
            margin-top: 15px;
        }

        .tab-content.block {
            display: block;
        }

        .product-description-full {
            font-size: 16px;
            line-height: 1.5;
            color: #6C6A6A;
        }

        .product-mobile .product-spec {
            margin-top: 15px;
        }

        .product-mobile .product-characteristics {
            margin-top: 15px;
        }

        .product-mobile .characteristics-header {
            display: none;
        }

        /* Сворачиваемый текст */
        .text-wrap {
            position: relative;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            display: inline;
            margin-left: 5px;
        }

        .text-wrap.collapsed::after {
            content: '';
            position: absolute;
            bottom: 1.5em;
            right: 50px;
            width: 60px;
            height: 1.5em;
            background: linear-gradient(to right, transparent, #fff);
            pointer-events: none;
        }


        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            position: absolute;
            bottom: 0;
            right: 0;
            background: #fff;
            padding-left: 5px;
            z-index: 1;
        }

        .text-wrap.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 50px;
            width: 60px;
            height: 1.5em;
            background: linear-gradient(to right, transparent, #fff);
            pointer-events: none;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            position: absolute;
            bottom:0;
            right:0;
            background: #fff;
            padding-left: 5px;
        }

        .product-description-full:not(.collapsed),
        .product-characteristics:not(.collapsed) {
            font-size: 16px;
            line-height: 1.5;
            color: #272727;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            position: absolute;
            bottom: 0;
            right: 0;
            background: #fff;
            padding-left: 5px;
        }

        .text-wrap.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 50px;
            width: 60px;
            height: 1.5em;
            background: linear-gradient(to right, transparent, #fff);
            pointer-events: none;
        }

        .product-description-full {
            font-size: 16px;
            line-height:1.5;
            color: #272727;
        }

        .description-wrap:not(.expanded) .product-description-full {
            max-height: 4.5em;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .description-wrap.expanded .product-description-full {
            max-height: none;
        }

        .product-characteristics {
            font-size: 16px;
            line-height:1.5;
        }

        .description-wrap:not(.expanded) .product-characteristics {
            max-height: 4.5em;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .description-wrap.expanded .product-characteristics {
            max-height: none;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            display: inline;
            margin-left: 5px;
        }

        .description-wrap:not(.expanded)::after {
            content: '';
            position: absolute;
            bottom: 1.5em;
            right: 0;
            width: 60px;
            height: 1.5em;
            background: linear-gradient(to left, #fff, transparent);
            pointer-events: none;
        }

        .product-description-full.expanded {
            -webkit-line-clamp: unset;
            display: block;
        }

        .product-characteristics {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            position: relative;
        }

        .product-characteristics.expanded {
            -webkit-line-clamp: unset;
            display: block;
        }

        .expand-btn {
            color: #26C0EA;
            font-weight: 500;
            cursor: pointer;
            display: inline;
        }


        /* ==============================
           Мобильные вкладки товара
           ============================== */

        .product-tabs-mobile {
            margin-top: 20px;
        }

        /* Контейнер кнопок.
           Важно: кнопки не растягиваем на всю ширину. */
        .product-tabs-mobile .tabs-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
        }

        /* Обёртка кнопки занимает только ширину своей кнопки */
        .product-tabs-mobile .tab-block {
            display: inline-flex;
            width: auto;
            flex: 0 0 auto;
        }

        /* Сама кнопка.
           Внутренние отступы есть со всех сторон.
           Ширина зависит только от текста + padding. */
        .product-tabs-mobile .tab-btn-mobile {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: auto;
            flex: 0 0 auto;

            min-height: 28px;
            padding: 5px 15px;

            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;

            white-space: nowrap;
            cursor: pointer;
        }

        /* Активная вкладка */
        .product-tabs-mobile .tab-btn-mobile.active {
            background: #14955C;
            color: #ffffff;
            border: 1px solid #14955C;
        }

        /* Неактивная вкладка */
        .product-tabs-mobile .tab-btn-mobile:not(.active) {
            background: transparent;
            color: #14955C;
            border: 1px solid #14955C;
        }


        /* ==============================
           Контент вкладок
           ============================== */

        .product-tabs-mobile .tab-content {
            display: none;
            margin-top: 15px;
        }

        .product-tabs-mobile .tab-content.block {
            display: block;
        }


        /* ==============================
           Описание и характеристики
           ============================== */

        /* Общий контейнер текста */
        .product-tabs-mobile .text-wrap {
            position: relative;
        }

        /* Основной текст описания и характеристик */
        .product-tabs-mobile .product-description-full,
        .product-tabs-mobile .product-characteristics {
            font-size: 16px;
            line-height: 1.5;
            color: #272727;
            font-weight: 500;
        }

        /* В свёрнутом состоянии показываем только 3 строки */
        .product-tabs-mobile .text-wrap.collapsed .product-description-full,
        .product-tabs-mobile .text-wrap.collapsed .product-characteristics {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;

            overflow: hidden;
        }

        /* Кнопка "...ещё".
           Она визуально является продолжением последней строки текста. */
        .product-tabs-mobile .expand-btn {
            color: #008148;
            font-size: 16px;
            line-height: 1.5;
            font-weight: 500;
            cursor: pointer;
            background: #ffffff;
        }

        /* В свёрнутом виде ставим "...ещё" в конец третьей строки */
        .product-tabs-mobile .text-wrap.collapsed .expand-btn {
            position: absolute;
            right: 0;
            bottom: 0;

            padding-left: 5px;
        }

        /* Небольшой белый фон перед "...ещё",
           чтобы кнопка аккуратно продолжала текст */
        .product-tabs-mobile .text-wrap.collapsed .expand-btn::before {
            content: '';
            position: absolute;
            right: 100%;
            bottom: 0;

            width: 35px;
            height: 100%;

            background: linear-gradient(to right, transparent, #ffffff);
        }

        /* В раскрытом состоянии кнопка идёт обычной строкой после текста */
        .product-tabs-mobile .text-wrap:not(.collapsed) .expand-btn {
            position: static;
            display: inline-block;
            margin-top: 5px;
            padding-left: 0;
        }


        /* ==============================
           Характеристики
           ============================== */

        .product-tabs-mobile .product-characteristics {
            margin-top: 0;
        }

        /* Строка характеристики */
        .product-tabs-mobile .characteristic-row {
            display: flex;
            align-items: baseline;
            gap: 6px;
        }

        /* Название характеристики */
        .product-tabs-mobile .char-key {
            color: #6C6A6A;
            font-weight: 500;
            white-space: nowrap;
        }

        /* Точки между названием и значением */
        .product-tabs-mobile .char-dots {
            flex: 1;
            min-width: 16px;
            align-self: flex-end;
            height: 5px;
            margin: 0 8px 2px;
            border: 0;
            background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
            background-size: 8px 5px;
            background-repeat: repeat-x;
            background-position: left bottom;
            transform: none;
        }

        /* Значение характеристики */
        .product-tabs-mobile .char-value {
            color: #333333;
            font-weight: 500;
            white-space: nowrap;
        }

        .product-tabs-mobile .tabs-wrapper {
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }

        .product-tabs-mobile .tabs-wrapper::-webkit-scrollbar {
            display: none;
        }

        .product-tabs-mobile .text-wrap {
            padding-bottom: 0;
        }

        .product-tabs-mobile .text-wrap.collapsed .product-description-full {
            min-height: 72px;
        }

        .product-tabs-mobile .text-wrap.collapsed .product-characteristics {
            display: block;
            max-height: 96px;
            overflow: hidden;
        }

        .product-tabs-mobile .text-wrap:not(.collapsed) .product-description-full,
        .product-tabs-mobile .text-wrap:not(.collapsed) .product-characteristics {
            display: block;
            max-height: none;
            overflow: visible;
        }

        .product-tabs-mobile .expand-btn {
            border: 0;
            appearance: none;
        }

        .mobile-rating-card,
        .mobile-comments-preview {
            margin-top: 18px;
            padding: 14px;
            border: 1px solid #cfd8dc;
            border-radius: 16px;
            background: #F5F3F3;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }

        .mobile-rating-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .mobile-rating-value {
            color: #333334;
            font-size: 34px;
            font-weight: 700;
            line-height: 1;
        }

        .mobile-rating-stars {
            display: flex;
            gap: 4px;
        }

        .mobile-rating-stars img {
            width: 18px;
            height: 18px;
        }

        .mobile-rating-count {
            margin-top: 4px;
            color: #949494;
            font-size: 14px;
            font-weight: 500;
        }

        .mobile-rating-bars {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .mobile-rating-row {
            display: grid;
            grid-template-columns: 72px 1fr 28px;
            align-items: center;
            gap: 8px;
            color: #949494;
            font-size: 13px;
            font-weight: 500;
        }

        .mobile-rating-row b {
            color: #949494;
            font-size: 13px;
            font-weight: 500;
            text-align: right;
        }

        .mobile-rating-bar {
            height: 7px;
            border-radius: 10px;
            background: #D9D9D9;
            overflow: hidden;
        }

        .mobile-rating-bar i {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: #F0AC2F;
        }

        .mobile-section-title {
            margin-bottom: 12px;
            color: #333334;
            font-size: 18px;
            font-weight: 700;
            line-height: 22px;
        }

        .mobile-reviews-title {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
            color: #949494;
            font-size: 18px;
            font-weight: 600;
            line-height: 22px;
        }

        .mobile-reviews-title .reviews-icon {
            width: 18px;
            height: 18px;
            transform: translateY(1px);
        }

        .mobile-comment-card {
            padding: 12px 0;
            border-bottom: 1px solid #cfd8dc;
        }

        .mobile-comment-card:last-child {
            border-bottom: 0;
        }

        .mobile-comment-head {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #949494;
            font-size: 12px;
            line-height: 16px;
            min-width: 0;
        }

        .mobile-comment-head b {
            color: #008148;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .mobile-comment-date {
            color: #949494;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .mobile-comment-stars {
            display: flex;
            align-items: center;
            gap: 3px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .mobile-comment-stars img {
            width: 13px;
            height: 13px;
        }

        .mobile-comment-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #D9D9D9;
            color: #333334;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .mobile-comment-text {
            margin-top: 8px;
            color: #272727;
            font-size: 14px;
            font-weight: 400;
            line-height: 20px;
        }

        .mobile-all-comments-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            margin-top: 12px;
            border-radius: 12px;
            background: rgba(0, 129, 72, 0.08);
            color: #008148;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .mobile-buy-panel {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 54px;
            z-index: 9998;
            padding: 10px 12px 12px;
            border-top: 1px solid #cfd8dc;
            border-radius: 8px 8px 0 0;
            background: #ffffff;
            box-shadow: 0 -4px 18px rgba(0, 0, 0, 0.06);
            box-sizing: border-box;
        }

        .mobile-buy-price-row {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 12px;
        }

        .mobile-buy-price-new {
            color: #333334;
            font-size: 20px;
            font-weight: 700;
            line-height: 22px;
        }

        .mobile-buy-price-old {
            color: rgba(51, 51, 52, 0.55);
            font-size: 12px;
            font-weight: 500;
            line-height: 16px;
            text-decoration: line-through;
        }

        .mobile-buy-actions {
            display: grid;
            grid-template-columns: 76px 1fr;
            gap: 10px;
        }

        .mobile-buy-cart,
        .mobile-buy-button {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            border-radius: 8px;
            cursor: pointer;
        }

        .mobile-buy-cart {
            border: 1px solid #008148;
            background: #ffffff;
        }

        .mobile-buy-cart img {
            width: 23px;
            height: 23px;
        }

        .mobile-buy-button {
            gap: 8px;
            border: 1px solid #008148;
            background: #008148;
            color: #ffffff;
            font-size: 20px;
            font-weight: 400;
            line-height: 24px;
        }

        .mobile-buy-button img {
            width: 22px;
            height: 22px;
        }
    }

    /* Адаптивность текстов и выбора параметров на мобильных */
    @media (max-width: 1024px) {
        .product-mobile .product-title,
        .product-mobile .product-seller,
        .product-mobile .product-description-full,
        .product-mobile .product-characteristics,
        .product-mobile .characteristic-row,
        .product-mobile .char-key,
        .product-mobile .char-value {
            max-width: 100%;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .product-tabs-mobile .product-description-full,
        .product-tabs-mobile .product-characteristics {
            font-size: 15px;
            line-height: 1.55;
        }

        .product-tabs-mobile .characteristic-row {
            align-items: flex-start;
            gap: 6px;
            max-width: 100%;
        }

        .product-tabs-mobile .char-key {
            flex: 0 1 auto;
            min-width: 0;
            white-space: normal;
            font-size: 14px;
            line-height: 1.45;
        }

        .product-tabs-mobile .char-value {
            flex: 0 1 55%;
            min-width: 0;
            max-width: 55%;
            white-space: normal;
            text-align: right;
            font-size: 14px;
            line-height: 1.45;
        }

        .product-tabs-mobile .char-dots {
            flex: 1 1 16px;
            min-width: 16px;
        }

        .mobile-attributes {
            padding: 14px !important;
            border: 1px solid var(--border-soft, #cfd8dc);
            border-radius: 16px;
            background: #ffffff !important;
            box-sizing: border-box;
        }

        .mobile-attributes .mobile-attribute-group {
            display: flex !important;
            flex-direction: column;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 8px;
            padding: 10px 0;
            border-bottom: 1px solid #e1e8e5;
        }

        .mobile-attributes .mobile-attribute-group:first-child {
            padding-top: 0;
        }

        .mobile-attributes .mobile-attribute-group:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .mobile-attributes .mobile-attribute-group > div {
            margin-bottom: 0;
        }

        .mobile-attributes .mobile-attribute-name {
            color: #5e6d66;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }

        .mobile-attributes .mobile-attribute-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
        }

        .mobile-attributes .button-value {
            min-height: 38px;
            margin: 0;
            padding: 7px 14px;
            border: 1px solid var(--border-soft, #cfd8dc);
            border-radius: 10px;
            background: #ffffff;
            color: #333334;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .mobile-attributes .button-value.active {
            border-color: #008148;
            background: #008148;
            color: #ffffff;
        }

        .mobile-attributes .button-value.is-missing {
            border-color: #c0392b;
            box-shadow: 0 0 0 2px rgba(192, 57, 43, 0.12);
        }

        .mobile-attributes .mobile-attribute-static {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e1e8e5;
        }

        .mobile-attributes .mobile-attribute-static:first-child {
            padding-top: 0;
        }

        .mobile-attributes .mobile-attribute-static:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .mobile-attributes .mobile-attribute-static-key {
            flex: 0 1 46%;
            color: #5e6d66;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .mobile-attributes .mobile-attribute-static-value {
            flex: 1 1 54%;
            min-width: 0;
            color: #333334;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .product-mobile .product-seller a,
        .product-mobile .product-title {
            overflow-wrap: anywhere;
        }
    }

    /* Попап обязательных параметров */
    .product-attr-dialog {
        width: min(400px, calc(100vw - 32px));
        max-width: none;
        margin: auto;
        padding: 0;
        border: 0;
        border-radius: 20px;
        background: transparent;
        color: #333334;
        font-family: inherit;
        overflow: visible;
    }

    .product-attr-dialog::backdrop {
        background: rgba(15, 25, 20, 0.42);
        backdrop-filter: blur(3px);
    }

    .product-attr-dialog__card {
        padding: 22px;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 24px 60px -24px rgba(10, 25, 18, 0.45);
    }

    .product-attr-dialog__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
    }

    .product-attr-dialog__head h3 {
        margin: 0;
        color: #16211c;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .product-attr-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border: 1px solid #cfd8dc;
        border-radius: 10px;
        background: #ffffff;
        color: #555;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
    }

    .product-attr-dialog__text {
        margin: 0 0 10px;
        color: #5e6d66;
        font-size: 14px;
        line-height: 1.5;
    }

    .product-attr-dialog__groups {
        display: grid;
        gap: 10px;
        margin: 0 0 14px;
        max-height: min(46vh, 360px);
        overflow-y: auto;
    }

    .product-attr-dialog__group {
        padding: 12px;
        border: 1px solid #cfd8dc;
        border-radius: 14px;
        background: #f8faf9;
    }

    .product-attr-dialog__group.is-missing {
        border-color: #c0392b;
        box-shadow: 0 0 0 2px rgba(192, 57, 43, 0.1);
    }

    .product-attr-dialog__group-name {
        margin-bottom: 8px;
        color: #333334;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
    }

    .product-attr-dialog__options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .product-attr-dialog__option {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 7px 14px;
        border: 1px solid #b9c9c1;
        border-radius: 10px;
        background: #ffffff;
        color: #333334;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.3;
        cursor: pointer;
        transition:
            background-color 0.18s ease,
            border-color 0.18s ease,
            color 0.18s ease,
            transform 0.15s ease;
    }

    .product-attr-dialog__option:hover {
        border-color: #008148;
        color: #0d7a4c;
    }

    .product-attr-dialog__option:active {
        transform: scale(0.96);
    }

    .product-attr-dialog__option.active {
        border-color: #008148;
        background: #008148;
        color: #ffffff;
    }

    .product-attr-dialog__error {
        margin: 0 0 12px;
        color: #b02a2a;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.45;
    }

    .product-attr-dialog__actions {
        display: flex;
        gap: 10px;
        margin-top: 4px;
    }

    .product-attr-dialog__actions .product-attr-dialog__btn {
        flex: 1;
        width: auto;
    }

    .product-attr-dialog__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 44px;
        padding: 0 18px;
        border: 0;
        border-radius: 999px;
        background: #008148;
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.18s ease;
    }

    .product-attr-dialog__btn:hover {
        background: #006a3b;
    }

    .product-attr-dialog__btn:active {
        transform: scale(0.97);
    }

    .product-attr-dialog__btn--ghost {
        border: 1px solid #b9c9c1;
        background: #ffffff;
        color: #333334;
    }

    .product-attr-dialog__btn--ghost:hover {
        border-color: #008148;
        background: #f5f8f6;
        color: #006a3b;
    }

    .product-attr-dialog button:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }
</style>

<style>
    /* Адаптация под макет T-test: варианты и отзывы на мобильных */
    @media (max-width: 1024px) {
        .mobile-attributes.mobile-variants-only {
            margin: 12px 0 14px;
            padding: 0 !important;
            border: 0;
            border-radius: 0;
            background: transparent !important;
        }

        .mobile-variant-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mobile-variant-row + .mobile-variant-row {
            margin-top: 12px;
        }

        .mobile-variant-label {
            color: #333334;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }

        .mobile-variant-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .mobile-attributes.mobile-variants-only .button-value {
            min-width: 42px;
            min-height: 34px;
            margin: 0;
            padding: 6px 14px;
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            background: #ffffff;
            color: #333334;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
            cursor: pointer;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        }

        .mobile-attributes.mobile-variants-only .button-value:hover {
            border-color: #14955C;
            background: #f5fbf8;
            color: #0d7a4c;
        }

        .mobile-attributes.mobile-variants-only .button-value:focus-visible {
            outline: 2px solid #008148;
            outline-offset: 2px;
        }

        .mobile-attributes.mobile-variants-only .button-value.active {
            border-color: #008148;
            background: #008148;
            color: #ffffff;
        }

        .mobile-attributes.mobile-variants-only .button-value.is-missing {
            border-color: #c0392b;
            box-shadow: 0 0 0 2px rgba(192, 57, 43, 0.12);
        }

        .product-tabs-mobile {
            margin-top: 14px;
        }

        .product-tabs-mobile .tabs-wrapper {
            gap: 8px;
        }

        .product-tabs-mobile .tab-btn-mobile {
            min-height: 32px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .product-tabs-mobile .tab-btn-mobile.active {
            border: 1px solid #008148;
            background: #008148;
            color: #ffffff;
        }

        .product-tabs-mobile .tab-btn-mobile:not(.active) {
            border: 1px solid #008148;
            background: transparent;
            color: #008148;
        }

        .mobile-comments-preview {
            margin-top: 14px;
            padding: 16px;
            border: 1px solid #e4e4e4;
            border-radius: 14px;
            background: #f5f5f5;
            box-shadow: none;
        }

        .mobile-reviews-title {
            margin-bottom: 10px;
            color: #8a8a8a;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.3;
        }

        .mobile-reviews-title .reviews-icon {
            width: 14px;
            height: auto;
            transform: none;
            opacity: 0.9;
        }

        .mobile-preview-review {
            margin-bottom: 12px;
        }

        .mobile-comment-head {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 5px;
            color: #333333;
            font-size: 12px;
            line-height: 1.3;
        }

        .mobile-comment-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e2e2e2;
            color: #333333;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .mobile-comment-head b {
            color: #008148;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .mobile-preview-dots {
            flex: 1;
            min-width: 10px;
            align-self: flex-end;
            height: 5px;
            margin-bottom: 6px;
            border: 0;
            background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
            background-size: 8px 5px;
            background-repeat: repeat-x;
            background-position: left bottom;
            transform: none;
        }

        .mobile-comment-date {
            color: #333333;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .mobile-comment-stars {
            display: inline-flex;
            align-items: center;
            gap: 1px;
            margin-left: 0;
            flex-shrink: 0;
        }

        .mobile-comment-stars img {
            width: 12px;
            height: 12px;
        }

        .mobile-comment-text {
            margin-top: 8px;
            color: #333333;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .mobile-preview-rating {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #e3e3e3;
        }

        .mobile-rating-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .mobile-rating-score {
            color: #333333;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.2;
        }

        .mobile-rating-head .mobile-rating-stars {
            display: flex;
            gap: 2px;
            margin-left: auto;
        }

        .mobile-rating-head .mobile-rating-stars img {
            width: 14px;
            height: 14px;
        }

        .mobile-rating-bars {
            display: grid;
            gap: 6px;
        }

        .mobile-rating-row {
            display: grid;
            grid-template-columns: 58px 1fr;
            align-items: center;
            gap: 8px;
        }

        .mobile-rating-label {
            color: #777777;
            font-size: 11px;
            font-weight: 400;
            line-height: 1.2;
            white-space: nowrap;
        }

        .mobile-rating-track {
            display: block;
            height: 5px;
            border-radius: 99px;
            background: #e3e3e3;
            overflow: hidden;
        }

        .mobile-rating-fill {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: #F0AC2F;
        }

        .mobile-rating-note {
            margin: 10px 0 0;
            color: #777777;
            font-size: 11px;
            line-height: 1.4;
        }

        .mobile-all-reviews-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            margin-top: 12px;
            border-radius: 10px;
            background: rgba(0, 129, 72, 0.08);
            color: #008148;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
    }
</style>

<script>
    // Мобильные вкладки
    const mobileTabBtns = document.querySelectorAll('.tab-btn-mobile');

    if (mobileTabBtns.length >0) {
        mobileTabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const tab = btn.dataset.tab;
                mobileTabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                document.querySelectorAll('.product-tabs-mobile .tab-content').forEach(content => {
                    content.classList.remove('block');
                });

                document.querySelector(`.product-tabs-mobile .tab-${tab}`)?.classList.add('block');
            });
        });
    }

    // Кнопки раскрытия описания и характеристик на мобильном
    const expandBtns = document.querySelectorAll('.product-tabs-mobile .expand-btn');

    expandBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const textWrap = btn.closest('.text-wrap');
            if (textWrap && textWrap.classList.contains('text-wrap')) {
                textWrap.classList.toggle('collapsed');
                btn.textContent = textWrap.classList.contains('collapsed') ? '...ещё' : 'Скрыть';
            }
        });
    });

    document.querySelectorAll('.mobile-all-comments-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector(link.getAttribute('href'))?.scrollIntoView({behavior: 'smooth', block: 'start'});
        });
    });

    document.querySelectorAll('.mobile-product-heart-btn').forEach(button => {
        button.addEventListener('click', () => {
            const img = button.querySelector('.heart-img');
            if (!img) return;

            img.src = img.src.includes('unpressed-heart.svg')
                ? '/icon/pressed-heart.svg'
                : '/icon/unpressed-heart.svg';
        });
    });
</script>
