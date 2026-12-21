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
    $detailReviews = product_reviews((int) ($product->id ?? 0));
    $detailReviewsCount = count($detailReviews);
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
                    <img class="reviews-list-header__icon" src="/icon/reviews.svg" alt="" aria-hidden="true">
                    <span>Отзывы: {{ $detailReviewsCount }}</span>
                </div>
                <div class="product-reviews-list">
                    @forelse($detailReviews as $review)
                        @php
                            $commentsCount = $detailCommentCounts[$review['id']] ?? 0;
                            $reviewVote = $detailVotes[$review['id']] ?? ['likes' => 0, 'dislikes' => 0, 'user_vote' => 0];
                            $reviewLikes = (int) ($review['likes'] ?? 0) + (int) ($reviewVote['likes'] ?? 0);
                            $reviewDislikes = (int) ($review['dislikes'] ?? 0) + (int) ($reviewVote['dislikes'] ?? 0);
                            $reviewUserVote = (int) ($reviewVote['user_vote'] ?? 0);
                        @endphp
                        <article class="product-review-item"
                                 data-review-item
                                 data-review-index="{{ $review['id'] }}"
                                 data-comment-count="{{ $commentsCount }}">
                            <div class="product-review-head">
                                <div class="product-review-avatar">{{ $review['initial'] }}</div>
                                <div class="product-review-author">{{ $review['author'] }}</div>
                                <span class="product-review-dots" aria-hidden="true"></span>
                                <div class="product-review-date">{{ $review['date'] }}</div>
                                <div class="product-review-stars" aria-label="Оценка {{ $review['rating'] }} из 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <img src="{{ $i <= $review['rating'] ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="14" height="14">
                                    @endfor
                                </div>
                            </div>
                            <p class="product-review-text">{{ $review['text'] }}</p>
                            <div class="product-review-actions">
                                <button type="button"
                                        class="review-action review-action--like{{ $reviewUserVote === 1 ? ' is-active' : '' }}"
                                        data-review-vote="1"
                                        data-review-index="{{ $review['id'] }}"
                                        aria-label="Нравится"
                                        aria-pressed="{{ $reviewUserVote === 1 ? 'true' : 'false' }}">
                                    <img src="{{ $reviewUserVote === 1 ? '/icon/like-active.svg' : '/icon/like.svg' }}" alt="" width="15" height="15" data-vote-icon>
                                    <span data-review-like-count>{{ $reviewLikes }}</span>
                                </button>
                                <button type="button"
                                        class="review-action review-action--dislike{{ $reviewUserVote === -1 ? ' is-active' : '' }}"
                                        data-review-vote="-1"
                                        data-review-index="{{ $review['id'] }}"
                                        aria-label="Не нравится"
                                        aria-pressed="{{ $reviewUserVote === -1 ? 'true' : 'false' }}">
                                    <img src="{{ $reviewUserVote === -1 ? '/icon/dislike-active.svg' : '/icon/dislike.svg' }}" alt="" width="15" height="15" data-vote-icon>
                                    <span data-review-dislike-count>{{ $reviewDislikes }}</span>
                                </button>
                                <button type="button"
                                        class="review-action-link review-comments-toggle"
                                        data-review-comments-toggle
                                        aria-expanded="false"
                                        aria-controls="review-comments-{{ $review['id'] }}">
                                    <span data-review-comments-count @if($commentsCount === 0) hidden @endif>{{ $commentsCount }}</span>
                                    <span data-review-comments-word @if($commentsCount === 0) hidden @endif>{{ plural_ru($commentsCount, 'комментарий', 'комментария', 'комментариев') }}</span>
                                    <span data-review-comments-label @if($commentsCount > 0) hidden @endif>Комментарии</span>
                                    <span class="review-comments-toggle__arrow" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </span>
                                </button>
                                <button type="button" class="review-action-link review-reply-trigger" data-review-reply-trigger>
                                    ответить
                                </button>
                            </div>
                            @if($loop->first && count($detailImages) > 0)
                                <div class="review-photos">
                                    <div class="review-photos-label">Фото и видео</div>
                                    <div class="review-photos-row">
                                        @foreach(array_slice($detailImages, 0, 4) as $photo)
                                            <a class="review-photo"
                                               href="{{ $photo }}"
                                               target="_blank"
                                               rel="noopener"
                                               data-lightbox-group="product-{{ (int) ($product->id ?? 0) }}"
                                               data-lightbox-caption="{{ $product->name }}">
                                                <img src="{{ $photo }}" alt="{{ $product->name }}" loading="lazy">
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="review-comments"
                                 id="review-comments-{{ $review['id'] }}"
                                 data-review-comments
                                 hidden>
                                <div class="review-comments__head">
                                    <span class="review-comments__title">
                                        Комментарии <span data-review-comments-head-count @if($commentsCount === 0) hidden @endif>@if($commentsCount > 0)({{ $commentsCount }})@endif</span>
                                    </span>
                                </div>

                                @if($isCommentAuthorized)
                                    <div class="review-comment-composer" data-review-composer>
                                        <span class="review-comment-composer__avatar" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="8" r="3.5"/>
                                                <path d="M5 20c0-3.2 3.1-5.2 7-5.2s7 2 7 5.2"/>
                                            </svg>
                                        </span>
                                        <form class="review-comment-form review-comment-form--root" data-review-comment-form novalidate>
                                            <textarea class="review-comment-form__text"
                                                      name="text"
                                                      rows="1"
                                                      maxlength="1000"
                                                      placeholder="Добавить комментарий..."
                                                      aria-label="Текст комментария"></textarea>
                                            <div class="review-comment-form__foot">
                                                <span class="review-comment-form__error" data-review-comment-error hidden></span>
                                                <button type="button" class="review-comment-form__cancel" data-review-comment-cancel>Отмена</button>
                                                <button type="submit" class="review-comment-form__submit">Отправить</button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="review-comment-composer review-comment-composer--guest">
                                        <span class="review-comment-composer__avatar" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="8" r="3.5"/>
                                                <path d="M5 20c0-3.2 3.1-5.2 7-5.2s7 2 7 5.2"/>
                                            </svg>
                                        </span>
                                        <a class="review-comment-login-link" href="{{ url('/login') }}">
                                            Войдите, чтобы оставить комментарий
                                        </a>
                                    </div>
                                @endif

                                <div class="review-comments__scroll"
                                     data-review-comments-scroll
                                     tabindex="0"
                                     aria-label="Комментарии к отзыву">
                                    <div class="review-comments__list" data-review-comments-list></div>
                                    <div class="review-comments__status" data-review-comments-status hidden></div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="text-muted mb-0">Отзывов пока нет. Оформите заказ — после поступления в пункт выдачи можно будет оставить оценку и комментарий в разделе «Мои заказы».</p>
                    @endforelse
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
                    <p>{{ $product->description }}</p>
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

    .reviews-divider {
        grid-column: 2;
        grid-row: 2;
        width: 2px;
        align-self: stretch;
        border-radius: 1px;
        background: #d9d9d9;
    }

    .reviews-list-header {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 14px;
        color: #8a8f8d;
        font-size: clamp(12.5px, 0.28vw + 9.6px, 15px);
        font-weight: 500;
        line-height: 1.3;
    }

    .reviews-list-header__icon {
        display: block;
        width: 15px;
        height: auto;
        flex-shrink: 0;
        opacity: 0.9;
    }

    .product-reviews-list {
        display: grid;
        gap: 0;
    }

    .product-review-item {
        padding: 0 0 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #edf1ef;
    }

    .product-review-item:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .product-review-head {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        color: #333334;
        font-size: 12.5px;
    }

    .product-review-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e2e6e4;
        color: #333334;
        font-size: clamp(12px, 0.25vw + 7.8px, 14px);
        font-weight: 700;
        flex-shrink: 0;
    }

    .product-review-author {
        color: #008148;
        font-size: clamp(13px, 0.3vw + 10.2px, 16px);
        font-weight: 600;
        line-height: 1.35;
        white-space: nowrap;
    }

    .product-review-dots {
        flex: 1;
        min-width: 16px;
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

    .product-review-date {
        color: #333334;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 500;
        line-height: 1.35;
        white-space: nowrap;
    }

    .product-review-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        flex-shrink: 0;
    }

    .product-review-stars img {
        display: block;
        width: clamp(14px, 0.25vw + 11.5px, 17px);
        height: clamp(14px, 0.25vw + 11.5px, 17px);
    }

    .product-review-text {
        margin: 10px 0 0;
        max-width: 72ch;
        color: #333334;
        font-size: clamp(14px, 0.33vw + 10.6px, 17px);
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .product-review-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 10px;
        color: #8a8f8d;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        line-height: 1.3;
    }

    .review-action {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 500;
    }

    button.review-action {
        margin: -2px -5px;
        padding: 2px 5px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        font-family: inherit;
        font-size: inherit;
        font-weight: 500;
        line-height: inherit;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
    }

    button.review-action:hover {
        background: #f1f5f3;
    }

    button.review-action:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    button.review-action:disabled {
        cursor: default;
    }

    button.review-action.is-loading {
        opacity: 0.55;
    }

    .review-action img {
        display: block;
        width: clamp(15px, 0.2vw + 12px, 17px);
        height: clamp(15px, 0.2vw + 12px, 17px);
    }

    .review-action--like {
        color: #008148;
    }

    .review-action--dislike {
        color: #8a8f8d;
    }

    .review-action--like.is-active {
        color: #006b3c;
        font-weight: 700;
    }

    .review-action--dislike.is-active {
        color: #b42318;
        font-weight: 700;
    }

    .review-action--dislike.is-active img {
        filter: hue-rotate(-150deg) saturate(1.35) brightness(0.86);
    }

    .review-action-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        color: #2f80ed;
        font-family: inherit;
        font-size: inherit;
        font-weight: 500;
        line-height: inherit;
        cursor: pointer;
        transition: color 0.15s ease;
    }

    .review-action-link:hover {
        color: #1f65c9;
        text-decoration: underline;
    }

    .review-action-link:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 3px;
        border-radius: 4px;
    }

    .review-comments-toggle__arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        margin-left: 1px;
        transition: transform 0.2s ease;
    }

    .review-comments-toggle__arrow svg {
        display: block;
        width: 14px;
        height: 14px;
    }

    .review-comments-toggle[aria-expanded="true"] .review-comments-toggle__arrow {
        transform: rotate(180deg);
    }

    /* Комментарии к отзыву */

    .review-comments {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #e8eeeb;
    }

    .review-comments[hidden] {
        display: none !important;
    }

    .review-comments [hidden] {
        display: none !important;
    }

    .review-comments__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 6px;
    }

    .review-comments__title {
        color: #333334;
        font-size: clamp(12.5px, 0.28vw + 9.6px, 15px);
        font-weight: 600;
        line-height: 1.3;
    }

    .review-comments__title span {
        color: #8a8f8d;
        font-weight: 500;
    }

    .review-comments__scroll {
        max-height: 320px;
        overflow-y: auto;
        margin-right: -28px;
        padding-right: 28px;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #008148 #e8eeeb;
    }

    .review-comments__scroll::-webkit-scrollbar {
        width: 8px;
    }

    .review-comments__scroll::-webkit-scrollbar-track {
        background: #edf2ef;
        border-radius: 999px;
    }

    .review-comments__scroll::-webkit-scrollbar-thumb {
        background: #008148;
        border: 2px solid #edf2ef;
        border-radius: 999px;
    }

    .review-comments__scroll::-webkit-scrollbar-thumb:hover {
        background: #006a3b;
    }

    .review-comments__scroll:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 3px;
        border-radius: 4px;
    }

    .review-comments__list {
        display: block;
    }

    .review-comments__status {
        padding: 8px 0 4px;
        color: #8a8f8d;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        text-align: center;
    }

    .review-comments__status.is-error {
        color: #b02a2a;
    }

    .review-comment {
        padding: 10px 0;
    }

    .review-comment + .review-comment {
        border-top: 1px solid #eef2f0;
    }

    .review-comments__list > .review-comment:first-child {
        padding-top: 4px;
    }

    .review-comment__main {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .review-comment__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #e2e6e4;
        color: #333334;
        font-size: clamp(11px, 0.25vw + 8.2px, 13px);
        font-weight: 700;
        line-height: 1;
        flex-shrink: 0;
    }

    .review-comment__body {
        flex: 1;
        min-width: 0;
    }

    .review-comment__head {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 8px;
        margin-bottom: 3px;
    }

    .review-comment__author {
        color: #333334;
        font-size: clamp(12.5px, 0.3vw + 9.4px, 15px);
        font-weight: 600;
        line-height: 1.3;
    }

    .review-comment__date {
        color: #8a8f8d;
        font-size: clamp(11px, 0.25vw + 8.2px, 13.5px);
        line-height: 1.3;
        white-space: nowrap;
    }

    .review-comment__text {
        margin: 0 0 4px;
        color: #333334;
        font-size: clamp(13px, 0.3vw + 10.2px, 15.5px);
        line-height: 1.5;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .review-comment__reply-btn {
        padding: 0;
        border: 0;
        background: transparent;
        color: #2f80ed;
        font-family: inherit;
        font-size: clamp(11.5px, 0.28vw + 8.6px, 14px);
        font-weight: 500;
        line-height: 1.3;
        cursor: pointer;
    }

    .review-comment__reply-btn:hover {
        text-decoration: underline;
    }

    .review-comment__reply-btn:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 3px;
        border-radius: 4px;
    }

    .review-comment__replies {
        margin: 6px 0 0 34px;
        padding-left: 12px;
        border-left: 2px solid #e3ebe7;
    }

    .review-comment__replies .review-comment {
        padding: 8px 0;
    }

    .review-comment__replies .review-comment + .review-comment {
        border-top: 1px solid #f0f4f2;
    }

    .review-comment__replies .review-comment:first-child {
        padding-top: 2px;
    }

    .review-comment__replies .review-comment:last-child {
        padding-bottom: 2px;
    }

    .review-comment-composer {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
    }

    /* Корневое поле комментария показываем только после «Ответить» / фокуса */
    .review-comment-composer[data-review-composer]:not(.is-active) {
        display: none;
    }

    .review-comment-composer__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e6ebe8;
        color: #5d6461;
        flex-shrink: 0;
        overflow: hidden;
    }

    .review-comment-composer__avatar svg {
        display: block;
        width: 18px;
        height: 18px;
    }

    .review-comment-composer--guest {
        align-items: center;
        padding: 0 0 10px;
    }

    .review-comment-composer--guest .review-comment-composer__avatar {
        width: 30px;
        height: 30px;
    }

    .review-comment-login-link {
        color: #2f80ed;
        font-size: clamp(12.5px, 0.28vw + 9.6px, 15px);
        font-weight: 500;
        line-height: 1.35;
        text-decoration: none;
    }

    .review-comment-login-link:hover {
        color: #1f65c9;
        text-decoration: underline;
    }

    .review-comment-login-link:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 3px;
        border-radius: 4px;
    }

    .review-comment-composer--reply {
        margin: 8px 0 2px;
        padding: 8px 10px;
        border-radius: 10px;
        background: #f6f8f7;
    }

    .review-comment-composer--reply .review-comment-composer__avatar {
        width: 28px;
        height: 28px;
    }

    .review-comment-composer--reply .review-comment-composer__avatar svg {
        width: 16px;
        height: 16px;
    }

    .review-comment-composer .review-comment-form {
        flex: 1;
        min-width: 0;
        margin: 0;
    }

    .review-comment-form__text {
        display: block;
        width: 100%;
        min-height: 34px;
        max-height: 140px;
        padding: 6px 2px 8px;
        border: 0;
        border-bottom: 1px solid #cfd8dc;
        border-radius: 0;
        background: transparent;
        color: #333334;
        font-family: inherit;
        font-size: clamp(13px, 0.3vw + 10.2px, 15.5px);
        line-height: 1.5;
        resize: none;
        overflow-y: auto;
        box-sizing: border-box;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .review-comment-form__text::placeholder {
        color: #8a8f8d;
    }

    .review-comment-form__text:focus {
        outline: none;
        border-bottom-color: #008148;
        box-shadow: 0 1px 0 0 #008148;
    }

    .review-comment-form__foot {
        display: none;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        margin-top: 7px;
    }

    .review-comment-composer.is-active .review-comment-form__foot,
    .review-comment-form--reply .review-comment-form__foot {
        display: flex;
    }

    .review-comment-form__error {
        margin-right: auto;
        color: #b02a2a;
        font-size: clamp(11.5px, 0.28vw + 8.6px, 13.5px);
        line-height: 1.3;
    }

    .review-comment-form__submit {
        min-height: 32px;
        padding: 6px 14px;
        border: 0;
        border-radius: 999px;
        background: #008148;
        color: #ffffff;
        font-family: inherit;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .review-comment-form__submit:hover {
        background: #006a3b;
    }

    .review-comment-form__submit:active {
        transform: scale(0.98);
    }

    .review-comment-form__submit:disabled {
        opacity: 0.6;
        cursor: wait;
    }

    .review-comment-form__submit:focus-visible,
    .review-comment-form__cancel:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .review-comment-form__cancel {
        padding: 6px 10px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: #68686b;
        font-family: inherit;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 500;
        line-height: 1.2;
        cursor: pointer;
    }

    .review-comment-form__cancel:hover {
        background: #eef2f0;
        color: #333334;
    }

    .review-photos {
        margin-top: 14px;
    }

    .review-photos-label {
        margin-bottom: 8px;
        color: #8a8f8d;
        font-size: clamp(11.5px, 0.28vw + 8.6px, 14px);
        font-weight: 500;
        line-height: 1.3;
    }

    .review-photos-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .review-photo {
        display: block;
        width: 56px;
        height: 56px;
        padding: 4px;
        border: 1px solid #e6ebe8;
        border-radius: 10px;
        background: #f4f5f4;
        overflow: hidden;
        box-sizing: border-box;
        cursor: zoom-in;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .review-photo:hover {
        border-color: #14955C;
        box-shadow: 0 0 0 1px #14955C;
        transform: translateY(-1px);
    }

    .review-photo:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .review-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .reviews-rating-panel {
        grid-column: 3;
        grid-row: 2;
        min-width: 0;
        padding: 18px 0 0 28px;
    }

    .reviews-rating-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .reviews-rating-score {
        color: #333334;
        font-size: clamp(20px, 0.67vw + 13.1px, 26px);
        font-weight: 700;
        line-height: 1.2;
    }

    .reviews-rating-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        flex-shrink: 0;
    }

    .reviews-rating-stars img {
        display: block;
        width: clamp(16px, 0.25vw + 12.5px, 19px);
        height: clamp(16px, 0.25vw + 12.5px, 19px);
    }

    .reviews-rating-subtitle {
        margin: 6px 0 0;
        color: #8a8f8d;
        font-size: clamp(12px, 0.26vw + 8.9px, 14.5px);
        line-height: 1.45;
    }

    .reviews-rating-bars {
        display: grid;
        gap: 7px;
        margin-top: 16px;
    }

    .reviews-rating-row {
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr);
        align-items: center;
        gap: 10px;
    }

    .reviews-rating-label {
        color: #5d6461;
        font-size: clamp(11.5px, 0.28vw + 8.6px, 14px);
        line-height: 1.2;
        white-space: nowrap;
    }

    .reviews-rating-track {
        display: block;
        height: 5px;
        border-radius: 99px;
        background: #e6e8e7;
        overflow: hidden;
    }

    .reviews-rating-fill {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: #F0AC2F;
    }

    .reviews-rating-note {
        max-width: 300px;
        margin: 14px 0 0;
        color: #6e7572;
        font-size: clamp(11.5px, 0.28vw + 8.6px, 14px);
        line-height: 1.5;
    }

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

        .review-comments__scroll {
            max-height: 300px;
            margin-right: 0;
            padding-right: 0;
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
            margin-top: 16px;
            padding-top: 16px;
        }

        .product-review-head {
            flex-wrap: wrap;
            gap: 5px 7px;
        }

        .product-review-avatar {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }

        .product-review-date {
            font-size: 11px;
        }

        .product-review-stars {
            gap: 1px;
        }

        .product-review-stars img {
            width: 12px;
            height: 12px;
        }

        .product-review-text {
            font-size: 13px;
            line-height: 1.5;
        }

        .review-photo {
            width: 50px;
            height: 50px;
        }

        .reviews-rating-score {
            font-size: 18px;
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

        .review-comment-composer__avatar {
            width: 28px;
            height: 28px;
        }

        .review-comment-composer__avatar svg {
            width: 16px;
            height: 16px;
        }

        .review-comment-form__text {
            font-size: 13px;
        }

        .review-comment__replies {
            margin-left: 20px;
            padding-left: 10px;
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

        function redirectToLogin() {
            window.location.href = loginUrl;
        }

        function commentsWord(number) {
            let n = Math.abs(number) % 100;
            if (n >= 11 && n <= 14) return 'комментариев';
            n %= 10;
            if (n === 1) return 'комментарий';
            if (n >= 2 && n <= 4) return 'комментария';
            return 'комментариев';
        }

        function createElement(tag, className, text) {
            const element = document.createElement(tag);
            if (className) element.className = className;
            if (text !== undefined && text !== null) element.textContent = text;
            return element;
        }

        function commentsUrl(reviewIndex, page) {
            const base = '/reviews/' + productId + '/' + reviewIndex + '/comments';
            return page ? base + '?page=' + page : base;
        }

        function extractError(data) {
            if (!data) return '';
            if (data.errors) {
                const firstKey = Object.keys(data.errors)[0];
                if (firstKey) {
                    const value = data.errors[firstKey];
                    if (Array.isArray(value) && value.length) return String(value[0]);
                    if (typeof value === 'string') return value;
                }
            }
            if (typeof data.message === 'string' && data.message) return data.message;
            return '';
        }

        function autoResizeTextarea(textarea) {
            if (!textarea) return;
            textarea.style.height = 'auto';
            const nextHeight = Math.min(Math.max(textarea.scrollHeight, 34), 140);
            textarea.style.height = nextHeight + 'px';
        }

        const USER_ICON_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.2 3.1-5.2 7-5.2s7 2 7 5.2"/></svg>';

        function createCommentElement(comment) {
            const item = createElement('div', 'review-comment');
            item.dataset.commentId = String(comment.id);

            const main = createElement('div', 'review-comment__main');
            const author = (comment.author || 'Покупатель').trim() || 'Покупатель';
            const avatar = createElement('span', 'review-comment__avatar', comment.initial || author.slice(0, 1).toUpperCase());
            const body = createElement('div', 'review-comment__body');

            const head = createElement('div', 'review-comment__head');
            head.appendChild(createElement('span', 'review-comment__author', author));
            if (comment.date) {
                head.appendChild(createElement('span', 'review-comment__date', comment.date));
            }

            const text = createElement('p', 'review-comment__text', comment.text || '');
            const replyButton = createElement('button', 'review-comment__reply-btn', 'Ответить');
            replyButton.type = 'button';
            replyButton.dataset.commentReply = String(comment.id);

            body.append(head, text, replyButton);
            main.append(avatar, body);

            const repliesWrap = createElement('div', 'review-comment__replies');
            (comment.replies || []).forEach(reply => {
                repliesWrap.appendChild(createCommentElement(reply));
            });
            repliesWrap.hidden = repliesWrap.children.length === 0;

            item.append(main, repliesWrap);
            return item;
        }

        document.querySelectorAll('[data-review-item]').forEach(function (article) {
            const reviewIndex = parseInt(article.dataset.reviewIndex || '0', 10) || 0;
            const toggle = article.querySelector('[data-review-comments-toggle]');
            const replyTrigger = article.querySelector('[data-review-reply-trigger]');
            const panel = article.querySelector('[data-review-comments]');
            const scrollBox = article.querySelector('[data-review-comments-scroll]');
            const list = article.querySelector('[data-review-comments-list]');
            const status = article.querySelector('[data-review-comments-status]');
            const form = article.querySelector('[data-review-comment-form]');
            const composer = article.querySelector('[data-review-composer]');

            if (!toggle || !panel || !scrollBox || !list || !status) {
                return;
            }

            const countEls = article.querySelectorAll('[data-review-comments-count]');
            const wordEls = article.querySelectorAll('[data-review-comments-word]');
            const labelEls = article.querySelectorAll('[data-review-comments-label]');
            const headCountEl = article.querySelector('[data-review-comments-head-count]');

            let isOpen = false;
            let loaded = false;
            let loading = false;
            let page = 0;
            let hasMore = false;
            let total = parseInt(article.dataset.commentCount || '0', 10) || 0;
            let activeReplyBox = null;

            function updateCount(nextTotal) {
                total = Math.max(0, parseInt(nextTotal, 10) || 0);
                const hasComments = total > 0;
                article.dataset.commentCount = String(total);
                countEls.forEach(el => {
                    el.textContent = hasComments ? String(total) : '';
                    el.hidden = !hasComments;
                });
                wordEls.forEach(el => {
                    el.textContent = hasComments ? commentsWord(total) : '';
                    el.hidden = !hasComments;
                });
                labelEls.forEach(el => { el.hidden = hasComments; });
                if (headCountEl) {
                    headCountEl.textContent = hasComments ? '(' + total + ')' : '';
                    headCountEl.hidden = !hasComments;
                }
            }

            function setStatus(message, isError) {
                status.textContent = message || '';
                status.hidden = !message;
                status.classList.toggle('is-error', !!isError);
            }

            function loadPage(nextPage) {
                if (loading || !productId) return;
                if (nextPage > 1 && !hasMore) return;

                loading = true;
                setStatus('Загрузка комментариев...', false);

                if (nextPage === 1) {
                    list.innerHTML = '';
                }

                let needMore = false;

                fetch(commentsUrl(reviewIndex, nextPage), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('load_failed');
                        return response.json();
                    })
                    .then(data => {
                        loaded = true;
                        page = parseInt(data.page || nextPage, 10) || nextPage;
                        hasMore = !!data.has_more;
                        if (typeof data.total === 'number') {
                            updateCount(data.total);
                        }

                        const comments = Array.isArray(data.comments) ? data.comments : [];
                        comments.forEach(comment => {
                            if (list.querySelector('.review-comment[data-comment-id="' + comment.id + '"]')) {
                                return;
                            }
                            list.appendChild(createCommentElement(comment));
                        });

                        setStatus('', false);

                        if (hasMore && scrollBox.scrollHeight <= scrollBox.clientHeight + 4) {
                            needMore = true;
                        }
                    })
                    .catch(() => {
                        setStatus('Не удалось загрузить комментарии. Попробуйте обновить страницу.', true);
                    })
                    .finally(() => {
                        loading = false;
                        if (needMore && isOpen) {
                            loadPage(page + 1);
                        }
                    });
            }

            function openPanel(focusForm) {
                if (!isOpen) {
                    isOpen = true;
                    panel.hidden = false;
                    toggle.setAttribute('aria-expanded', 'true');
                    if (!loaded) {
                        loadPage(1);
                    }
                    window.requestAnimationFrame(() => {
                        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    });
                }

                if (focusForm && isAuthorized && form) {
                    composer?.classList.add('is-active');
                    const rootTextInput = form.querySelector('textarea[name="text"]');
                    window.setTimeout(() => {
                        rootTextInput?.focus({ preventScroll: true });
                    }, 40);
                }
            }

            function closePanel() {
                isOpen = false;
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                composer?.classList.remove('is-active');
                if (activeReplyBox) {
                    activeReplyBox.remove();
                    activeReplyBox = null;
                }
            }

            function showFormError(formEl, message) {
                const errorEl = formEl.querySelector('[data-review-comment-error]');
                if (!errorEl) return;
                errorEl.textContent = message || '';
                errorEl.hidden = !message;
            }

            function buildReplyBox(parentId) {
                const box = createElement('div', 'review-comment-composer review-comment-composer--reply is-active');
                box.dataset.reviewReplyBox = '';

                const avatar = createElement('span', 'review-comment-composer__avatar');
                avatar.setAttribute('aria-hidden', 'true');
                avatar.innerHTML = USER_ICON_SVG;

                const replyForm = document.createElement('form');
                replyForm.className = 'review-comment-form review-comment-form--reply';
                replyForm.dataset.reviewReplyForm = '';
                replyForm.dataset.parentId = String(parentId);
                replyForm.noValidate = true;

                const textInput = document.createElement('textarea');
                textInput.className = 'review-comment-form__text';
                textInput.name = 'text';
                textInput.rows = 1;
                textInput.maxLength = 1000;
                textInput.placeholder = 'Ответить...';
                textInput.setAttribute('aria-label', 'Текст ответа');

                const foot = createElement('div', 'review-comment-form__foot');
                const errorEl = createElement('span', 'review-comment-form__error');
                errorEl.dataset.reviewCommentError = '';
                errorEl.hidden = true;

                const cancelButton = createElement('button', 'review-comment-form__cancel', 'Отмена');
                cancelButton.type = 'button';

                const submitButton = createElement('button', 'review-comment-form__submit', 'Ответить');
                submitButton.type = 'submit';

                foot.append(errorEl, cancelButton, submitButton);
                replyForm.append(textInput, foot);
                box.append(avatar, replyForm);

                cancelButton.addEventListener('click', function () {
                    if (activeReplyBox === box) activeReplyBox = null;
                    box.remove();
                });

                textInput.addEventListener('input', function () {
                    autoResizeTextarea(textInput);
                });

                return box;
            }

            function openReplyForm(commentElement, commentId) {
                if (activeReplyBox) {
                    activeReplyBox.remove();
                    activeReplyBox = null;
                }

                const box = buildReplyBox(commentId);
                const repliesWrap = commentElement.querySelector(':scope > .review-comment__replies');
                if (repliesWrap) {
                    commentElement.insertBefore(box, repliesWrap);
                } else {
                    commentElement.appendChild(box);
                }
                activeReplyBox = box;

                const textInput = box.querySelector('textarea[name="text"]');
                box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                window.setTimeout(() => {
                    textInput?.focus({ preventScroll: true });
                }, 30);
            }

            function submitComment(formEl, parentId) {
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }

                const textInput = formEl.querySelector('textarea[name="text"]');
                const submitButton = formEl.querySelector('button[type="submit"]');
                if (!textInput || !submitButton || submitButton.disabled) return;

                const text = textInput.value.trim();
                if (!text) {
                    showFormError(formEl, 'Напишите текст комментария.');
                    textInput.focus();
                    return;
                }
                if (text.length > 1000) {
                    showFormError(formEl, 'Комментарий не должен превышать 1000 символов.');
                    textInput.focus();
                    return;
                }

                showFormError(formEl, '');
                const originalLabel = submitButton.textContent;
                submitButton.disabled = true;
                submitButton.textContent = 'Отправляем...';

                fetch(commentsUrl(reviewIndex), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        text: text,
                        parent_id: parentId
                    })
                })
                    .then(async response => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        if (!response.ok) {
                            const message = extractError(data) || 'Не удалось отправить комментарий. Попробуйте ещё раз.';
                            const error = new Error(message);
                            error.userMessage = message;
                            if (response.status === 401) {
                                error.redirect = (data && data.redirect) || loginUrl;
                            }
                            throw error;
                        }
                        return data;
                    })
                    .then(data => {
                        if (typeof data.total === 'number') {
                            updateCount(data.total);
                        }
                        if (!data.comment) return;

                        const commentElement = createCommentElement({ ...data.comment, replies: [] });

                        if (parentId) {
                            const parentElement = list.querySelector('.review-comment[data-comment-id="' + parentId + '"]');
                            if (parentElement) {
                                let repliesWrap = parentElement.querySelector(':scope > .review-comment__replies');
                                if (!repliesWrap) {
                                    repliesWrap = createElement('div', 'review-comment__replies');
                                    parentElement.appendChild(repliesWrap);
                                }
                                repliesWrap.hidden = false;
                                repliesWrap.appendChild(commentElement);
                                commentElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            } else {
                                list.prepend(commentElement);
                            }

                            const replyBox = formEl.closest('[data-review-reply-box]');
                            if (replyBox) {
                                if (activeReplyBox === replyBox) activeReplyBox = null;
                                replyBox.remove();
                            } else {
                                formEl.remove();
                            }
                        } else {
                            list.prepend(commentElement);
                            textInput.value = '';
                            textInput.style.height = '';
                            showFormError(formEl, '');
                            composer?.classList.remove('is-active');
                            scrollBox.scrollTop = 0;
                            loaded = true;
                        }
                    })
                    .catch(error => {
                        if (error && error.redirect) {
                            window.location.href = error.redirect;
                            return;
                        }
                        showFormError(
                            formEl,
                            error && error.userMessage
                                ? error.userMessage
                                : 'Не удалось отправить комментарий. Попробуйте ещё раз.'
                        );
                    })
                    .finally(() => {
                        submitButton.disabled = false;
                        submitButton.textContent = originalLabel;
                    });
            }

            updateCount(total);

            const voteButtons = Array.from(article.querySelectorAll('[data-review-vote]'));
            let votePending = false;

            voteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    if (votePending) return;
                    if (!isAuthorized) {
                        redirectToLogin();
                        return;
                    }

                    const desiredVote = parseInt(this.dataset.reviewVote || '0', 10) || 0;
                    if (!desiredVote || !productId) return;

                    votePending = true;
                    voteButtons.forEach(btn => {
                        btn.disabled = true;
                        btn.classList.add('is-loading');
                    });

                    fetch('/reviews/' + productId + '/' + reviewIndex + '/vote', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ vote: desiredVote })
                    })
                        .then(async response => {
                            let data = null;
                            try {
                                data = await response.json();
                            } catch (error) {
                                data = null;
                            }
                            if (!response.ok) {
                                const message = extractError(data) || 'Не удалось сохранить оценку. Попробуйте ещё раз.';
                                const err = new Error(message);
                                err.userMessage = message;
                                if (response.status === 401) {
                                    err.redirect = (data && data.redirect) || loginUrl;
                                }
                                throw err;
                            }
                            return data || {};
                        })
                        .then(data => {
                            const likeButton = article.querySelector('[data-review-vote="1"]');
                            const dislikeButton = article.querySelector('[data-review-vote="-1"]');
                            const likeCount = article.querySelector('[data-review-like-count]');
                            const dislikeCount = article.querySelector('[data-review-dislike-count]');
                            const userVote = parseInt(data.user_vote, 10) || 0;

                            if (likeCount && typeof data.likes === 'number') {
                                likeCount.textContent = String(data.likes);
                            }
                            if (dislikeCount && typeof data.dislikes === 'number') {
                                dislikeCount.textContent = String(data.dislikes);
                            }

                            [likeButton, dislikeButton].forEach(btn => {
                                if (!btn) return;
                                const value = parseInt(btn.dataset.reviewVote || '0', 10) || 0;
                                const active = value === userVote;
                                btn.classList.toggle('is-active', active);
                                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                                const icon = btn.querySelector('[data-vote-icon]');
                                if (icon) {
                                    const isLike = value === 1;
                                    icon.src = active
                                        ? (isLike ? '/icon/like-active.svg' : '/icon/dislike-active.svg')
                                        : (isLike ? '/icon/like.svg' : '/icon/dislike.svg');
                                }
                            });
                        })
                        .catch(error => {
                            if (error && error.redirect) {
                                window.location.href = error.redirect;
                                return;
                            }
                            const likeButton = article.querySelector('[data-review-vote="1"]');
                            if (likeButton && error && error.userMessage) {
                                likeButton.title = error.userMessage;
                            }
                        })
                        .finally(() => {
                            votePending = false;
                            voteButtons.forEach(btn => {
                                btn.disabled = false;
                                btn.classList.remove('is-loading');
                            });
                        });
                });
            });

            if (form) {
                const rootTextInput = form.querySelector('textarea[name="text"]');
                const rootCancel = form.querySelector('[data-review-comment-cancel]');

                const activateComposer = () => {
                    composer?.classList.add('is-active');
                };

                rootTextInput?.addEventListener('focus', activateComposer);
                rootTextInput?.addEventListener('input', function () {
                    activateComposer();
                    autoResizeTextarea(rootTextInput);
                });
                form.addEventListener('focusin', activateComposer);
                rootTextInput?.addEventListener('blur', function () {
                    window.setTimeout(function () {
                        if (
                            document.activeElement !== rootTextInput &&
                            !form.contains(document.activeElement) &&
                            !rootTextInput.value.trim()
                        ) {
                            composer?.classList.remove('is-active');
                        }
                    }, 0);
                });

                rootCancel?.addEventListener('click', function () {
                    if (!rootTextInput) return;
                    rootTextInput.value = '';
                    rootTextInput.style.height = '';
                    showFormError(form, '');
                    composer?.classList.remove('is-active');
                    rootTextInput.blur();
                });

                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    submitComment(form, null);
                });
            }

            toggle.addEventListener('click', function () {
                if (isOpen) {
                    closePanel();
                } else {
                    openPanel(false);
                }
            });

            replyTrigger?.addEventListener('click', function () {
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }
                openPanel(true);
            });

            scrollBox.addEventListener('scroll', function () {
                if (!isOpen || loading || !hasMore) return;
                if (scrollBox.scrollTop + scrollBox.clientHeight >= scrollBox.scrollHeight - 60) {
                    loadPage(page + 1);
                }
            }, { passive: true });

            list.addEventListener('click', function (event) {
                const replyButton = event.target.closest('[data-comment-reply]');
                if (!replyButton) return;
                event.preventDefault();

                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }

                const commentElement = replyButton.closest('.review-comment');
                if (!commentElement) return;
                openReplyForm(commentElement, replyButton.dataset.commentReply);
            });

            list.addEventListener('submit', function (event) {
                const replyForm = event.target.closest('[data-review-reply-form]');
                if (!replyForm) return;
                event.preventDefault();
                const parentId = parseInt(replyForm.dataset.parentId || '0', 10) || 0;
                if (!parentId) return;
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }
                submitComment(replyForm, parentId);
            });
        });
    });
</script>
