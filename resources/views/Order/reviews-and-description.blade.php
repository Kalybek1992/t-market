@php
    $detailImages = json_decode($product->image_urls ?? '[]', true);
    if (!is_array($detailImages) || count($detailImages) === 0) {
        $detailImages = ['/image/TestProductImg/product-test.png'];
    }
    $detailAttributes = json_decode($product->attributes ?? '{}', true);
    if (!is_array($detailAttributes)) {
        $detailAttributes = [];
    }
    $detailRating = $product->rating ?? 0;
    $detailReviewsTotal = product_reviews_count((int) ($product->id ?? 0));
    $detailReviews = product_reviews_page((int) ($product->id ?? 0), 0, 10);
    $hasMoreReviews = $detailReviewsTotal > count($detailReviews);
    $detailRatingBars = product_rating_breakdown((int) ($product->id ?? 0), (float) $detailRating);
    $detailCommentCounts = product_review_comment_counts((int) ($product->id ?? 0));
    $currentCommentUser = \App\Project\Models\BuyerUsers::$user ?? null;
    $isCommentAuthorized = !empty($currentCommentUser);
    $currentVoteUserId = $currentCommentUser ? (int) ($currentCommentUser->id ?? 0) : null;
    $detailVotes = product_review_votes((int) ($product->id ?? 0), $currentVoteUserId);
@endphp

<div class="container py-4 product-content page-shell"
     id="reviews-and-description-section"
     data-product-id="{{ (int) ($product->id ?? 0) }}"
     data-authenticated="{{ $isCommentAuthorized ? '1' : '0' }}"
     data-login-url="{{ url('/login') }}">
    <div class="reviews-layout">
        <div class="reviews-tabs-row">
            <div class="reviews-tabs" role="tablist" aria-label="Отзывы и описание товара">
                <button class="reviews-tab-btn active" type="button" role="tab" aria-selected="true" data-product-tab="reviews">
                    Отзывы
                </button>
                <button class="reviews-tab-btn" type="button" role="tab" aria-selected="false" data-product-tab="description">
                    Описание
                </button>
            </div>
            <div class="reviews-tabs-line" data-reviews-tabs-line aria-hidden="true"></div>
        </div>

        <div class="reviews-main">
            <div class="product-tab-panel" data-product-panel="reviews">
                <div class="reviews-list-header">
                    <img class="reviews-list-header__icon" src="/icon/reviews.svg" alt="" aria-hidden="true" width="18" height="15">
                    <span>Отзывы: {{ $detailReviewsTotal }}</span>
                </div>
                <div class="product-reviews-list">
                    @if($detailReviews)
                        @include('Order._review_items', [
                            'reviews' => $detailReviews,
                            'product' => $product,
                            'detailImages' => $detailImages,
                            'detailCommentCounts' => $detailCommentCounts,
                            'detailVotes' => $detailVotes,
                            'isCommentAuthorized' => $isCommentAuthorized,
                            'showPhotos' => true,
                        ])
                    @else
                        <p class="text-muted mb-0">Отзывов пока нет. Оформите заказ — после поступления в пункт выдачи можно будет оставить оценку и комментарий в разделе «Мои заказы».</p>
                    @endif
                </div>
                <div class="catalog-load-more-wrap" data-reviews-more-wrap @if(empty($hasMoreReviews)) hidden @endif>
                    <a href="{{ product_reviews_path($product) }}" class="catalog-load-more-btn reviews-all-link">
                        <span>Все отзывы</span>
                    </a>
                </div>
            </div>

            <div class="product-tab-panel d-none" data-product-panel="description">
                <div class="reviews-description-head">
                    <h3>Характеристики</h3>
                </div>
                @if($detailAttributes)
                    <div class="reviews-specs-list">
                        @foreach($detailAttributes as $attrName => $attrValue)
                            <div class="reviews-spec-row">
                                <span class="reviews-spec-key">{{ $attrName }}</span>
                                <span class="reviews-spec-dots" aria-hidden="true"></span>
                                <span class="reviews-spec-value">{{ is_array($attrValue) ? implode(', ', $attrValue) : $attrValue }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">Характеристики для этого товара не указаны.</p>
                @endif

                <div class="reviews-about">
                    <h3>О товаре</h3>
                    <p>{{ product_description($product) }}</p>
                </div>
            </div>
        </div>

        <div class="reviews-divider" aria-hidden="true"></div>

        <aside class="reviews-rating-panel" aria-label="Рейтинг товара">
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
        </aside>
    </div>
</div>

<style>
    #reviews-and-description-section {
        scroll-margin-top: 96px;
    }

    .reviews-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 2px clamp(260px, 32%, 340px);
        grid-template-rows: auto 1fr;
        align-items: stretch;
        width: 100%;
        max-width: 1440px;
        margin-left: auto;
        margin-right: auto;
    }

    .reviews-tabs-row {
        grid-column: 1;
        grid-row: 1;
        padding-right: 28px;
        min-width: 0;
    }

    .reviews-tabs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .reviews-tab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 132px;
        min-height: 36px;
        padding: 7px 22px;
        border: 1px solid #008148;
        border-radius: 6px;
        background: #ffffff;
        color: #008148;
        font-family: inherit;
        font-size: clamp(13px, 0.28vw + 10.1px, 15.5px);
        font-weight: 600;
        line-height: 1.3;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .reviews-tab-btn:hover {
        background: #eef7f2;
    }

    .reviews-tab-btn.active {
        background: #008148;
        border-color: #008148;
        color: #ffffff;
    }

    .reviews-tab-btn:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .reviews-tabs-line {
        position: relative;
        height: 2px;
        margin-top: 14px;
        border-radius: 1px;
        background: #d9d9d9;
        overflow: hidden;
    }

    .reviews-tabs-line::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 50%;
        border-radius: 1px;
        background: #008148;
        transform: translateX(0);
        transition: transform 0.25s ease;
    }

    .reviews-tabs-line.is-description::after {
        transform: translateX(100%);
    }

    .reviews-main {
        grid-column: 1;
        grid-row: 2;
        min-width: 0;
        padding: 18px 28px 0 0;
    }

    .reviews-all-link {
        text-decoration: none;
    }

    .reviews-divider {
        grid-column: 2;
        grid-row: 2;
        width: 2px;
        align-self: stretch;
        border-radius: 1px;
        background: #d9d9d9;
    }

    @include('Order._review_item_styles')

    .reviews-description-head {
        margin-bottom: 10px;
    }

    .reviews-description-head h3,
    .reviews-about h3 {
        margin: 0;
        color: #333334;
        font-size: clamp(16px, 0.45vw + 11.4px, 20px);
        font-weight: 700;
        line-height: 1.3;
    }

    .reviews-specs-list {
        display: grid;
        gap: 0;
    }

    .reviews-spec-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        padding: 4px 0;
        color: #333334;
        font-size: clamp(13px, 0.28vw + 10.1px, 15.5px);
        line-height: 1.5;
    }

    .reviews-spec-key {
        color: #68686b;
        font-weight: 400;
        white-space: nowrap;
    }

    .reviews-spec-dots {
        flex: 1;
        min-width: 16px;
        align-self: flex-end;
        height: 5px;
        margin-bottom: 2px;
        border: 0;
        background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
        background-size: 8px 5px;
        background-repeat: repeat-x;
        background-position: left bottom;
        transform: none;
    }

    .reviews-spec-value {
        color: #333334;
        font-weight: 500;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .reviews-about {
        margin-top: 18px;
    }

    .reviews-about h3 {
        margin-bottom: 8px;
    }

    .reviews-about p {
        margin: 0;
        max-width: 72ch;
        color: #333334;
        font-size: clamp(14px, 0.33vw + 10.6px, 17px);
        line-height: 1.65;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    @media (max-width: 1024px) {
        .product-content.page-shell {
            padding-bottom: 210px !important;
        }

        #reviews-and-description-section {
            scroll-margin-top: 130px;
        }
    }

    @media (max-width: 900px) {
        .reviews-layout {
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto auto auto;
        }

        .reviews-tabs-row {
            grid-column: 1;
            grid-row: 1;
            padding-right: 0;
        }

        .reviews-main {
            grid-column: 1;
            grid-row: 2;
            padding: 16px 0 0;
        }

        .reviews-divider {
            display: none;
        }

        .reviews-rating-panel {
            grid-column: 1;
            grid-row: 3;
            margin-top: 18px;
            padding: 18px 0 0;
            border-top: 2px solid #d9d9d9;
        }

        .reviews-rating-note {
            max-width: none;
        }
    }

    @media (max-width: 600px) {
        .reviews-tabs {
            gap: 8px;
        }

        .reviews-tab-btn {
            flex: 1;
            min-width: 0;
            min-height: 34px;
            padding: 6px 12px;
            font-size: 12.5px;
        }

        .reviews-tabs-line {
            margin-top: 12px;
        }

        .reviews-main {
            padding-top: 14px;
        }

        .reviews-rating-panel {
            display: none;
        }

        .reviews-description-head h3,
        .reviews-about h3 {
            font-size: 15px;
        }

        .reviews-spec-row {
            font-size: 12.5px;
        }

        .reviews-about p {
            font-size: 13px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const section = document.getElementById('reviews-and-description-section');
        if (!section) {
            return;
        }

        const productId = parseInt(section.dataset.productId || '0', 10) || 0;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const isAuthorized = section.dataset.authenticated === '1';
        const loginUrl = section.dataset.loginUrl || '/login';

        const tabButtons = document.querySelectorAll('.reviews-tab-btn');
        const panels = document.querySelectorAll('#reviews-and-description-section .product-tab-panel');
        const tabsLine = document.querySelector('[data-reviews-tabs-line]');

        function activateTab(target) {
            const normalized = target === 'description' ? 'description' : 'reviews';
            tabButtons.forEach(btn => {
                const isActive = btn.dataset.productTab === normalized;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            panels.forEach(panel => {
                panel.classList.toggle('d-none', panel.dataset.productPanel !== normalized);
            });
            if (tabsLine) {
                tabsLine.classList.toggle('is-description', normalized === 'description');
            }
        }

        tabButtons.forEach(button => {
            button.addEventListener('click', function () {
                activateTab(this.dataset.productTab);
            });
        });

        document.querySelectorAll('[data-open-product-tab]').forEach(link => {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                activateTab(this.getAttribute('data-open-product-tab'));
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (history.replaceState) {
                    history.replaceState(null, '', '#reviews-and-description-section');
                }
            });
        });

        @include('Order._review_interactions_script')
    });
</script>
