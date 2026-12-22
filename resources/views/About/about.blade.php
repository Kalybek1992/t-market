@extends('main')

@section('title', 'О нас — T-MARKET Кыргызстан')
@section('meta_description', 'T-MARKET — интернет-магазин Кыргызстана: электроника, одежда, товары для дома и детей, доставка до пункта выдачи по всем областям и оплата после обработки заказа.')
@section('canonical', url('/about'))

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'О нас']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">О T-MARKET</h1>
                <p class="page-subtitle">Интернет-магазин товаров для покупателей Кыргызстана.</p>
            </div>
            <a href="{{ url('/catalog') }}" class="btn btn-brand">Перейти в каталог</a>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="info-card h-100 d-flex align-items-center justify-content-center bg-white">
                    <img src="/icon/logo-test.png" alt="T-MARKET" class="img-fluid" width="819" height="819" style="max-height: 260px; object-fit: contain;">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="info-card h-100">
                    <h2 class="h4 fw-bold mb-3">Наша миссия</h2>
                    <p class="text-muted">
                        T-MARKET — собственный интернет-магазин для покупателей Кыргызстана. Мы собираем в одном
                        каталоге электронику, одежду и обувь, товары для дома, красоты и детей, чтобы нужные покупки
                        было удобно находить и заказывать в пару кликов. Работаем с доставкой до пункта выдачи
                        по всем областям КР и оплатой после обработки заказа.
                    </p>

                    <h2 class="h5 fw-bold mt-4 mb-3">Что мы предлагаем</h2>
                    <ul class="info-list">
                        <li><i class="bi bi-truck text-success"></i><span>Доставка по всей территории Кыргызстана — в города и районы всех областей.</span></li>
                        <li><i class="bi bi-cash-coin text-success"></i><span>Оплата после обработки заказа.</span></li>
                        <li><i class="bi bi-shop text-success"></i><span>Понятный каталог: фото, характеристики, наличие и актуальные цены на каждый товар.</span></li>
                        <li><i class="bi bi-telegram text-success"></i><span>Заказы и обращения покупателей оперативно поступают менеджеру в Telegram.</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="info-card h-100">
                    <h2 class="h5 fw-bold mb-3">Для покупателей</h2>
                    <p class="text-muted mb-0">
                        В каталоге представлены электроника, одежда и обувь, товары для дома и сада, красота и здоровье,
                        детские товары, бытовая техника, автотовары, канцтовары и многое другое. Добавляйте товары
                        в избранное, собирайте корзину и оформляйте заказ в несколько кликов.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card h-100">
                    <h2 class="h5 fw-bold mb-3">Как мы работаем</h2>
                    <p class="text-muted mb-0">
                        Мы сами отвечаем за ассортимент, цены и сервис: подтверждаем заказ в Telegram, подбираем
                        удобный пункт выдачи и остаёмся на связи до получения покупки. Если нужна помощь с выбором
                        или заказом — напишите нам через поддержку.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
