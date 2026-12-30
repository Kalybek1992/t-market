@extends('main')

@section('title', 'Аналитика товаров — панель продавца T-MARKET')
@section('meta_description', 'Заказы, добавления в корзину и избранное по товарам магазина.')
@section('canonical', url('/seller/analytics'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Аналитика']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush
    <main class="tm-redesign tm-seller-page"><a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a><div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
        <header class="tm-seller-head"><div class="tm-seller-head__copy"><a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Обзор</a><p class="tm-seller-shop">{{ $shop->shop_name }}</p><h1 class="tm-display">Аналитика</h1><p class="tm-lead">Спрос, продажи и интерес к товарам вашего магазина.</p></div></header>
        @include('Seller.partials.nav', ['sellerNavActive' => 'analytics'])
        <section class="tm-seller-stats" aria-label="Показатели магазина">
            <div class="tm-seller-stat"><span>Заказы</span><strong>{{ number_format($totals['orders'], 0, '.', ' ') }}</strong><small>без отменённых</small></div>
            <div class="tm-seller-stat"><span>Заказано единиц</span><strong>{{ number_format($totals['units'], 0, '.', ' ') }}</strong><small>по всем товарам</small></div>
            <div class="tm-seller-stat"><span>Добавления в корзины</span><strong>{{ number_format($totals['cart_baskets'], 0, '.', ' ') }}</strong><small>сочетание корзина + товар</small></div>
            <div class="tm-seller-stat"><span>В избранном</span><strong>{{ number_format($totals['favorites'], 0, '.', ' ') }}</strong><small>сохранений товаров</small></div>
        </section>
        <section class="tm-seller-panel">
            <div class="tm-seller-panel__head"><div><h2>Показатели по товарам</h2><p>Данные корзины и избранного показаны только суммарно, без имён покупателей.</p></div><a class="tm-btn tm-btn--secondary tm-btn--sm" href="{{ route('seller.products.index') }}">Управлять товарами @include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</a></div>
            <div class="tm-seller-table-wrap"><table class="tm-seller-table"><thead><tr><th>Товар</th><th>Заказы</th><th>Продано</th><th>Сумма заказов</th><th>Корзина</th><th>Избранное</th><th>Остаток</th></tr></thead><tbody>
                @forelse($products as $product)
                    <tr><td><a href="{{ route('seller.products.edit', $product->id) }}"><strong>{{ $product->name }}</strong>@if((float) ($product->sale_price ?? 0) > 0)<small>Акционная цена</small>@endif</a></td><td>{{ number_format((int) $product->order_count, 0, '.', ' ') }}</td><td>{{ number_format((int) $product->sold_quantity, 0, '.', ' ') }}</td><td>{{ number_format((float) $product->order_total, 0, ',', ' ') }} KGS</td><td>{{ number_format((int) $product->cart_baskets, 0, '.', ' ') }} <small>· {{ number_format((int) $product->cart_quantity, 0, '.', ' ') }} шт.</small></td><td>{{ number_format((int) $product->favorite_count, 0, '.', ' ') }}</td><td>{{ number_format((int) $product->quantity, 0, '.', ' ') }}</td></tr>
                @empty
                    <tr><td colspan="7">Товары магазина появятся здесь после добавления.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
    </div></main>
@endsection
