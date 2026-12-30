@extends('main')

@section('title', $pageTitle ?? 'Личный кабинет — T-MARKET')
@section('meta_description', $pageDescription ?? 'Личный кабинет покупателя T-MARKET: заказы, уведомления, корзина, поддержка и настройки профиля.')
@section('canonical', $pageCanonical ?? url('/profile'))
@section('robots', 'noindex, follow')

@section('content')
    @php
        $activeTab = $activeTab ?? 'orders';
        $tabBreadcrumbLabels = [
            'orders' => 'Мои заказы',
            'notifications' => 'Уведомления',
            'cart' => 'Корзина',
            'favorites' => 'Избранное',
            'support' => 'Поддержка',
            'settings' => 'Настройки',
        ];
        $activeBreadcrumbLabel = $tabBreadcrumbLabels[$activeTab] ?? 'Личный кабинет';
    @endphp

    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => $activeBreadcrumbLabel],
        ],
    ])

    @push('styles')
        <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}?v=1.9.4">
    @endpush
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261228profile-state1">
    @endpush

    <div class="tm-redesign tm-page-cabinet"
         data-cabinet-root
         data-current-tab="{{ $activeTab }}"
         data-notifications-unread="{{ (int) ($unreadCount ?? 0) }}"
         data-profile-name="{{ $profileNameForData ?? $userDisplayName ?? '' }}">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            @component('Partials.profile_cabinet', ['active' => $activeTab])
                @include('User.cabinet.orders')
                @include('User.cabinet.notifications')
                @include('User.cabinet.cart')
                @include('User.cabinet.favorites')
                @include('User.cabinet.support')
                @include('User.cabinet.settings')
            @endcomponent
        </div>

        @include('User.cabinet.dialogs')
    </div>

    <script src="{{ asset('vendor/leaflet/leaflet.js') }}?v=1.9.4" defer></script>
    <script src="{{ asset('js/tmarket-pickup-map.js') }}?v=20261238a" defer></script>
    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261228profile-state1" defer></script>
    <script src="{{ asset('js/tmarket-reviews.js') }}?v=20261238a" defer></script>
    <script src="{{ asset('js/tmarket-cart.js') }}?v=20261224profile-pagination1" defer></script>
    <script src="{{ asset('js/tmarket-notifications.js') }}?v=20261228profile-state1" defer></script>
@endsection
