@extends('main')

@section('title', 'Панель продавца — ' . $shop->shop_name)
@section('meta_description', 'Заказы, товары, магазин и продажи — панель продавца T-MARKET.')
@section('canonical', url('/seller'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush
    <main class="tm-redesign tm-seller-page">
        <a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a>
        <div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
            <header class="tm-seller-head">
                <div class="tm-seller-head__copy">
                    <a class="tm-seller-back" href="{{ url('/profile') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Личный кабинет</a>
                    <p class="tm-seller-shop">{{ $shop->shop_name }}</p>
                    <h1 class="tm-display">Панель продавца</h1>
                    <p class="tm-lead">Заказы, остатки и работа магазина — в одном месте.</p>
                </div>
                <a class="tm-btn tm-btn--primary tm-seller-add" href="{{ route('seller.products.create') }}">@include('Partials.icon', ['name' => 'plus', 'size' => 17]) Добавить товар</a>
            </header>

            @include('Seller.partials.nav', ['sellerNavActive' => 'dashboard'])

            @if(session('seller_success'))<div class="tm-seller-notice" role="status">@include('Partials.icon', ['name' => 'check-circle', 'size' => 18]) {{ session('seller_success') }}</div>@endif
            <section class="tm-seller-stats" aria-label="Сводка магазина">
                <a class="tm-seller-stat" href="{{ route('seller.orders', ['status' => 'new']) }}"><span>Новые заказы</span><strong>{{ number_format($stats['new_orders'], 0, '.', ' ') }}</strong><small>требуют обработки</small></a>
                <a class="tm-seller-stat{{ $stats['overdue_orders'] ? ' is-attention' : '' }}" href="{{ route('seller.orders', ['status' => 'overdue']) }}"><span>Просроченные</span><strong>{{ number_format($stats['overdue_orders'], 0, '.', ' ') }}</strong><small>по срокам магазина</small></a>
                <a class="tm-seller-stat" href="{{ route('seller.products.index') }}"><span>Товары в каталоге</span><strong>{{ number_format($stats['active_products'], 0, '.', ' ') }}</strong><small>{{ number_format($stats['low_stock'], 0, '.', ' ') }} с малым остатком</small></a>
                <a class="tm-seller-stat" href="{{ route('seller.analytics') }}"><span>Сумма заказов за 30 дней</span><strong>{{ number_format($stats['sales_30d'], 0, ',', ' ') }}</strong><small>KGS · без отменённых заказов</small></a>
            </section>

            <section class="tm-seller-panel">
                <div class="tm-seller-panel__head">
                    <div><h2>Последние заказы</h2><p>Заказ покупателя доступен только владельцу этого магазина.</p></div>
                    <a class="tm-btn tm-btn--secondary tm-btn--sm" href="{{ route('seller.orders') }}">Все заказы @include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                </div>
                @forelse($latestOrders as $order)
                    @php
                        $stateLabels = [0 => 'В обработке', 1 => 'Обработан', 2 => 'Оплачен', 3 => 'В пути', 4 => 'В пункте выдачи', 5 => 'Получен покупателем', 6 => 'Отменён'];
                        $isLate = in_array((int) $order->seller_status, [0, 1, 2], true) && (int) ($order->seller_promised_ship_at ?? 0) > 0 && (int) $order->seller_promised_ship_at < time();
                    @endphp
                    <article class="tm-seller-order-row">
                        <div class="tm-seller-order-row__main"><strong>{{ $order->product_name }}</strong><span>Заказ #{{ $order->id }} · {{ \Illuminate\Support\Carbon::createFromTimestamp((int) $order->created_at, config('app.timezone'))->format('d.m.Y, H:i') }}</span></div>
                        <div class="tm-seller-order-row__buyer"><strong>{{ $order->buyer_name ?: 'Покупатель' }}</strong><span>{{ function_exists('format_display_phone') ? format_display_phone($order->phone) : $order->phone }}</span></div>
                        <div class="tm-seller-order-row__state"><span class="tm-seller-pill{{ $isLate ? ' is-late' : '' }}">{{ $stateLabels[(int) $order->seller_status] ?? 'В обработке' }}</span><strong>{{ number_format((float) $order->total_amount, 0, ',', ' ') }} KGS</strong></div>
                        <a class="tm-btn tm-btn--ghost tm-btn--sm" href="{{ route('seller.orders') }}">Открыть</a>
                    </article>
                @empty
                    <div class="tm-seller-empty tm-seller-empty--compact"><span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => 'package', 'size' => 24])</span><h2>Заказов пока нет</h2><p>Новые заказы отобразятся здесь и в уведомлениях магазина.</p></div>
                @endforelse
            </section>

            <section class="tm-seller-quick-links" aria-label="Быстрые действия">
                <a href="{{ route('seller.analytics') }}"><span>@include('Partials.icon', ['name' => 'tag', 'size' => 19])</span><strong>Посмотреть аналитику</strong><small>Заказы, корзина и избранное по товарам</small></a>
                <a href="{{ route('seller.store.edit') }}"><span>@include('Partials.icon', ['name' => 'package', 'size' => 19])</span><strong>Настроить магазин</strong><small>Описание, сроки обработки и Telegram</small></a>
                <a href="{{ route('seller.promotions') }}"><span>@include('Partials.icon', ['name' => 'megaphone', 'size' => 19])</span><strong>Акции на товары</strong><small>Скидки с периодом действия</small></a>
            </section>
        </div>
    </main>
@endsection
