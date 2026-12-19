@extends('main')

@section('title', $shop->shop_name . ' — магазин на T-MARKET Кыргызстан')
@section('meta_description', 'Товары магазина ' . $shop->shop_name . ' на T-MARKET. Доставка по всем регионам Кыргызстана, оплата после обработки заказа.')
@section('canonical', url('/shops/' . $shop->id))

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Каталог', 'url' => url('/catalog')], ['name' => $shop->shop_name]]])

        <div class="page-hero mb-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <img src="/image/Shops/shop-{{ $shop->id }}.jpg" alt="{{ $shop->shop_name }}" class="shop-hero-image" onerror="this.onerror=null;this.src='/image/Shops/shop.png';">
                <div>
                    <h1 class="page-title mb-1"><i class="bi bi-shop"></i> {{ $shop->shop_name }}</h1>
                    <p class="page-subtitle">Товары продавца на T-MARKET с доставкой по Кыргызстану.</p>
                </div>
            </div>
            <span class="badge rounded-pill fs-6 px-3 py-2" style="background:#e6f4ec;color:#008148;">
                {{ count($products) }} {{ plural_ru(count($products), 'товар', 'товара', 'товаров') }}
            </span>
        </div>
        <style>
            .shop-hero-image { width: 120px; height: 80px; object-fit: cover; border-radius: 12px; border: 1px solid #cfd8dc; }
            @media (max-width: 576px) { .shop-hero-image { width: 88px; height: 64px; } }
        </style>

        @if(!$products)
            <div class="empty-state text-center mx-auto">
                <div class="empty-state-icon"><i class="bi bi-shop"></i></div>
                <h2 class="h4 fw-bold mb-2">В магазине пока нет товаров</h2>
                <p class="text-muted mb-4">Загляните позже или посмотрите другие товары в каталоге.</p>
                <a href="{{ url('/catalog') }}" class="btn btn-brand">В каталог</a>
            </div>
        @else
            @include('Products.products', ['products' => $products, 'productsTitle' => ''])
        @endif
    </div>
@endsection
