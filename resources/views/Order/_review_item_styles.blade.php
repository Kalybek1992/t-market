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

    @media (max-width: 900px) {
        .review-comments__scroll {
            max-height: 300px;
            margin-right: 0;
            padding-right: 0;
        }
    }

    @media (max-width: 600px) {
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
