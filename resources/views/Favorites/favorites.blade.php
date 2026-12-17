@extends('main')

@section('title', 'Избранные товары — T-MARKET Кыргызстан')
@section('meta_description', 'Сохранённые товары в T-MARKET: вернитесь к понравившимся товарам и оформите заказ с доставкой по Кыргызстану.')

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Избранное']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title"><i class="bi bi-heart"></i> Избранное</h1>
                <p class="page-subtitle">Товары, которые вы отметили сердечком. Они сохраняются в вашем браузере.</p>
            </div>
            @if($products)
                <span class="badge rounded-pill fs-6 px-3 py-2" style="background:#e6f4ec;color:#008148;">{{ count($products) }} {{ plural_ru(count($products), 'товар', 'товара', 'товаров') }}</span>
            @endif
        </div>

        @if(!$products)
            <div class="empty-state text-center mx-auto">
                <div class="empty-state-icon"><i class="bi bi-heart"></i></div>
                <h2 class="h4 fw-bold mb-2">В избранном пока пусто</h2>
                <p class="text-muted mb-4">Нажимайте на сердечко в карточке товара, чтобы сохранить его здесь и вернуться к покупке позже.</p>
                <a href="{{ url('/catalog') }}" class="btn btn-brand">Перейти в каталог</a>
            </div>
        @else
            <div data-page="favorites">
                @include('Products.products', ['products' => $products, 'productsTitle' => '', 'favoritesPage' => true])
            </div>
        @endif
    </div>
@endsection
