@extends('main')

@section('title', 'Заказы магазина — панель продавца T-MARKET')
@section('meta_description', 'Обработка заказов и сроки доставки магазина T-MARKET.')
@section('canonical', url('/seller/orders'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Заказы']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261231notify">
    @endpush
    <main class="tm-redesign tm-seller-page"><a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a><div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
        <header class="tm-seller-head"><div class="tm-seller-head__copy"><a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Обзор</a><p class="tm-seller-shop">{{ $shop->shop_name }}</p><h1 class="tm-display">Заказы</h1><p class="tm-lead">Обновляйте этапы обработки и следите за сроком каждого заказа.</p></div></header>
        @include('Seller.partials.nav', ['sellerNavActive' => 'orders'])
        @if(session('seller_success'))<div class="tm-seller-notice" role="status">@include('Partials.icon', ['name' => 'check-circle', 'size' => 18]) {{ session('seller_success') }}</div>@endif
        @if(session('seller_error'))<div class="tm-seller-errors" role="alert">{{ session('seller_error') }}</div>@endif
        <div class="tm-seller-toolbar tm-seller-toolbar--orders">
            <nav class="tm-seller-tabs" aria-label="Фильтр заказов">
                @foreach(['all' => 'Все', 'new' => 'В обработке', 'processed' => 'Обработаны', 'paid' => 'Оплачены', 'delivery' => 'В пути', 'pickup' => 'Пункт выдачи', 'completed' => 'Выданы', 'overdue' => 'Просрочены', 'cancelled' => 'Отменены'] as $key => $label)
                    <a class="tm-seller-tab{{ $filter === $key ? ' is-active' : '' }}" href="{{ route('seller.orders', array_filter(['status' => $key, 'q' => $search])) }}" @if($filter === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <form class="tm-seller-search" method="GET" action="{{ route('seller.orders') }}" role="search"><input type="hidden" name="status" value="{{ $filter }}"><label class="tm-seller-search__field">@include('Partials.icon', ['name' => 'search', 'size' => 17])<span class="visually-hidden">Найти заказ или покупателя</span><input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Товар, имя или телефон"></label><button class="tm-btn tm-btn--secondary tm-btn--sm" type="submit">Найти</button></form>
        </div>

        <section class="tm-seller-order-list" aria-label="Список заказов">
            @forelse($orders as $order)
                @php
                    $sellerStatus = (int) $order->seller_status;
                    $cancelled = $sellerStatus === 6;
                    $late = (int) $order->overdue_days > 0;
                    $nextStatus = $sellerStatus < 5 ? $sellerStatus + 1 : null;
                    $nextLabels = [1 => 'Отметить обработанным', 2 => 'Подтвердить оплату', 3 => 'Передать в доставку', 4 => 'Отметить в пункте выдачи', 5 => 'Покупатель получил'];
                    $attributes = json_decode((string) ($order->product_attributes ?? ''), true) ?: [];
                @endphp
                <article class="tm-seller-order-card{{ $late ? ' is-overdue' : '' }}">
                    <div class="tm-seller-order-card__head"><div><span class="tm-seller-order-card__number">Заказ #{{ $order->id }}</span><span>{{ \Illuminate\Support\Carbon::createFromTimestamp((int) $order->created_at, config('app.timezone'))->format('d.m.Y, H:i') }}</span></div><span class="tm-seller-pill{{ $cancelled ? ' is-cancelled' : ($late ? ' is-late' : '') }}">{{ $states[$sellerStatus] ?? 'В обработке' }}</span></div>
                    @unless($cancelled)
                        <ol class="tm-seller-order-progress" aria-label="Этапы заказа">
                            @foreach([0 => 'Обработка', 1 => 'Обработан', 2 => 'Оплачен', 3 => 'В пути', 4 => 'Пункт выдачи', 5 => 'Выдан'] as $step => $stepLabel)
                                @php $stepState = $sellerStatus > $step ? 'is-done' : ($sellerStatus === $step ? 'is-current' : 'is-upcoming'); @endphp
                                <li class="tm-seller-order-progress__step {{ $stepState }}" @if($sellerStatus === $step) aria-current="step" @endif><span class="tm-seller-order-progress__dot" aria-hidden="true">@if($sellerStatus > $step)✓@else{{ $step + 1 }}@endif</span><span>{{ $stepLabel }}</span></li>
                            @endforeach
                        </ol>
                    @endunless
                    <div class="tm-seller-order-card__body">
                        <div class="tm-seller-order-product"><strong>{{ $order->product_name }}</strong><span>{{ $order->quantity }} шт. · {{ number_format((float) $order->total_amount, 0, ',', ' ') }} KGS</span>
                            @if($attributes)<small>@foreach($attributes as $key => $value){{ $key }}: {{ is_array($value) ? implode(', ', $value) : $value }}@if(!$loop->last) · @endif @endforeach</small>@endif
                        </div>
                        <div class="tm-seller-order-buyer"><span>Покупатель</span><strong>{{ $order->buyer_name ?: 'Имя не указано' }}</strong><a href="tel:{{ preg_replace('/[^+\d]/', '', (string) $order->phone) }}">{{ function_exists('format_display_phone') ? format_display_phone($order->phone) : $order->phone }}</a></div>
                        @if(in_array($sellerStatus, [0, 1, 2, 3], true))
                            <div class="tm-seller-order-deadline"><span>{{ $sellerStatus === 3 ? 'Доставка до' : 'Отправить до' }}</span><strong>{{ \Illuminate\Support\Carbon::createFromTimestamp((int) ($sellerStatus === 3 ? $order->seller_promised_delivery_at : $order->seller_promised_ship_at), config('app.timezone'))->format('d.m.Y') }}</strong>@if($late)<small class="is-late">Просрочено на {{ $order->overdue_days }} {{ $order->overdue_days === 1 ? 'день' : 'дня' }}</small>@else<small>Срок по настройкам магазина</small>@endif</div>
                        @elseif($sellerStatus === 4)
                            <div class="tm-seller-order-deadline"><span>Срок обработки</span><strong>В пункте выдачи</strong><small>Ожидает покупателя</small></div>
                        @elseif($sellerStatus === 5)
                            <div class="tm-seller-order-deadline"><span>Заказ завершён</span><strong>Выдан покупателю</strong></div>
                        @endif
                    </div>
                    <div class="tm-seller-order-card__actions">
                        @if($nextStatus && !$cancelled)
                            <form method="POST" action="{{ route('seller.orders.status', $order->id) }}">@csrf @method('PATCH')<input type="hidden" name="seller_status" value="{{ $nextStatus }}"><button class="tm-btn tm-btn--primary tm-btn--sm" type="submit">{{ $nextLabels[$nextStatus] }}</button></form>
                        @endif
                        @if($sellerStatus <= 2 && !$cancelled)
                            <form method="POST" action="{{ route('seller.orders.status', $order->id) }}" onsubmit="return confirm('Отменить заказ и вернуть товар в остаток?')">@csrf @method('PATCH')<input type="hidden" name="seller_status" value="6"><button class="tm-btn tm-btn--ghost tm-btn--sm tm-seller-cancel" type="submit">Отменить заказ</button></form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="tm-seller-empty"><span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => 'package', 'size' => 25])</span><h2>Заказов в этом разделе нет</h2><p>Новые заказы будут появляться здесь автоматически.</p></div>
            @endforelse
        </section>
        @include('Seller.partials.pagination', ['paginator' => $orders, 'label' => 'Страницы заказов'])
    </div></main>
@endsection
