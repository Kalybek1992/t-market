@extends('main')

@section('title', 'Доставка и оплата — T-MARKET Кыргызстан')
@section('meta_description', 'Условия доставки и оплаты T-MARKET в Кыргызстане: доставка по всем областям КР, стоимость по району, оплата при получении товара.')

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Доставка и оплата']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">Доставка и оплата</h1>
                <p class="page-subtitle">Работаем по всему Кыргызстану: от Бишкека и Оша до отдалённых районов областей.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="info-card">
                    <h2 class="h4 fw-bold mb-3">Доставка по Кыргызстану</h2>
                    <ul class="info-list">
                        <li><i class="bi bi-truck text-success"></i><span>Доставка осуществляется во все области и районы Кыргызской Республики: Чуйская, Ошская, Джалал-Абадская, Иссык-Кульская, Нарынская, Баткенская и Таласская области, а также города Бишкек и Ош.</span></li>
                        <li><i class="bi bi-clock text-success"></i><span>Срок доставки — от 2 до 7 рабочих дней в зависимости от региона. После оформления заказа менеджер свяжется с вами для уточнения деталей.</span></li>
                        <li><i class="bi bi-cash-coin text-success"></i><span>Стоимость доставки рассчитывается индивидуально по выбранному району: от 150 до 350 сомов. Точная сумма отображается при оформлении заказа.</span></li>
                        <li><i class="bi bi-box-seam text-success"></i><span>Перед отправкой все товары проверяются на комплектность и отсутствие повреждений.</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="info-card h-100">
                    <h2 class="h4 fw-bold mb-3">Оплата</h2>
                    <p class="text-muted mb-3">Онлайн-оплата на сайте временно не подключена — это сделано для удобства и безопасности покупателей.</p>
                    <ul class="info-list mb-0">
                        <li><i class="bi bi-credit-card-2-front text-success"></i><span><strong>Оплата при получении</strong> — наличными или переводом курьеру при вручении заказа.</span></li>
                        <li><i class="bi bi-telegram text-success"></i><span>После оформления заказ передаётся менеджеру в Telegram. Мы связываемся с покупателем по указанному телефону.</span></li>
                        <li><i class="bi bi-shield-check text-success"></i><span>Цены указаны в кыргызских сомах (KGS) и включают НДС, если применимо.</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="info-card mt-4">
            <h2 class="h4 fw-bold mb-3">Как оформить заказ</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <h3 class="h6 fw-bold">Выберите товары</h3>
                        <p class="text-muted mb-0">Добавьте товары в корзину или оформите быстрый заказ со страницы товара.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <h3 class="h6 fw-bold">Укажите контакты</h3>
                        <p class="text-muted mb-0">Войдите в аккаунт или зарегистрируйтесь, укажите область, район и адрес доставки.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <h3 class="h6 fw-bold">Подтвердите заказ</h3>
                        <p class="text-muted mb-0">Заказ поступит менеджеру в Telegram. Мы позвоним и уточним время доставки.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
