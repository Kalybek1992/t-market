@extends('main')

@section('title', 'Поиск: ' . $query . ' — T-MARKET Кыргызстан')
@section('meta_description', 'Результаты поиска по запросу «' . $query . '» в интернет-магазине T-MARKET. Доставка по всей территории Кыргызстана.')
@section('canonical', url('/search'))
@section('robots', 'noindex, follow')

@section('content')
    <div class="container pt-3 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Поиск']]])

        <div class="page-hero mb-3">
            <div>
                <h1 class="page-title"><i class="bi bi-search"></i> Результаты поиска</h1>
                <p class="page-subtitle">По запросу «{{ $query }}» найдено {{ count($products ?? []) }} товаров</p>
            </div>
        </div>

        @if(!$products)
            <div class="empty-state text-center mx-auto mt-4">
                <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                <h2 class="h4 fw-bold mb-2">Ничего не найдено</h2>
                <p class="text-muted mb-2">Найти «{{ $query }}» оказалось сложнее, чем мы думали.</p>
                <ul class="text-muted small text-start d-inline-block mb-4">
                    <li>Сократите запрос или задайте его в единственном числе</li>
                    <li>Убедитесь, что наименование, бренд или модель написаны правильно</li>
                    <li>Попробуйте поискать товар в каталоге</li>
                </ul>
                <div>
                    <a href="{{ url('/catalog') }}" class="btn btn-brand">Перейти в каталог</a>
                </div>
            </div>
        @endif

        <div class="col1" data-query="{{ $query }}" data-category="{{ $category }}">
            @include('Products.products', ['products' => $products, 'productsTitle' => ''])
            <div class="catalog-load-more-wrap" data-search-more-wrap @if(empty($hasMore)) hidden @endif>
                <button type="button" class="catalog-load-more-btn" data-search-more>
                    <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                    <span data-search-more-label>Показать ещё</span>
                </button>
            </div>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const col = document.querySelector('.col1');
            if (!col || typeof window.tmInitProductGridPager !== 'function') return;

            window.tmInitProductGridPager({
                endpoint: '/products/scrollSearch',
                rowSelector: '.col1 .products-row',
                wrapSelector: '[data-search-more-wrap]',
                buttonSelector: '[data-search-more]',
                labelSelector: '[data-search-more-label]',
                payload: () => ({
                    query: col.dataset.query || '',
                    category: col.dataset.category || 'all'
                })
            });
        });
    </script>

@endsection
