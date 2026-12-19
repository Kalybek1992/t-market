@extends('main')

@section('title', 'T-MARKET — интернет-магазин товаров в Кыргызстане с доставкой по всей КР')
@section('meta_description', 'T-MARKET — интернет-магазин в Кыргызстане: электроника, одежда, обувь, товары для дома, красоты, детей и авто. Более 100 товаров, доставка по областям, оплата после обработки заказа.')
@section('canonical', url('/'))

@section('content')
    <div class="page-content">
        <h1 class="visually-hidden">T-MARKET — интернет-магазин товаров в Кыргызстане</h1>

        @include('Banners.main_banner')
        @include('QuickAccessCategories.main_categories')
        @include('Shops.main_shops')

        @include('Products.products', ['showCatalogFiller' => true, 'showInlineBanners' => true])

        <div class="catalog-load-more-wrap" data-home-more-wrap @if(empty($hasMore)) hidden @endif>
            <button type="button" class="catalog-load-more-btn" data-home-more>
                <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                <span data-home-more-label>Показать ещё</span>
            </button>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.tmInitProductGridPager === 'function') {
                window.tmInitProductGridPager({
                    endpoint: '/products/scroll',
                    wrapSelector: '[data-home-more-wrap]',
                    buttonSelector: '[data-home-more]',
                    labelSelector: '[data-home-more-label]'
                });
            }
        });
    </script>

    <style>
        .page-content {
            padding-bottom: 80px;
        }
    </style>
@endsection
