@extends('main')

@section('title', 'Доставка и оплата — T-MARKET Кыргызстан')
@section('meta_description', 'Карго-доставка товаров из Китая до пункта выдачи в Кыргызстане, отслеживание заказа и поддержка в T-MARKET.')

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Доставка и оплата']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">Доставка и оплата</h1>
                <p class="page-subtitle">Карго-доставка товаров из Китая до пункта выдачи по всем областям Кыргызстана: от Бишкека и Оша до отдалённых районов. Статус заказа — в личном кабинете.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="info-card">
                    <h2 class="h4 fw-bold mb-3">Карго-доставка из Китая до пункта выдачи</h2>
                    <ul class="info-list">
                        <li><i class="bi bi-truck text-success"></i><span>Заказываем и собираем товары в Китае, затем организуем карго-доставку до пункта выдачи в Кыргызстане. Доставка доступна во все области и районы Кыргызской Республики: Чуйская, Ошская, Джалал-Абадская, Иссык-Кульская, Нарынская, Баткенская и Таласская области, а также города Бишкек и Ош.</span></li>
                        <li><i class="bi bi-clock text-success"></i><span>Доставка до пункта выдачи занимает 2–7 рабочих дней; точный срок зависит от товара и региона. После оформления заказа менеджер свяжется с вами и подтвердит детали.</span></li>
                        <li><i class="bi bi-cash-coin text-success"></i><span>Стоимость доставки до пункта выдачи рассчитывается индивидуально по выбранному району. Точную сумму и условия подтвердит менеджер при оформлении заказа.</span></li>
                        <li><i class="bi bi-box-seam text-success"></i><span>Перед отправкой проверяем комплектность и упаковку товара. Этапы обработки, отправки и доставки отображаются в личном кабинете и уведомлениях.</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="info-card h-100">
                    <h2 class="h4 fw-bold mb-3">Оплата и подтверждение</h2>
                    <p class="text-muted mb-3">После оформления заказа менеджер связывается с покупателем, подтверждает состав заказа, сроки доставки до пункта выдачи и детали заказа. Оплата после обработки заказа.</p>
                    <ul class="info-list mb-0">
                        <li><i class="bi bi-telegram text-success"></i><span>После оформления заказ передаётся менеджеру в Telegram. Мы связываемся с покупателем по указанному телефону и подсказываем дальнейшие шаги.</span></li>
                        <li><i class="bi bi-headset text-success"></i><span>Если появятся вопросы по товару, срокам или статусу заказа — служба поддержки T-MARKET на связи.</span></li>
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
                        <p class="text-muted mb-0">Добавьте товары в корзину или оформите быстрый заказ со страницы товара — в пару кликов.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <h3 class="h6 fw-bold">Укажите контакты</h3>
                        <p class="text-muted mb-0">Войдите в аккаунт или зарегистрируйтесь, укажите область, район и контактные данные.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <h3 class="h6 fw-bold">Подтвердите заказ</h3>
                        <p class="text-muted mb-0">Заказ поступит менеджеру в Telegram. Мы позвоним, уточним детали и пункт выдачи. Статус появится в личном кабинете и уведомлениях.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
