@extends('main')

@section('title', $shop->shop_name . ' — магазин на T-MARKET Кыргызстан')
@section('meta_description', 'Товары магазина ' . $shop->shop_name . ' на T-MARKET. Доставка по всем регионам Кыргызстана, оплата после обработки заказа.')
@section('canonical', url('/shops/' . $shop->id))

@php
    $sortOptions = $sortOptions ?? [
        'popular' => 'Сначала популярные',
        'new' => 'Новинки',
        'price_asc' => 'Цена ниже',
        'price_desc' => 'Цена выше',
        'rating' => 'По рейтингу',
        'default' => 'По умолчанию',
    ];
    $currentSort = $filters['sort'] ?? 'popular';
    $currentSortLabel = $sortOptions[$currentSort] ?? reset($sortOptions);
    $totalShopProducts = (int) ($totalShopProducts ?? count($products ?? []));
    $shopBase = url('/shops/' . $shop->id);
@endphp

@section('content')
    <div class="container py-4 page-shell tm-shop-page">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Магазины', 'url' => url('/shops')], ['name' => $shop->shop_name]]])

        <section class="tm-shop-hero" aria-labelledby="tmShopTitle">
            <div class="tm-shop-hero__cover">
                <img src="/image/Shops/shop-{{ $shop->id }}.jpg"
                     alt="{{ $shop->shop_name }}"
                     width="800" height="500"
                     onerror="this.onerror=null;this.src='/image/Shops/shop.png';">
            </div>
            <div class="tm-shop-hero__body">
                <span class="tm-shop-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.4 2.9 8.3 7 9.5 4.1-1.2 7-5.1 7-9.5V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                    Официальный магазин
                </span>
                <h1 id="tmShopTitle">{{ $shop->shop_name }}</h1>
                @php
                    $shopDescription = trim(shop_description($shop));
                    if ($shopDescription === '') {
                        $shopDescription = 'Товары официального магазина ' . $shop->shop_name . ' с доставкой по всем областям Кыргызстана. Оплата после обработки заказа.';
                    }
                @endphp
                <p class="tm-shop-hero__lead">{{ $shopDescription }}</p>
                <div class="tm-shop-facts">
                    <span class="tm-shop-fact">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7.5 12 4l8 3.5-8 3.5-8-3.5ZM4 12l8 3.5 8-3.5M4 16.5 12 20l8-3.5"/></svg>
                        <b>{{ $totalShopProducts }}</b> {{ plural_ru($totalShopProducts, 'товар', 'товара', 'товаров') }} в наличии
                    </span>
                    <span class="tm-shop-fact">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                        Доставка 2–7 рабочих дней
                    </span>
                    <span class="tm-shop-fact">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 15h4"/></svg>
                        Оплата после обработки заказа
                    </span>
                </div>
            </div>
        </section>

        <div class="tm-shop-results-head">
            <div class="tm-shop-results-title">
                <h2>Товары магазина</h2>
                <p data-shop-count>Показано {{ count($products) }} из {{ $totalShopProducts }} товаров</p>
            </div>
            <details class="tm-shop-sort" data-shop-sort>
                <summary class="tm-shop-sort__toggle">
                    <span class="tm-shop-sort__label">Сортировка</span>
                    <span class="tm-shop-sort__value">{{ $currentSortLabel }}</span>
                    <svg class="tm-shop-sort__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="tm-shop-sort__menu" role="listbox" aria-label="Сортировка товаров">
                    @foreach($sortOptions as $sortKey => $sortLabel)
                        <a class="tm-shop-sort__option{{ $currentSort === $sortKey ? ' is-active' : '' }}"
                           href="{{ $shopBase }}?sort={{ $sortKey }}"
                           role="option"
                           aria-selected="{{ $currentSort === $sortKey ? 'true' : 'false' }}">
                            <span>{{ $sortLabel }}</span>
                            @if($currentSort === $sortKey)
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            </details>
        </div>

        @if(!$products)
            <div class="tm-shop-empty">
                <svg class="tm-shop-empty__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9h16l-1 11H5L4 9Z"/><path d="M8 9V7a4 4 0 0 1 8 0v2"/></svg>
                <h3>В магазине пока нет товаров</h3>
                <p>Загляните позже или посмотрите другие товары в каталоге.</p>
                <a href="{{ url('/catalog') }}" class="tm-shop-empty__btn">В каталог</a>
            </div>
        @else
            <div class="tm-shop-grid">
                @include('Products.products', ['products' => $products, 'productsTitle' => '', 'hasMore' => !empty($hasMore)])
            </div>
            <div class="catalog-load-more-wrap" data-shop-more-wrap @if(empty($hasMore)) hidden @endif>
                <button type="button" class="catalog-load-more-btn" data-shop-more>
                    <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                    <span data-shop-more-label>Показать ещё</span>
                </button>
            </div>
        @endif
    </div>

    <style>
        .tm-shop-page {
            --tm-shop-accent: #008148;
            --tm-shop-accent-dark: #006b3c;
            --tm-shop-ink: #16211c;
            --tm-shop-muted: #69776f;
            --tm-shop-line: #dfe7e3;
            --tm-shop-soft: #f5f7f8;
        }
        .tm-shop-hero {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 28px;
            align-items: center;
            padding: 24px;
            border: 1px solid var(--tm-shop-line);
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 18px 42px -34px rgba(18, 58, 40, 0.38);
            box-sizing: border-box;
        }
        .tm-shop-hero__cover {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            border-radius: 18px;
            background: var(--tm-shop-soft);
        }
        .tm-shop-hero__cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .tm-shop-hero__body {
            min-width: 0;
        }
        .tm-shop-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 26px;
            padding: 0 10px;
            border-radius: 99px;
            background: #e6f4ec;
            color: var(--tm-shop-accent-dark);
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
        }
        .tm-shop-badge svg {
            flex: 0 0 auto;
        }
        .tm-shop-hero h1 {
            margin: 10px 0 0;
            color: var(--tm-shop-ink);
            font-size: 34px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.035em;
            text-wrap: balance;
        }
        .tm-shop-hero__lead {
            max-width: 64ch;
            margin: 10px 0 0;
            color: var(--tm-shop-muted);
            font-size: 14.5px;
            line-height: 1.55;
        }
        .tm-shop-facts {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 12px;
            margin-top: 18px;
        }
        .tm-shop-fact {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--tm-shop-line);
            border-radius: 11px;
            background: var(--tm-shop-soft);
            color: #33423b;
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.3;
        }
        .tm-shop-fact svg {
            flex: 0 0 auto;
            width: 16px;
            height: 16px;
            color: var(--tm-shop-accent-dark);
        }
        .tm-shop-fact b {
            color: var(--tm-shop-ink);
            font-weight: 700;
        }
        .tm-shop-results-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 26px 0 16px;
        }
        .tm-shop-results-title h2 {
            margin: 0;
            color: var(--tm-shop-ink);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }
        .tm-shop-results-title p {
            margin: 4px 0 0;
            color: var(--tm-shop-muted);
            font-size: 12.5px;
            line-height: 1.4;
        }
        .tm-shop-sort {
            position: relative;
            z-index: 3000;
            min-width: 0;
        }
        .tm-shop-sort__toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 12px 0 14px;
            border: 1px solid var(--tm-shop-line);
            border-radius: 12px;
            background: #ffffff;
            color: var(--tm-shop-ink);
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
            cursor: pointer;
            list-style: none;
            user-select: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .tm-shop-sort__toggle::-webkit-details-marker {
            display: none;
        }
        .tm-shop-sort__toggle:hover {
            border-color: rgba(0, 129, 72, 0.4);
            background: #f8fcfa;
        }
        .tm-shop-sort__toggle:focus-visible {
            outline: 2px solid var(--tm-shop-accent);
            outline-offset: 2px;
        }
        .tm-shop-sort[open] .tm-shop-sort__toggle {
            border-color: var(--tm-shop-accent);
            box-shadow: 0 0 0 3px rgba(0, 129, 72, 0.12);
        }
        .tm-shop-sort__label {
            color: var(--tm-shop-muted);
            font-size: 12px;
            font-weight: 600;
        }
        .tm-shop-sort__value {
            color: var(--tm-shop-ink);
            font-weight: 600;
        }
        .tm-shop-sort__chevron {
            flex: 0 0 auto;
            width: 16px;
            height: 16px;
            margin-left: 6px;
            color: var(--tm-shop-muted);
            transition: transform 0.18s ease;
        }
        .tm-shop-sort[open] .tm-shop-sort__chevron {
            transform: rotate(180deg);
        }
        .tm-shop-sort__menu {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            z-index: 3000;
            display: grid;
            gap: 2px;
            min-width: 220px;
            padding: 6px;
            border: 1px solid var(--tm-shop-line);
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 18px 42px -18px rgba(18, 58, 40, 0.38), 0 4px 12px rgba(18, 58, 40, 0.06);
        }
        .tm-shop-sort__option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 9px;
            color: var(--tm-shop-ink);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.25;
            text-decoration: none;
            transition: background-color 0.16s ease, color 0.16s ease;
        }
        .tm-shop-sort__option:hover,
        .tm-shop-sort__option:focus-visible {
            background: #f4faf7;
            color: var(--tm-shop-accent-dark);
            text-decoration: none;
        }
        .tm-shop-sort__option.is-active {
            background: #e6f4ec;
            color: var(--tm-shop-accent-dark);
            font-weight: 700;
        }
        .tm-shop-sort__option svg {
            flex: 0 0 auto;
        }
        .tm-shop-empty {
            padding: 46px 20px;
            border: 1px dashed var(--tm-shop-line);
            border-radius: 22px;
            background: var(--tm-shop-soft);
            color: var(--tm-shop-muted);
            text-align: center;
        }
        .tm-shop-empty__icon {
            width: 36px;
            height: 36px;
            color: var(--tm-shop-accent);
        }
        .tm-shop-empty h3 {
            margin: 10px 0 8px;
            color: var(--tm-shop-ink);
            font-size: 19px;
            font-weight: 700;
        }
        .tm-shop-empty p {
            margin: 0 0 16px;
            font-size: 14px;
            line-height: 1.5;
        }
        .tm-shop-empty__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 18px;
            border: 1px solid var(--tm-shop-accent);
            border-radius: 12px;
            background: var(--tm-shop-accent);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
        }
        .tm-shop-empty__btn:hover {
            background: var(--tm-shop-accent-dark);
            border-color: var(--tm-shop-accent-dark);
            color: #ffffff;
        }
        .tm-shop-grid .similar-products-title {
            display: none;
        }
        @media (max-width: 900px) {
            .tm-shop-hero {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
                padding: 16px;
                border-radius: 20px;
            }
            .tm-shop-hero__cover {
                aspect-ratio: 16 / 9;
                max-height: 230px;
            }
            .tm-shop-hero h1 {
                font-size: 27px;
            }
        }
        @media (max-width: 600px) {
            .tm-shop-hero {
                padding: 14px;
                border-radius: 18px;
            }
            .tm-shop-hero__cover {
                border-radius: 14px;
            }
            .tm-shop-hero h1 {
                font-size: 23px;
            }
            .tm-shop-hero__lead {
                font-size: 13px;
            }
            .tm-shop-fact {
                height: auto;
                min-height: 36px;
                padding: 6px 10px;
                font-size: 11.5px;
            }
            .tm-shop-results-head {
                align-items: stretch;
                margin-top: 20px;
            }
            .tm-shop-results-title h2 {
                font-size: 20px;
            }
            .tm-shop-sort {
                width: 100%;
            }
            .tm-shop-sort__toggle {
                justify-content: space-between;
                width: 100%;
                box-sizing: border-box;
            }
            .tm-shop-sort__chevron {
                margin-left: auto;
            }
            .tm-shop-sort__menu {
                right: 0;
                left: 0;
                min-width: 0;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('details.tm-shop-sort[open]').forEach(function (details) {
                details.removeAttribute('open');
            });

            if (typeof window.tmInitProductGridPager === 'function') {
                const totalShopProducts = {{ $totalShopProducts }};
                window.tmInitProductGridPager({
                    endpoint: '/products/scrollShop',
                    rowSelector: '.tm-shop-grid .products-row',
                    wrapSelector: '[data-shop-more-wrap]',
                    buttonSelector: '[data-shop-more]',
                    labelSelector: '[data-shop-more-label]',
                    payload: () => ({
                        shop_id: {{ (int) $shop->id }},
                        sort: @json($currentSort)
                    }),
                    onLoaded: function (data, row) {
                        if (!data || !data.html) return;
                        const countEl = document.querySelector('[data-shop-count]');
                        if (!countEl) return;
                        const loaded = row.querySelectorAll('.product-card').length;
                        countEl.textContent = 'Показано ' + loaded + ' из ' + totalShopProducts + ' товаров';
                    }
                });
            }
        });
        document.addEventListener('click', function (event) {
            document.querySelectorAll('details.tm-shop-sort[open]').forEach(function (details) {
                if (!details.contains(event.target)) {
                    details.removeAttribute('open');
                }
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            document.querySelectorAll('details.tm-shop-sort[open]').forEach(function (details) {
                details.removeAttribute('open');
            });
        });
    </script>
@endsection
