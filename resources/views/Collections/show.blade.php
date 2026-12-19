@extends('main')

@section('title', ($collection['title'] ?? 'Подборка') . ' — купить в Кыргызстане | T-MARKET')
@section('meta_description', ($collection['subtitle'] ?? 'Подборка товаров') . ' Доставка по всем регионам Кыргызстана, оплата после обработки заказа.')
@section('canonical', url('/collections/' . $slug))

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Каталог', 'url' => url('/catalog')], ['name' => $collection['title']]]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">{{ $collection['title'] }}</h1>
                <p class="page-subtitle">{{ $collection['subtitle'] }}</p>
            </div>
            <span class="badge rounded-pill fs-6 px-3 py-2" style="background:#e6f4ec;color:#008148;">
                {{ count($products) }} {{ plural_ru(count($products), 'товар', 'товара', 'товаров') }}
            </span>
        </div>

        @if(!$products)
            <div class="empty-state text-center mx-auto">
                <div class="empty-state-icon"><i class="bi bi-bag"></i></div>
                <h2 class="h4 fw-bold mb-2">В подборке пока нет товаров</h2>
                <p class="text-muted mb-4">Посмотрите другие товары в каталоге.</p>
                <a href="{{ url('/catalog') }}" class="btn btn-brand">Перейти в каталог</a>
            </div>
        @else
            @include('Products.products', ['products' => $products, 'productsTitle' => ''])
        @endif
    </div>
@endsection
