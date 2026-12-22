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
    @if(!empty($showPhotos) && count($detailImages) > 0)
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
                        <img src="{{ $photo }}" alt="{{ $product->name }}" width="96" height="96" loading="lazy">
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
