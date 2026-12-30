@extends('main')

@section('title', 'Продвижение товаров — панель продавца T-MARKET')
@section('meta_description', 'Управляйте скидками и акционными ценами товаров магазина.')
@section('canonical', url('/seller/promotions'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Продвижение']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush
    <main class="tm-redesign tm-seller-page"><a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a><div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
        <header class="tm-seller-head"><div class="tm-seller-head__copy"><a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Обзор</a><p class="tm-seller-shop">{{ $shop->shop_name }}</p><h1 class="tm-display">Продвижение товаров</h1><p class="tm-lead">Настраивайте скидки и сроки акций прямо в карточках товаров.</p></div><a class="tm-btn tm-btn--primary tm-seller-add" href="{{ route('seller.products.index') }}">@include('Partials.icon', ['name' => 'tag', 'size' => 17]) Выбрать товар</a></header>
        @include('Seller.partials.nav', ['sellerNavActive' => 'promotions'])
        <section class="tm-seller-promo-note"><span>@include('Partials.icon', ['name' => 'info', 'size' => 19])</span><div><strong>Акционная цена применяется автоматически</strong><p>Укажите цену ниже обычной и, при необходимости, даты действия в карточке товара. Покупатель увидит скидку в каталоге, карточке товара и корзине. Платные рекламные кампании и ставки пока не подключены.</p></div></section>
        <section class="tm-seller-panel"><div class="tm-seller-panel__head"><div><h2>Товары с акционной ценой</h2><p>{{ $promotions->count() }} {{ $promotions->count() === 1 ? 'товар' : 'товаров' }}</p></div></div>
            @forelse($promotions as $product)
                @php
                    $now = time();
                    $starts = (int) ($product->sale_starts_at ?? 0);
                    $ends = (int) ($product->sale_ends_at ?? 0);
                    $scheduled = $starts > $now;
                    $expired = $ends > 0 && $ends < $now;
                    $discount = $product->price > 0 ? (int) round((1 - ((float) $product->sale_price / (float) $product->price)) * 100) : 0;
                @endphp
                <article class="tm-seller-promotion-row"><div><strong>{{ $product->name }}</strong><span>{{ number_format((int) $product->quantity, 0, '.', ' ') }} шт. в остатке · скидка {{ max(0, $discount) }}%</span></div><div class="tm-seller-promotion-prices"><strong>{{ number_format((float) $product->sale_price, 0, ',', ' ') }} KGS</strong><del>{{ number_format((float) $product->price, 0, ',', ' ') }} KGS</del></div><span class="tm-seller-pill{{ $expired ? ' is-cancelled' : ($scheduled ? ' is-scheduled' : '') }}">{{ $expired ? 'Завершена' : ($scheduled ? 'Запланирована' : 'Действует') }}</span><a class="tm-btn tm-btn--ghost tm-btn--sm" href="{{ route('seller.products.edit', $product->id) }}">Изменить</a></article>
            @empty
                <div class="tm-seller-empty tm-seller-empty--compact"><span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => 'megaphone', 'size' => 24])</span><h2>Акций пока нет</h2><p>Откройте карточку товара, задайте цену со скидкой и период действия.</p><a class="tm-btn tm-btn--primary" href="{{ route('seller.products.index') }}">Выбрать товар</a></div>
            @endforelse
        </section>
    </div></main>
@endsection
