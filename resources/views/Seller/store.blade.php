@extends('main')

@section('title', 'Настройки магазина — панель продавца T-MARKET')
@section('meta_description', 'Настройте описание магазина, сроки обработки заказа и Telegram уведомления.')
@section('canonical', url('/seller/store'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет', 'url' => url('/profile')], ['name' => 'Панель продавца', 'url' => route('seller.dashboard')], ['name' => 'Настройки магазина']]])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush
    <main class="tm-redesign tm-seller-page"><a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a><div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
        <header class="tm-seller-head"><div class="tm-seller-head__copy"><a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Обзор</a><p class="tm-seller-shop">{{ $shop->shop_name }}</p><h1 class="tm-display">Настройки магазина</h1><p class="tm-lead">Эти данные задают сроки и описание вашего магазина.</p></div></header>
        @include('Seller.partials.nav', ['sellerNavActive' => 'store'])
        @if(session('seller_success'))<div class="tm-seller-notice" role="status">@include('Partials.icon', ['name' => 'check-circle', 'size' => 18]) {{ session('seller_success') }}</div>@endif
        @php $storeErrors = session('errors'); @endphp
        @if($storeErrors && $storeErrors->any())<div class="tm-seller-errors" role="alert"><strong>Проверьте данные</strong><ul>@foreach($storeErrors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="tm-seller-form tm-seller-store-form" method="POST" action="{{ route('seller.store.update') }}">@csrf @method('PUT')
            <section class="tm-seller-form-section"><div class="tm-seller-form-section__head"><span class="tm-seller-form-section__index">01</span><div><h2>Профиль магазина</h2><p>Название и описание видны покупателям, когда витрины магазинов включены.</p></div></div>
                <label class="tm-seller-field"><span>Название магазина <b aria-hidden="true">*</b></span><input class="tm-input" name="shop_name" maxlength="255" required value="{{ old('shop_name', $shop->shop_name) }}"></label>
                <label class="tm-seller-field"><span>Описание на русском</span><textarea class="tm-input tm-seller-textarea" name="description" rows="5" maxlength="4000">{{ old('description', $shop->description) }}</textarea><small>Расскажите, какие товары и условия предлагает магазин.</small></label>
                <label class="tm-seller-field"><span>Описание на кыргызском</span><textarea class="tm-input tm-seller-textarea" name="description_ky" rows="4" maxlength="4000">{{ old('description_ky', $shop->description_ky) }}</textarea></label>
                <label class="tm-seller-field"><span>Контактный телефон магазина</span><input class="tm-input" type="tel" name="shop_phone" maxlength="32" value="{{ old('shop_phone', $shop->shop_phone) }}" placeholder="+996 …"><small>Телефон можно использовать для связи с покупателями по заказам.</small></label>
            </section>
            <section class="tm-seller-form-section"><div class="tm-seller-form-section__head"><span class="tm-seller-form-section__index">02</span><div><h2>Сроки заказа</h2><p>Показываются в панели как контрольные сроки обработки и доставки.</p></div></div>
                <div class="tm-seller-field-grid"><label class="tm-seller-field"><span>Подготовка и отправка, дней</span><input class="tm-input" type="number" name="processing_days" min="1" max="30" required value="{{ old('processing_days', $shop->processing_days ?: 2) }}"></label><label class="tm-seller-field"><span>Доставка после отправки, дней</span><input class="tm-input" type="number" name="delivery_days" min="1" max="60" required value="{{ old('delivery_days', $shop->delivery_days ?: 7) }}"></label></div>
                <p class="tm-seller-form-hint">Срок сохраняется в заказе при оформлении. Изменение настройки не переписывает обещанные даты уже созданных заказов.</p>
            </section>
            <section class="tm-seller-form-section"><div class="tm-seller-form-section__head"><span class="tm-seller-form-section__index">03</span><div><h2>Telegram уведомления</h2><p>Уведомления о новых заказах и изменении статуса будут приходить в этот чат.</p></div></div>
                <label class="tm-seller-field"><span>ID личного чата или группы</span><input class="tm-input" inputmode="numeric" name="telegram_chat_id" maxlength="64" value="{{ old('telegram_chat_id', $shop->telegram_chat_id) }}" placeholder="Например, -1001234567890"><small>Добавьте бота в чат и укажите его числовой ID. Если оставить пустым, статусы заказов придут в существующий Telegram-чат магазина.</small></label>
            </section>
            <div class="tm-seller-form-actions"><a class="tm-btn tm-btn--ghost" href="{{ route('seller.dashboard') }}">Отмена</a><button class="tm-btn tm-btn--primary" type="submit">@include('Partials.icon', ['name' => 'check', 'size' => 17]) Сохранить настройки</button></div>
        </form>
    </div></main>
@endsection
