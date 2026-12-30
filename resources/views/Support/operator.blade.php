@extends('main')

@section('title', 'Обращения поддержки — T-MARKET')
@section('meta_description', 'Ответы покупателям и история обращений T-MARKET.')
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Поддержка']]])
    <main class="tm-redesign tm-seller-page">
        <a class="tm-skip" href="#tm-support-operator-content">Перейти к содержимому</a>
        <div class="tm-wrap tm-seller-wrap" id="tm-support-operator-content">
            <header class="tm-seller-head">
                <div class="tm-seller-head__copy">
                    <a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Панель продавца</a>
                    <p class="tm-seller-shop">{{ $shop->shop_name ?? 'T-MARKET' }}</p>
                    <h1 class="tm-display">Обращения покупателей</h1>
                    <p class="tm-lead">Покупатели увидят ваш ответ в чате поддержки.</p>
                </div>
            </header>
            @include('Seller.partials.nav', ['sellerNavActive' => 'support'])
            @include('Support.chat')
        </div>
    </main>
@endsection
