@extends('main')

@section('title', 'Уведомления магазина — панель продавца T-MARKET')
@section('meta_description', 'Новые заказы, изменения статусов и события магазина.')
@section('canonical', url('/seller/notifications'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Уведомления']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261231notify">
    @endpush
    <main class="tm-redesign tm-seller-page"><a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a><div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
        <header class="tm-seller-head"><div class="tm-seller-head__copy"><a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Обзор</a><p class="tm-seller-shop">{{ $shop->shop_name }}</p><h1 class="tm-display">Уведомления</h1><p class="tm-lead">Новые заказы и все изменения статусов магазина.</p></div><button type="button" class="tm-btn tm-btn--secondary tm-btn--sm" data-push-toggle aria-pressed="false" hidden>@include('Partials.icon', ['name' => 'bell', 'size' => 15])<span class="tm-btn__label" data-push-label>Включить уведомления</span></button><form method="POST" action="{{ route('seller.notifications.read-all') }}">@csrf<button class="tm-btn tm-btn--secondary tm-btn--sm" type="submit">Отметить все прочитанными</button></form></header>
        @include('Seller.partials.nav', ['sellerNavActive' => 'notifications'])
        @if(session('seller_success'))<div class="tm-seller-notice" role="status">@include('Partials.icon', ['name' => 'check-circle', 'size' => 18]) {{ session('seller_success') }}</div>@endif
        <section class="tm-seller-notification-list" aria-label="Лента уведомлений">
            @forelse($notifications as $notification)
                <article class="tm-seller-notification{{ (int) $notification->is_read === 0 ? ' is-unread' : '' }}"><span class="tm-seller-notification__icon">@include('Partials.icon', ['name' => $notification->type === 'status' ? 'refresh' : 'package', 'size' => 19])</span><div class="tm-seller-notification__body"><strong>{{ $notification->title }}</strong><p>{{ $notification->body }}</p><time datetime="{{ \Illuminate\Support\Carbon::createFromTimestamp((int) $notification->created_at, config('app.timezone'))->toIso8601String() }}">{{ \Illuminate\Support\Carbon::createFromTimestamp((int) $notification->created_at, config('app.timezone'))->format('d.m.Y, H:i') }}</time></div><div class="tm-seller-notification__actions">@if($notification->order_id)<a class="tm-btn tm-btn--ghost tm-btn--sm" href="{{ route('seller.orders', ['q' => $notification->order_id]) }}">Заказ</a>@endif @if((int) $notification->is_read === 0)<form method="POST" action="{{ route('seller.notifications.read', $notification->id) }}">@csrf<button class="tm-btn tm-btn--secondary tm-btn--sm" type="submit">Прочитано</button></form>@endif</div></article>
            @empty
                <div class="tm-seller-empty"><span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => 'bell', 'size' => 24])</span><h2>Новых событий пока нет</h2><p>Уведомления о заказах и их статусах появятся здесь.</p></div>
            @endforelse
        </section>
        @include('Seller.partials.pagination', ['paginator' => $notifications, 'label' => 'Страницы уведомлений'])
    </div></main>
@endsection
