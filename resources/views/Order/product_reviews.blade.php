@extends('main')

@php
    $firstImage = $detailImages[0] ?? '/image/TestProductImg/product-test.png';
    $shortDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', product_description($product)), 220);
    $reviewsWord = plural_ru($reviewsTotal, 'отзыв', 'отзыва', 'отзывов');
    $ogImage = str_starts_with($firstImage, 'http') ? $firstImage : url($firstImage);
@endphp

@section('title', 'Отзывы о ' . $product->name . ' — T-MARKET')
@section('meta_description', $seoDescription)
@section('canonical', $reviewsUrl)
@section('og_type', 'product')
@section('og_image', $ogImage)

@section('content')
    <div class="container py-4 page-shell tm-reviews-page">
        @include('Partials.breadcrumbs', [
            'items' => [
                ['name' => $product->name, 'url' => $productUrl],
                ['name' => 'Отзывы'],
            ],
        ])

        <section class="tm-reviews-product-card" aria-label="Товар">
            <a class="tm-reviews-product-card__thumb" href="{{ $productUrl }}">
                <img src="{{ $firstImage }}" alt="{{ $product->name }}" width="104" height="104" loading="lazy">
            </a>

            <div class="tm-reviews-product-card__body">
                <div class="tm-reviews-product-card__eyebrow">Отзывы о товаре</div>
                <h1 class="tm-reviews-product-card__title">
                    <a href="{{ $productUrl }}">{{ $product->name }}</a>
                </h1>
                @if($shortDescription !== '')
                    <p class="tm-reviews-product-card__desc">{{ $shortDescription }}</p>
                @endif

                @if(!empty($detailAttributes))
                    <div class="tm-reviews-product-specs" aria-label="Характеристики товара">
                        @foreach(array_slice($detailAttributes, 0, 4, true) as $attrName => $attrValue)
                            <span class="tm-reviews-product-spec">
                                <b>{{ tr($attrName) }}:</b>
                                {{ is_array($attrValue) ? implode(', ', array_map('tr', $attrValue)) : tr((string) $attrValue) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="tm-reviews-product-card__meta">
                <div class="tm-reviews-product-card__rating">
                    <span class="tm-reviews-product-card__score">{{ number_format($detailRating, 1) }}</span>
                    <span class="tm-reviews-product-card__stars" aria-hidden="true">
                        @for($i = 1; $i <= 5; $i++)
                            <img src="{{ $i <= round($detailRating) ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="14" height="14">
                        @endfor
                    </span>
                    <span class="tm-reviews-product-card__count">{{ $reviewsTotal }} {{ $reviewsWord }}</span>
                </div>
                <div class="tm-reviews-product-card__price">{{ number_format((float) $product->price, 0, ',', ' ') }} KGS</div>
                <a class="tm-reviews-product-card__action" href="{{ $productUrl }}">К товару</a>
            </div>
        </section>

        <div class="tm-reviews-layout"
             id="product-reviews-page"
             data-product-id="{{ (int) $product->id }}"
             data-authenticated="{{ $isCommentAuthorized ? '1' : '0' }}"
             data-login-url="{{ url('/login') }}"
             data-has-more="{{ $hasMoreReviews ? '1' : '0' }}"
             data-reviews-limit="{{ (int) $reviewsLimit }}">
            <div class="tm-reviews-main">
                <div class="tm-reviews-heading">
                    <div class="reviews-list-header">
                        <img class="reviews-list-header__icon" src="/icon/reviews.svg" alt="" aria-hidden="true" width="18" height="15">
                        <span>Отзывы: {{ $reviewsTotal }}</span>
                    </div>
                    <span class="tm-reviews-sort">Сначала новые</span>
                </div>

                <div class="product-reviews-list" data-reviews-page-list>
                    @if($reviews)
                        @include('Order._review_items', [
                            'reviews' => $reviews,
                            'product' => $product,
                            'detailImages' => $detailImages,
                            'detailCommentCounts' => $detailCommentCounts,
                            'detailVotes' => $detailVotes,
                            'isCommentAuthorized' => $isCommentAuthorized,
                            'showPhotos' => false,
                        ])
                    @else
                        <p class="tm-reviews-empty">Отзывов пока нет. Оформите заказ — после поступления в пункт выдачи можно будет оставить оценку и комментарий в разделе «Мои заказы».</p>
                    @endif
                </div>

                @if($reviewsTotal > 0)
                    <div class="tm-reviews-sentinel" data-reviews-sentinel @if(!$hasMoreReviews) hidden @endif aria-hidden="true"></div>

                    <div class="tm-reviews-status" data-reviews-page-status hidden role="status" aria-live="polite">
                        <span class="tm-reviews-spinner" aria-hidden="true"></span>
                        <span data-reviews-page-status-text>Загружаем отзывы...</span>
                    </div>

                    <div class="tm-reviews-end" data-reviews-page-end @if($hasMoreReviews) hidden @endif>Вы просмотрели все отзывы</div>
                @endif
            </div>

            <div class="tm-reviews-divider" aria-hidden="true"></div>

            <aside class="tm-reviews-aside" aria-label="Рейтинг товара">
                <div class="reviews-rating-panel">
                    <div class="reviews-rating-head">
                        <span class="reviews-rating-score">{{ number_format($detailRating, 1) }} / 5</span>
                        <span class="reviews-rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <img src="{{ $i <= round($detailRating) ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="16" height="16">
                            @endfor
                        </span>
                    </div>
                    <p class="reviews-rating-subtitle">Рейтинг формируется на основе актуальных отзывов</p>
                    <div class="reviews-rating-bars">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <div class="reviews-rating-row">
                                <span class="reviews-rating-label">{{ $star }} {{ plural_ru($star, 'звезда', 'звезды', 'звёзд') }}</span>
                                <span class="reviews-rating-track">
                                    <span class="reviews-rating-fill" style="width: {{ $detailRatingBars[$star] }}%"></span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <p class="reviews-rating-note">Отзывы могут оставлять только те, кто купил товар. Так мы формируем честный рейтинг.</p>
                </div>
            </aside>
        </div>
    </div>

    <style>
        .tm-reviews-page {
            max-width: 1440px;
            margin-left: auto;
            margin-right: auto;
        }

        .tm-reviews-product-card {
            display: grid;
            grid-template-columns: 104px minmax(0, 1fr) auto;
            align-items: center;
            gap: 18px;
            padding: 18px;
            border: 1px solid #e6ede9;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 12px 28px -24px rgba(18, 58, 40, 0.35);
        }

        .tm-reviews-product-card__thumb {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 104px;
            height: 104px;
            border-radius: 14px;
            background: #f5f8f6;
            overflow: hidden;
        }

        .tm-reviews-product-card__thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .tm-reviews-product-card__body {
            min-width: 0;
        }

        .tm-reviews-product-card__eyebrow {
            margin-bottom: 4px;
            color: #008148;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .tm-reviews-product-card__title {
            margin: 0;
            color: #16211c;
            font-size: clamp(17px, 0.4vw + 12px, 22px);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }

        .tm-reviews-product-card__title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.18s ease;
        }

        .tm-reviews-product-card__title a:hover {
            color: #008148;
        }

        .tm-reviews-product-card__desc {
            display: -webkit-box;
            max-width: 75ch;
            margin: 6px 0 0;
            color: #68686b;
            font-size: 13.5px;
            line-height: 1.5;
            overflow: hidden;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .tm-reviews-product-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .tm-reviews-product-spec {
            display: inline-flex;
            align-items: baseline;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 8px;
            background: #f4f8f6;
            color: #5d6461;
            font-size: 11.5px;
            line-height: 1.35;
        }

        .tm-reviews-product-spec b {
            color: #333334;
            font-weight: 600;
        }

        .tm-reviews-product-card__meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 7px;
            flex-shrink: 0;
        }

        .tm-reviews-product-card__rating {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #68686b;
            font-size: 12px;
            line-height: 1.3;
            white-space: nowrap;
        }

        .tm-reviews-product-card__score {
            color: #16211c;
            font-size: 20px;
            font-weight: 700;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .tm-reviews-product-card__stars {
            display: inline-flex;
            align-items: center;
            gap: 1px;
        }

        .tm-reviews-product-card__stars img {
            display: block;
            width: 14px;
            height: 14px;
        }

        .tm-reviews-product-card__count {
            color: #8a8f8d;
        }

        .tm-reviews-product-card__price {
            color: #16211c;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .tm-reviews-product-card__action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 14px;
            border: 1px solid rgba(0, 129, 72, 0.35);
            border-radius: 999px;
            background: #ffffff;
            color: #006b3c;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .tm-reviews-product-card__action:hover {
            border-color: #008148;
            background: #008148;
            color: #ffffff;
        }

        .tm-reviews-product-card__action:focus-visible,
        .tm-reviews-product-card__title a:focus-visible,
        .tm-reviews-product-card__thumb:focus-visible {
            outline: 2px solid #008148;
            outline-offset: 2px;
            border-radius: 8px;
        }

        .tm-reviews-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 2px clamp(260px, 28%, 340px);
            align-items: start;
            margin-top: 20px;
        }

        .tm-reviews-main {
            min-width: 0;
            padding-right: 28px;
        }

        .tm-reviews-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf1ef;
        }

        .tm-reviews-heading .reviews-list-header {
            margin: 0;
            color: #16211c;
            font-size: clamp(17px, 0.45vw + 11.4px, 21px);
            font-weight: 700;
        }

        .tm-reviews-heading .reviews-list-header__icon {
            width: 18px;
        }

        .tm-reviews-sort {
            color: #8a8f8d;
            font-size: 12.5px;
            line-height: 1.3;
            white-space: nowrap;
        }

        .tm-reviews-divider {
            width: 2px;
            min-height: 100%;
            align-self: stretch;
            border-radius: 1px;
            background: #d9d9d9;
        }

        .tm-reviews-aside {
            position: sticky;
            top: 96px;
            min-width: 0;
            padding-left: 28px;
        }

        .tm-reviews-aside .reviews-rating-panel {
            padding: 0;
        }

        .tm-reviews-sentinel {
            width: 100%;
            height: 1px;
        }

        .tm-reviews-status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 20px 0 6px;
            color: #8a8f8d;
            font-size: 13px;
            line-height: 1.4;
            text-align: center;
        }

        .tm-reviews-status[hidden],
        .tm-reviews-sentinel[hidden],
        .tm-reviews-end[hidden] {
            display: none !important;
        }

        .tm-reviews-status.is-error {
            color: #b02a2a;
        }

        .tm-reviews-spinner {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            border: 2px solid rgba(0, 129, 72, 0.25);
            border-top-color: #008148;
            border-radius: 50%;
            animation: tmReviewsSpin 0.7s linear infinite;
        }

        .tm-reviews-status.is-error .tm-reviews-spinner {
            display: none;
        }

        @keyframes tmReviewsSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .tm-reviews-end {
            margin-top: 18px;
            padding: 16px 0 4px;
            border-top: 1px solid #edf1ef;
            color: #8a8f8d;
            font-size: 13px;
            line-height: 1.4;
            text-align: center;
        }

        .tm-reviews-empty {
            margin: 0;
            color: #68686b;
            font-size: 14px;
            line-height: 1.5;
        }

        @include('Order._review_item_styles')

        @media (max-width: 900px) {
            .tm-reviews-layout {
                display: flex;
                flex-direction: column;
            }

            .tm-reviews-main {
                padding-right: 0;
            }

            .tm-reviews-divider {
                display: none;
            }

            .tm-reviews-aside {
                order: -1;
                position: static;
                width: 100%;
                padding: 0 0 16px;
                margin-bottom: 16px;
                border-bottom: 1px solid #edf1ef;
            }

            .tm-reviews-aside .reviews-rating-note {
                max-width: none;
            }
        }

        @media (max-width: 768px) {
            .tm-reviews-product-card {
                grid-template-columns: 76px minmax(0, 1fr);
                align-items: start;
                gap: 12px;
                padding: 14px;
                border-radius: 16px;
            }

            .tm-reviews-product-card__thumb {
                width: 76px;
                height: 76px;
                border-radius: 12px;
            }

            .tm-reviews-product-card__eyebrow {
                margin-bottom: 2px;
                font-size: 10.5px;
            }

            .tm-reviews-product-card__title {
                font-size: 16.5px;
                line-height: 1.3;
            }

            .tm-reviews-product-card__desc {
                margin-top: 4px;
                font-size: 12.5px;
                line-height: 1.45;
                -webkit-line-clamp: 2;
            }

            .tm-reviews-product-specs {
                flex-wrap: wrap;
                gap: 5px;
                overflow: visible;
                padding-bottom: 0;
            }

            .tm-reviews-product-spec {
                flex: 0 0 auto;
                white-space: nowrap;
                font-size: 11px;
            }

            .tm-reviews-product-spec:nth-child(n + 3) {
                display: none;
            }

            .tm-reviews-product-card__meta {
                grid-column: 1 / -1;
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 8px 12px;
                width: 100%;
                padding-top: 10px;
                border-top: 1px solid #edf3ef;
            }

            .tm-reviews-product-card__score {
                font-size: 18px;
            }

            .tm-reviews-product-card__stars img {
                width: 13px;
                height: 13px;
            }

            .tm-reviews-product-card__price {
                font-size: 15px;
            }

            .tm-reviews-product-card__action {
                min-height: 32px;
                padding: 0 12px;
                font-size: 12px;
            }

            .tm-reviews-heading {
                margin-bottom: 12px;
                padding-bottom: 10px;
            }

            .tm-reviews-heading .reviews-list-header {
                font-size: 17px;
            }

            .tm-reviews-sort {
                font-size: 11.5px;
            }
        }

        @media (max-width: 600px) {
            .tm-reviews-aside {
                display: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const section = document.getElementById('product-reviews-page');
            if (!section) {
                return;
            }

            const productId = parseInt(section.dataset.productId || '0', 10) || 0;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isAuthorized = section.dataset.authenticated === '1';
            const loginUrl = section.dataset.loginUrl || '/login';

            @include('Order._review_interactions_script')

            const listEl = section.querySelector('[data-reviews-page-list]');
            const sentinel = section.querySelector('[data-reviews-sentinel]');
            const statusEl = section.querySelector('[data-reviews-page-status]');
            const statusTextEl = section.querySelector('[data-reviews-page-status-text]');
            const endEl = section.querySelector('[data-reviews-page-end]');
            const limit = parseInt(section.dataset.reviewsLimit || '10', 10) || 10;

            let offset = listEl ? listEl.querySelectorAll('[data-review-item]').length : 0;
            let hasMore = section.dataset.hasMore === '1';
            let loading = false;
            let failed = false;

            function setStatus(message, isError) {
                if (!statusEl) return;
                if (statusTextEl) statusTextEl.textContent = message || '';
                statusEl.classList.toggle('is-error', !!isError);
                statusEl.hidden = !message;
            }

            function finishLoading() {
                hasMore = false;
                if (sentinel) sentinel.hidden = true;
                setStatus('', false);
                if (endEl) endEl.hidden = false;
            }

            function loadMore() {
                if (loading || !hasMore || !productId || !listEl) {
                    return;
                }

                loading = true;
                failed = false;
                setStatus('Загружаем отзывы...', false);

                fetch('/product/' + productId + '/reviews?offset=' + offset + '&limit=' + limit, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(function (response) {
                        if (!response.ok) throw new Error('load_failed');
                        return response.json();
                    })
                    .then(function (data) {
                        const html = data && typeof data.html === 'string' ? data.html.trim() : '';
                        const template = document.createElement('template');
                        template.innerHTML = html;
                        const nodes = Array.from(template.content.querySelectorAll('[data-review-item]'));

                        if (!nodes.length) {
                            finishLoading();
                            return;
                        }

                        nodes.forEach(function (node) {
                            listEl.appendChild(node);
                            offset += 1;
                            if (typeof window.tmInitReviewItem === 'function') {
                                window.tmInitReviewItem(node);
                            }
                        });

                        hasMore = !!(data && data.hasMore === true);
                        if (!hasMore) {
                            finishLoading();
                            return;
                        }

                        setStatus('', false);
                        window.requestAnimationFrame(function () {
                            if (!sentinel || sentinel.hidden || !hasMore || loading) {
                                return;
                            }
                            if (sentinel.getBoundingClientRect().top <= window.innerHeight + 400) {
                                loadMore();
                            }
                        });
                    })
                    .catch(function () {
                        failed = true;
                        setStatus('Не удалось загрузить отзывы. Прокрутите немного, чтобы попробовать снова.', true);
                    })
                    .finally(function () {
                        loading = false;
                    });
            }

            function isSentinelNear() {
                if (!sentinel || sentinel.hidden) return false;
                return sentinel.getBoundingClientRect().top <= window.innerHeight + 400;
            }

            if (hasMore && sentinel) {
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function (entries) {
                        if (entries.some(function (entry) { return entry.isIntersecting; })) {
                            loadMore();
                        }
                    }, { rootMargin: '400px 0px' });
                    observer.observe(sentinel);
                } else {
                    window.addEventListener('scroll', function () {
                        if (!loading && !failed && hasMore && isSentinelNear()) {
                            loadMore();
                        }
                    }, { passive: true });
                }
            }

            window.addEventListener('scroll', function () {
                if (failed && !loading && hasMore && isSentinelNear()) {
                    loadMore();
                }
            }, { passive: true });
        });
    </script>
@endsection
