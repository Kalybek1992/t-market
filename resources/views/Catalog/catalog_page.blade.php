@extends('main')

@section('title', ($categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'Каталог') . ' — купить в Кыргызстане | T-MARKET')
@section('meta_description', 'Купить ' . mb_strtolower($categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'товары') . ' в интернет-магазине T-MARKET с доставкой по всем регионам Кыргызстана. Оплата после обработки заказа.')
@section('canonical', $canonical_url ?? url()->current())

@section('content')
    @php
        $filters = $filters ?? ['sort' => 'default', 'min_price' => null, 'max_price' => null, 'seed' => null];
        $sortOptions = $sortOptions ?? [
            'new' => 'Новинки',
            'price_asc' => 'Цена ниже',
            'price_desc' => 'Цена выше',
            'popular' => 'Популярные (по покупкам)',
            'random' => 'Случайно',
            'default' => 'По умолчанию',
        ];
        $formatFilterPrice = static function ($value) {
            if ($value === null || $value === '') {
                return '';
            }
            return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
        };
        $hasPriceFilter = ($filters['min_price'] !== null || $filters['max_price'] !== null);
        $hasActiveFilters = $hasPriceFilter || (($filters['sort'] ?? 'default') !== 'default');
        $resetUrl = url()->current();
        $span = $categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'Каталог';
    @endphp

    <link rel="stylesheet" href="{{ asset('css/tmarket-catalog.css') }}?v=20261250a">

    <div class="container py-3 tmcat-page" id="col1"
         data-category="{{ $category }}"
         data-subcategory="{{ $subcategory }}"
         data-type="{{ $type }}"
         data-sort="{{ $filters['sort'] ?? 'default' }}"
         data-min-price="{{ $formatFilterPrice($filters['min_price'] ?? null) }}"
         data-max-price="{{ $formatFilterPrice($filters['max_price'] ?? null) }}"
         data-seed="{{ $filters['seed'] ?? '' }}">
        @include('Partials.breadcrumbs', ['items' => $categories_breadcrumbs ?? []])

        <div class="tmcat-layout">
            <div class="tmcat-overlay" data-catalog-sidebar-overlay hidden></div>

            <aside class="tmcat-sidebar" id="tmCatalogSidebar" data-catalog-sidebar aria-label="Категории, сортировка и фильтры">
                <div class="tmcat-sidebar__head">
                    <span class="tmcat-sidebar__heading">Меню и фильтры</span>
                    <button type="button" class="tmcat-sidebar__close" data-catalog-sidebar-close aria-label="Закрыть меню и фильтры">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18"/>
                        </svg>
                    </button>
                </div>

                <div class="tmcat-sidebar__scroll">
                    @php
                        $currentSidebarCategory = null;
                        foreach (($allCategories ?? []) as $sideCategory) {
                            if ((int) ($sideCategory['id'] ?? 0) === (int) $category) {
                                $currentSidebarCategory = $sideCategory;
                                break;
                            }
                        }
                    @endphp
                    <nav class="tmcat-cats" aria-label="Категории каталога">
                        <div class="tmcat-filter-title">Категория</div>
                        <a class="tmcat-cat tmcat-cat--all" href="{{ url('/catalog') }}">Все категории</a>
                        @if($currentSidebarCategory)
                            <a class="tmcat-cat is-active"
                               href="{{ url($currentSidebarCategory['url'] ?? '/catalog') }}"
                               aria-current="page">
                                {{ $currentSidebarCategory['name'] ?? $span }}
                            </a>
                            @if(!empty($currentSidebarCategory['subcategories']))
                                <div class="tmcat-subcats">
                                    @foreach($currentSidebarCategory['subcategories'] as $sideSubcategory)
                                        @php
                                            $sideSubcategoryId = (int) ($sideSubcategory['id'] ?? 0);
                                            $isActiveSubcategory = $sideSubcategoryId === (int) $subcategory;
                                        @endphp
                                        <a class="tmcat-subcat{{ $isActiveSubcategory ? ' is-active' : '' }}"
                                           href="{{ url($sideSubcategory['url'] ?? '/catalog') }}"
                                           @if($isActiveSubcategory) aria-current="page" @endif>
                                            {{ $sideSubcategory['name'] ?? 'Подкатегория' }}
                                        </a>
                                        @if($isActiveSubcategory && !empty($sideSubcategory['types']))
                                            <div class="tmcat-types">
                                                @foreach($sideSubcategory['types'] as $sideType)
                                                    @php $isActiveType = ((int) ($sideType['id'] ?? 0) === (int) $type); @endphp
                                                    <a class="tmcat-type{{ $isActiveType ? ' is-active' : '' }}"
                                                       href="{{ url($sideType['url'] ?? '/catalog') }}"
                                                       @if($isActiveType) aria-current="page" @endif>
                                                        {{ $sideType['name'] ?? 'Тип товаров' }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <a class="tmcat-cat is-active" href="{{ url()->current() }}" aria-current="page">{{ $span }}</a>
                        @endif
                    </nav>

                    <form class="tmcat-filter-form" method="GET" action="{{ url()->current() }}" data-catalog-filter-form>
                        <div class="tmcat-filter-group">
                            <div class="tmcat-filter-title">Сортировка</div>
                            <div class="tmcat-sort-list" role="radiogroup" aria-label="Сортировка товаров">
                                @foreach($sortOptions as $sortKey => $sortLabel)
                                    <label class="tmcat-sort-option">
                                        <input type="radio" name="sort" value="{{ $sortKey }}" @checked(($filters['sort'] ?? 'default') === $sortKey)>
                                        <span>{{ $sortLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="tmcat-filter-group">
                            <div class="tmcat-filter-title">Цена, KGS</div>
                            <div class="tmcat-price-row">
                                <label class="tmcat-price-field">
                                    <span>От</span>
                                    <input type="number" name="min_price" min="0" step="1" inputmode="numeric" placeholder="0" value="{{ $formatFilterPrice($filters['min_price'] ?? null) }}">
                                </label>
                                <span class="tmcat-price-dash" aria-hidden="true">—</span>
                                <label class="tmcat-price-field">
                                    <span>До</span>
                                    <input type="number" name="max_price" min="0" step="1" inputmode="numeric" placeholder="Макс." value="{{ $formatFilterPrice($filters['max_price'] ?? null) }}">
                                </label>
                            </div>
                        </div>

                        <div class="tmcat-filter-actions">
                            <button type="submit" class="tmcat-apply-btn">Применить</button>
                            <a href="{{ $resetUrl }}" class="tmcat-reset-link">Сбросить</a>
                        </div>
                    </form>
                </div>
            </aside>

            <div class="tmcat-main">
                <div class="tmcat-main-head">
                    <h2 class="similar-products-title tmcat-title">
                        @if(!empty($categoryTree['svg']))
                            <img class="tmcat-title__icon"
                                 src="/icon/catalog/{{ $categoryTree['svg'] }}"
                                 alt=""
                                 width="30"
                                 height="30"
                                 loading="eager">
                        @else
                            <i class="bi bi-tags" aria-hidden="true"></i>
                        @endif
                        <span>{{ $span }}</span>
                    </h2>
                    <button type="button" class="tmcat-mobile-toggle" data-catalog-sidebar-open aria-controls="tmCatalogSidebar" aria-expanded="false" aria-label="Фильтры">
                        <span class="tmcat-mobile-toggle__icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </span>
                        <span class="tmcat-mobile-toggle__label">Фильтры</span>
                        @if($hasActiveFilters)
                            <span class="tmcat-mobile-toggle__dot" aria-hidden="true"></span>
                        @endif
                    </button>
                </div>

                @if(!$products || count($products) === 0)
                    @if($hasActiveFilters)
                        <div class="empty-state text-center mx-auto tmcat-empty">
                            <div class="empty-state-icon"><i class="bi bi-funnel"></i></div>
                            <h2 class="h4 fw-bold mb-2">Ничего не найдено</h2>
                            <p class="text-muted mb-4">По выбранной цене и сортировке товаров не найдено. Попробуйте изменить диапазон цены.</p>
                            <a href="{{ $resetUrl }}" class="btn btn-brand">Сбросить фильтры</a>
                        </div>
                    @else
                        @php
                            $emptySectionLabel = 'этой категории';
                            $emptyLinks = [];
                            $emptyLinksTitle = '';
                            if ($subcategory && !$type) {
                                $emptySectionLabel = 'этой подкатегории';
                                foreach (($categoryTree['subcategories'] ?? []) as $treeSubcategory) {
                                    if ((int) ($treeSubcategory['id'] ?? 0) === (int) $subcategory) {
                                        $emptyLinks = $treeSubcategory['types'] ?? [];
                                        $emptyLinksTitle = 'Типы товаров в этой подкатегории';
                                        break;
                                    }
                                }
                            } elseif ($type) {
                                $emptySectionLabel = 'этом разделе';
                            } else {
                                $emptyLinks = $categoryTree['subcategories'] ?? [];
                                $emptyLinksTitle = 'Подкатегории этого раздела';
                            }
                        @endphp
                        <div class="empty-state text-center mx-auto tmcat-empty">
                            <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                            <h2 class="h4 fw-bold mb-2">Товаров пока нет</h2>
                            <p class="text-muted mb-4">В {{ $emptySectionLabel }} «{{ $span }}» пока нет товаров. Загляните в другие категории — каталог пополняется.</p>
                            <a href="{{ url('/catalog') }}" class="btn btn-brand">Вернуться в каталог</a>
                            @if(!empty($emptyLinks))
                                <div class="empty-state-links">
                                    <div class="empty-state-links-title">{{ $emptyLinksTitle }}</div>
                                    <div class="empty-state-links-list">
                                        @foreach($emptyLinks as $emptyLink)
                                            <a class="empty-state-link" href="{{ url($emptyLink['url'] ?? '/catalog') }}">{{ $emptyLink['name'] ?? '' }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                @else
                    @include('Products.products', ['products' => $products, 'productsTitle' => ''])
                    <div class="catalog-load-more-wrap" data-catalog-more-wrap @if(empty($hasMore)) hidden @endif>
                        <button type="button" class="catalog-load-more-btn" data-catalog-more>
                            <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                            <span data-catalog-more-label>Показать ещё</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="{{ asset('js/tmarket-catalog.js') }}?v=20261250a" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.getElementById('col1');
            if (!root || typeof window.tmInitProductGridPager !== 'function') return;

            const category = root.dataset.category || '0';
            const subcategory = root.dataset.subcategory || '0';
            const type = root.dataset.type || '0';

            window.tmInitProductGridPager({
                endpoint: '/products/scrollCatalog',
                wrapSelector: '[data-catalog-more-wrap]',
                buttonSelector: '[data-catalog-more]',
                labelSelector: '[data-catalog-more-label]',
                payload: () => ({
                    category: Number(category),
                    subcategory: Number(subcategory),
                    type: Number(type),
                    sort: root.dataset.sort || 'default',
                    min_price: root.dataset.minPrice || '',
                    max_price: root.dataset.maxPrice || '',
                    seed: root.dataset.seed || ''
                })
            });
        });
    </script>
@endsection
