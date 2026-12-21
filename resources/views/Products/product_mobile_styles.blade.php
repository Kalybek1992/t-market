<style>
    /* Мобильная страница товара — шаблон A «Единый поток» */
    .pm-anchor-nav,
    .pm-sections-wrap,
    .pm-delivery-section,
    .pm-buybar {
        display: none;
    }

    @media (max-width: 1024px) {
        /* Порядок секций: товар → описание/характеристики → отзывы → доставка → похожие */
        body > .container.mt-4 > .row:has(> .product) {
            display: flex;
            flex-direction: column;
            padding-bottom: 176px;
        }
        body > .container.mt-4 > .row:has(> .product) > .product-top { order: 1; }
        body > .container.mt-4 > .row:has(> .product) > .product { order: 2; }
        body > .container.mt-4 > .row:has(> .product) > .pm-anchor-nav { order: 3; }
        body > .container.mt-4 > .row:has(> .product) > .pm-sections-wrap { order: 4; }
        body > .container.mt-4 > .row:has(> .product) > #reviews-and-description-section { order: 5; }
        body > .container.mt-4 > .row:has(> .product) > .pm-delivery-section { order: 6; }
        body > .container.mt-4 > .row:has(> .product) > .container.py-3 { order: 7; }

        .product-mobile {
            padding-bottom: 0 !important;
        }

        /* На мобильной карточке товара чат не перекрывает контент и CTA */
        body:has(.product-mobile) .chat-assistant {
            display: none !important;
        }

        /* Галерея */
        .product-mobile .pm-gallery {
            margin: 0;
        }
        .product-mobile .gallery-main {
            margin-top: 0 !important;
            aspect-ratio: 1 / 1;
            height: auto;
            overflow: visible;
            border: 1px solid #e6ede9;
            border-radius: 22px;
            background: #fff;
            touch-action: pan-y;
            -webkit-user-select: none;
            user-select: none;
        }
        .product-mobile .gallery-main > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 21px;
        }
        .product-mobile .gallery-main > img[hidden],
        .product-mobile .gallery-video[hidden] {
            display: none !important;
        }
        .product-mobile .gallery-video {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 21px;
            background: #0f1512;
        }
        .product-mobile .tm-video-controls {
            border-radius: 21px;
            overflow: hidden;
        }
        .product-mobile .gallery-main.is-video .gallery-zoom,
        .product-mobile .gallery-main.is-video .pm-image-rating {
            display: none;
        }
        .pm-image-rating {
            position: absolute;
            bottom: -5px;
            left: 12px;
            z-index: 4;
            width: 53px;
            height: 23px;
            padding: 2px 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border: 1px solid #cfd8dc;
            border-bottom: 0;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            background: #ffffff;
            color: rgba(240, 172, 47, 1);
            font-size: 14px;
            font-weight: 500;
            line-height: 1;
            text-decoration: none;
            box-sizing: border-box;
        }
        .product-mobile .gallery-main .pm-image-rating img {
            display: block;
            flex: 0 0 14px;
            width: 14px;
            height: 14px;
            max-width: 14px;
            max-height: 14px;
            object-fit: contain;
        }
        .pm-image-rating:focus-visible {
            outline: 2px solid #008148;
            outline-offset: 2px;
        }
        .product-mobile .gallery-thumb--video .gallery-thumb__play svg {
            width: 26px;
            height: 26px;
            padding: 6px;
        }
        .product-mobile .tm-video-big-play {
            width: 58px;
            height: 58px;
        }
        .product-mobile .tm-video-big-play svg {
            width: 24px;
            height: 24px;
        }
        .product-mobile .tm-video-bar {
            gap: 6px;
            padding: 22px 8px 8px;
        }
        .product-mobile .tm-video-btn {
            width: 32px;
            height: 32px;
        }
        .product-mobile .tm-video-btn svg {
            width: 17px;
            height: 17px;
        }
        .product-mobile .tm-video-time {
            min-width: 66px;
            font-size: 10px;
        }
        .pm-gallery-counter {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 3;
            padding: 5px 10px;
            border-radius: 99px;
            background: rgba(22, 33, 28, 0.62);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
            font-variant-numeric: tabular-nums;
        }
        .pm-heart-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 4;
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 8px 22px -10px rgba(0, 0, 0, 0.35);
            cursor: pointer;
            transition: transform 0.18s ease, background-color 0.18s ease;
        }
        .pm-heart-btn:active {
            transform: scale(0.94);
        }
        .product-mobile .gallery-main .pm-heart-btn img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }
        .pm-heart-btn.active {
            border-color: #14955C;
            background: #eef7f2;
        }
        .product-mobile .gallery-zoom {
            right: 12px;
            bottom: 12px;
            width: 40px;
            height: 40px;
        }
        .product-mobile .gallery-thumbs-shell {
            margin: 10px 0 0;
        }
        .product-mobile .gallery-thumbs {
            display: flex;
            gap: 8px;
            width: 100%;
            margin: 0;
            padding: 0 0 2px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .product-mobile .gallery-thumbs::-webkit-scrollbar {
            display: none;
        }
        .product-mobile .gallery-thumbs-arrow {
            width: 28px;
            height: 28px;
            margin-top: -14px;
        }
        .product-mobile .gallery-thumbs-arrow--prev {
            left: 0;
        }
        .product-mobile .gallery-thumbs-arrow--next {
            right: 0;
        }
        .product-mobile .gallery-thumb {
            flex: 0 0 58px;
            width: 58px;
            height: 58px;
            aspect-ratio: auto;
            margin: 0;
            overflow: hidden;
            border: 2px solid transparent;
            border-radius: 14px;
            opacity: 0.72;
            box-sizing: border-box;
        }
        .product-mobile .gallery-thumb.active {
            border-color: #008148;
            opacity: 1;
            box-shadow: none;
        }
        .product-mobile .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Карточка товара */
        .product-mobile .pm-card {
            margin-top: 12px;
            padding: 16px;
            border: 1px solid #e6ede9;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 28px -24px rgba(18, 58, 40, 0.35);
        }
        .product-mobile .pm-title {
            margin: 0;
            color: #16211c;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.22;
            letter-spacing: -0.02em;
            text-wrap: balance;
        }
        .pm-meta-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 12px;
            margin-top: 8px;
            color: #69776f;
            font-size: 12px;
        }
        .pm-rating-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #16211c;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .pm-star {
            color: #f0ac2f;
        }
        .pm-rating-count {
            color: #69776f;
            font-weight: 500;
        }
        .pm-price-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-top: 14px;
        }
        .pm-price {
            color: #16211c;
            font-size: clamp(21px, 2.2vw + 12px, 27px);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
        }
        .pm-price-note {
            margin-top: 6px;
            color: #69776f;
            font-size: 12px;
            line-height: 1.4;
        }
        .pm-stock {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            color: #006b3c;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .pm-stock.is-out {
            color: #b42318;
        }
        .pm-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #008148;
            flex-shrink: 0;
        }
        .pm-stock.is-out .pm-dot,
        .pm-buybar__price .is-out .pm-dot {
            background: #b42318;
        }

        .pm-option-group {
            display: grid;
            gap: 12px;
            margin-top: 14px;
        }
        .pm-option-group--specs {
            margin-top: 0;
            margin-bottom: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid #edf3ef;
        }
        .pm-option-group--specs:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: 0;
        }
        .pm-option-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            color: #16211c;
            font-size: 12.5px;
            font-weight: 600;
        }
        .pm-option-value {
            color: #69776f;
            font-size: 12px;
            font-weight: 500;
        }
        .pm-variant-current {
            color: #16211c;
            font-weight: 600;
        }
        .pm-variant-current.is-empty::after {
            content: 'выберите значение';
            color: #8a8a8a;
            font-weight: 500;
        }
        .pm-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pm-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #e1e9e4;
            border-radius: 12px;
            background: #fff;
            color: #16211c;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            transition: border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
        }
        .pm-chip:active {
            transform: scale(0.97);
        }
        .pm-chip.active,
        .pm-chip.is-active {
            border-color: #008148;
            background: #008148;
            color: #fff;
        }
        .pm-chip.is-missing {
            border-color: #c0392b;
            box-shadow: 0 0 0 2px rgba(192, 57, 43, 0.12);
        }

        .pm-buy-row {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 6px;
            margin-top: 14px;
        }
        .pm-qty {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            height: 46px;
            overflow: hidden;
            border: 1px solid #e1e9e4;
            border-radius: 14px;
            background: #fff;
        }
        .pm-qty-btn {
            display: grid;
            place-items: center;
            width: 34px;
            height: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            color: #16211c;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }
        .pm-qty-btn:active {
            background: #eef7f2;
        }
        .pm-qty output {
            min-width: 24px;
            text-align: center;
            color: #16211c;
            font-size: 15px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }
        .pm-btn-secondary,
        .pm-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 46px;
            border-radius: 14px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
        }
        .pm-btn-secondary {
            flex: 0 0 auto;
            min-width: 0;
            padding: 0 10px;
            border: 1px solid #008148;
            background: #fff;
            color: #008148;
        }
        .pm-btn-secondary.is-in-cart {
            border-color: #008148;
            background: #008148;
            color: #fff;
        }
        .pm-btn-secondary.is-in-cart:hover {
            border-color: #006b3c;
            background: #006b3c;
        }
        .pm-btn-secondary img {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            object-fit: contain;
        }
        .pm-btn-primary {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 220px;
            padding: 0 12px;
            border: 1px solid #008148;
            background: #008148;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }
        .pm-buy-row.is-compact .pm-btn-secondary {
            flex: 0 0 46px;
            width: 46px;
            min-width: 46px;
            padding: 0;
            gap: 0;
        }
        .pm-buy-row.is-compact .pm-btn-secondary [data-cart-label] {
            display: none;
        }
        .pm-btn-secondary:active,
        .pm-btn-primary:active {
            transform: scale(0.96);
        }
        .pm-seller-line {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #edf3ef;
            color: #69776f;
            font-size: 12.5px;
            line-height: 1.4;
        }
        .pm-seller-line svg {
            flex-shrink: 0;
            color: #69776f;
        }
        .pm-seller-line a {
            color: #006b3c;
            font-weight: 700;
            text-decoration: none;
        }

        /* Секции: описание, характеристики, доставка */
        .pm-sections-wrap {
            display: block;
            width: 100%;
            padding: 0 12px;
            box-sizing: border-box;
        }
        .pm-sections-wrap .pm-section {
            margin: 12px 0 0;
        }
        .product-mobile .pm-section,
        .pm-delivery-section {
            padding: 16px;
            border: 1px solid #e6ede9;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 28px -24px rgba(18, 58, 40, 0.35);
        }
        .product-mobile .pm-section {
            margin: 12px 0 0;
        }
        .pm-section__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .pm-section__title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: #16211c;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }
        .pm-section__icon {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eef7f2;
            color: #006b3c;
        }
        .pm-desc {
            margin: 0;
            color: #33423b;
            font-size: 14px;
            line-height: 1.6;
        }
        .pm-muted {
            margin: 0;
            color: #69776f;
            font-size: 13px;
        }
        .pm-specs {
            display: grid;
            gap: 0;
        }
        .pm-spec {
            display: flex;
            align-items: baseline;
            gap: 8px;
            padding: 9px 0;
            color: #33423b;
            font-size: 13.5px;
            line-height: 1.4;
        }
        .pm-spec + .pm-spec {
            border-top: 1px solid #edf3ef;
        }
        .pm-spec__k {
            color: #69776f;
            white-space: nowrap;
        }
        .pm-spec__dots {
            flex: 1;
            min-width: 14px;
            height: 5px;
            align-self: flex-end;
            margin-bottom: 3px;
            background-image: radial-gradient(circle, #b7c6be 1.5px, transparent 1.6px);
            background-size: 7px 5px;
            background-repeat: repeat-x;
            background-position: left bottom;
        }
        .pm-spec__v {
            color: #16211c;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* Якорная навигация */
        .pm-anchor-nav {
            display: flex;
            gap: 8px;
            margin: 0;
            padding: 8px 12px 10px;
            overflow-x: auto;
            background: #fff;
            box-shadow: 0 10px 16px -16px rgba(18, 58, 40, 0.22);
            scrollbar-width: none;
            position: sticky;
            top: 62px;
            z-index: 2000;
        }
        .pm-anchor-nav::-webkit-scrollbar {
            display: none;
        }
        .pm-anchor-nav a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex: 0 0 auto;
            height: 38px;
            padding: 0 14px;
            border: 1px solid #e1e9e4;
            border-radius: 99px;
            background: #fff;
            color: #16211c;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .pm-anchor-nav a.is-active {
            border-color: #16211c;
            background: #16211c;
            color: #fff;
        }
        .pm-anchor-nav small {
            color: #69776f;
            font-size: 11.5px;
            font-weight: 600;
        }
        .pm-anchor-nav a.is-active small {
            color: rgba(255, 255, 255, 0.72);
        }

        #pm-about,
        #pm-specs,
        #pm-delivery,
        #reviews-and-description-section {
            scroll-margin-top: 130px;
        }

        /* Отзывы: без вкладок и дублей, рейтинг сверху, отзывы ниже */
        #reviews-and-description-section.product-content.page-shell {
            padding: 12px 12px 0 !important;
        }
        #reviews-and-description-section .reviews-layout {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 16px;
            border: 1px solid #e6ede9;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 28px -24px rgba(18, 58, 40, 0.35);
        }
        #reviews-and-description-section .reviews-tabs-row,
        #reviews-and-description-section .reviews-divider {
            display: none !important;
        }
        #reviews-and-description-section .product-tab-panel[data-product-panel="description"] {
            display: none !important;
        }
        #reviews-and-description-section .reviews-rating-panel {
            order: 1;
            margin: 0;
            padding: 0 0 14px;
            border: 0;
            border-bottom: 1px solid #edf3ef;
        }
        #reviews-and-description-section .reviews-main {
            order: 2;
            padding: 14px 0 0;
        }
        #reviews-and-description-section .reviews-list-header {
            margin-bottom: 12px;
            color: #16211c;
            font-size: 17px;
            font-weight: 700;
        }
        #reviews-and-description-section .reviews-list-header__icon {
            width: 18px;
        }
        #reviews-and-description-section .reviews-rating-note {
            max-width: none;
        }

        /* Доставка и магазин (прямой потомок .row) */
        .pm-delivery-section {
            display: block;
            width: auto;
            max-width: calc(100% - 24px);
            margin: 12px 12px 0;
        }
        .pm-info-list {
            display: grid;
            gap: 10px;
            margin: 0;
        }
        .pm-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #33423b;
            font-size: 13px;
            line-height: 1.45;
        }
        .pm-info-item__icon {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eef7f2;
            color: #006b3c;
        }
        .pm-info-item b {
            display: block;
            color: #16211c;
            font-weight: 600;
        }
        .pm-info-item small {
            display: block;
            margin-top: 2px;
            color: #69776f;
            font-size: 11.5px;
            line-height: 1.4;
        }
        .pm-shop-card {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
            padding: 12px;
            border-radius: 14px;
            background: #eef7f2;
            text-decoration: none;
        }
        .pm-shop-card__logo {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff;
            color: #006b3c;
        }
        .pm-shop-card__name {
            display: block;
            color: #16211c;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
        }
        .pm-shop-card__meta {
            display: block;
            margin-top: 2px;
            color: #69776f;
            font-size: 11.5px;
            line-height: 1.35;
        }
        .pm-shop-card__arrow {
            margin-left: auto;
            color: #006b3c;
        }

        /* Нижняя панель покупки (появляется после прокрутки мимо встроенной кнопки) */
        .pm-buybar {
            position: fixed;
            left: 50%;
            bottom: calc(64px + env(safe-area-inset-bottom, 0px));
            z-index: 9997;
            display: flex;
            align-items: center;
            gap: 10px;
            width: calc(100% - 24px);
            max-width: 420px;
            padding: 10px 12px;
            border: 1px solid #e6ede9;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 38px -18px rgba(9, 46, 28, 0.4);
            box-sizing: border-box;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(-50%, 14px);
            transition: opacity 0.24s cubic-bezier(0.32, 0.72, 0, 1), transform 0.24s cubic-bezier(0.32, 0.72, 0, 1), visibility 0.24s;
        }
        .pm-buybar.is-visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }
        .pm-buybar__price {
            flex: 1;
            min-width: 0;
        }
        .pm-buybar__price strong {
            display: block;
            color: #16211c;
            font-size: 19px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .pm-buybar__price span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 3px;
            color: #006b3c;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
        }
        .pm-buybar__price span.is-out {
            color: #b42318;
        }
        .pm-buybar__cart {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            padding: 0;
            border: 1px solid #008148;
            border-radius: 14px;
            background: #fff;
            cursor: pointer;
        }
        .pm-buybar__cart img {
            width: 21px;
            height: 21px;
            object-fit: contain;
        }
        .pm-buybar__cart.is-in-cart {
            border-color: #008148;
            background: #008148;
        }
        .pm-buybar__buy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 46px;
            padding: 0 18px;
            border: 1px solid #008148;
            border-radius: 14px;
            background: #008148;
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.18s ease;
        }
        .pm-buybar__buy:active,
        .pm-buybar__cart:active {
            transform: scale(0.96);
        }
    }
</style>
