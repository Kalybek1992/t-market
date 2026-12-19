@extends('main')

@section('title', ($categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'Каталог') . ' — купить в Кыргызстане | T-MARKET')
@section('meta_description', 'Купить ' . mb_strtolower($categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'товары') . ' в интернет-магазине T-MARKET с доставкой по всем регионам Кыргызстана. Оплата после обработки заказа.')
@section('canonical', $canonical_url ?? url()->current())

@section('content')
    <div class="container py-3" id="col1" data-category="{{ $category }}" data-subcategory="{{ $subcategory }}"
         data-type="{{ $type }}">
        @include('Partials.breadcrumbs', ['items' => $categories_breadcrumbs ?? []])
        <h2 class="similar-products-title mb-4">
            <i class="bi bi-tags"></i> {{ $categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'Каталог' }}
        </h2>
        @php $span = $categories_breadcrumbs ? end($categories_breadcrumbs)['name'] : 'Каталог'; @endphp

        @if(!$products || count($products) === 0)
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
            <div class="empty-state text-center mx-auto" style="max-width: 720px;">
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
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- другие мета-теги -->
    </head>

    <style>
        .breadcrumb a {
            margin-left: 5px;
            margin-right: 5px; /* Отступ справа от ссылок */
        }

        .breadcrumb span {
            margin-right: 5px;
            margin-left: 5px; /* Отступ слева от слэша */
        }

        .breadcrumb {
            font-size: 16px;
            margin: 20px 0; /* Отступ сверху и снизу */
        }

        .breadcrumb a {
            text-decoration: none;
            color: #616161;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #616161;
        }

        /* Адаптивность */
        @media (max-width: 800px) {
            .breadcrumb {
                font-size: 15px; /* Уменьшаем шрифт */
            }
        }

        @media (max-width: 480px) {
            .breadcrumb {
                font-size: 13px; /* Еще меньше для очень узких экранов */
            }
        }
    </style>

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
                    type: Number(type)
                })
            });
        });
    </script>

@endsection
