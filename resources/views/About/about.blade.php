@extends('main')

@section('title', 'О нас — T-MARKET Кыргызстан')
@section('meta_description', 'T-MARKET — онлайн-маркетплейс Кыргызстана: товары от местных продавцов, доставка по всем областям и оплата при получении.')
@section('canonical', url('/about'))

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'О нас']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">О T-MARKET</h1>
                <p class="page-subtitle">Онлайн-маркетплейс для покупателей и продавцов Кыргызстана.</p>
            </div>
            <a href="{{ url('/catalog') }}" class="btn btn-brand">Перейти в каталог</a>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="info-card h-100 d-flex align-items-center justify-content-center bg-white">
                    <img src="/icon/logo-test.png" alt="T-MARKET" class="img-fluid" style="max-height: 260px; object-fit: contain;">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="info-card h-100">
                    <h2 class="h4 fw-bold mb-3">Наша миссия</h2>
                    <p class="text-muted">
                        T-MARKET помогает покупателям Кыргызстана удобно заказывать товары из разных категорий,
                        а продавцам — быстро размещать продукцию и находить клиентов по всей республике.
                        Мы работаем с доставкой во все области КР и оплатой при получении заказа.
                    </p>

                    <h2 class="h5 fw-bold mt-4 mb-3">Что мы предлагаем</h2>
                    <ul class="info-list">
                        <li><i class="bi bi-truck text-success"></i><span>Доставка по всей территории Кыргызстана — в города и районы всех областей.</span></li>
                        <li><i class="bi bi-cash-coin text-success"></i><span>Оплата при получении — без предоплаты и онлайн-платежей.</span></li>
                        <li><i class="bi bi-shop text-success"></i><span>Удобный кабинет продавца: добавление товаров, фото, характеристик и остатков.</span></li>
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
                    <h2 class="h5 fw-bold mb-3">Для продавцов</h2>
                    <p class="text-muted mb-0">
                        Зарегистрируйтесь, получите магазин в личном кабинете и публикуйте товары с фотографиями,
                        ценами и характеристиками. Заявки покупателей приходят менеджеру, что упрощает обработку
                        заказов и обратную связь.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
