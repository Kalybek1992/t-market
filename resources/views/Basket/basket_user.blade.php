@extends('main')

@section('title', 'Корзина — T-MARKET Кыргызстан')
@section('meta_description', 'Корзина покупателя T-MARKET. Проверьте состав заказа, количество товаров и оформите доставку по Кыргызстану с оплатой после обработки заказа.')
@section('canonical', url('/cart'))
@section('robots', 'noindex, follow')

@section('content')
    @php
        $isAuthed = !empty($user);
        // TODO: временно отключено — стоимость и район доставки по списку городов (prise_delivery) не используем.
        // $deliveryCost = $isAuthed ? (int) ($user->prise_delivery ?? 0) : 0;
        // $deliveryDistrict = $isAuthed ? trim((string) ($user->districts_name ?? '')) : '';
        $deliveryCost = 0;
        $deliveryDistrict = '';

        $recipientName = $isAuthed ? trim((string) ($user->name ?? '')) : '';
        $recipientPhone = $isAuthed ? format_display_phone($user->phone ?? '') : '';
        $recipientRegion = $isAuthed ? trim((string) ($user->regions_name ?? '')) : '';
        $recipientDistrict = $isAuthed ? trim((string) ($user->districts_name ?? '')) : '';
        $recipientAddressLine = $isAuthed ? trim((string) ($user->address ?? '')) : '';
        $recipientAddress = implode(', ', array_filter(
            [$recipientRegion, $recipientDistrict, $recipientAddressLine],
            static fn ($part) => $part !== ''
        ));
    @endphp

    @include('Partials.breadcrumbs', ['items' => [['name' => 'Корзина']]])

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <div class="tm-redesign tm-page-cart"
         data-cart-root
         data-authenticated="{{ $isAuthed ? '1' : '0' }}"
         data-delivery-cost="{{ $deliveryCost }}">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            @component('Partials.profile_cabinet', ['active' => 'cart'])
            <header class="tm-page-head tm-reveal">
                <div>
                    <h1 class="tm-display">Корзина</h1>
                    <p class="tm-lead">Проверьте товары и оформите заказ — оплата после обработки заказа.</p>
                </div>
                <div class="tm-page-head__actions">
                    <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--secondary">
                        @include('Partials.icon', ['name' => 'arrow-left', 'size' => 16])
                        Продолжить покупки
                    </a>
                    @if($products)
                        <button type="button" id="clearCartBtn" class="tm-btn tm-btn--ghost tm-cart-clear-btn">
                            @include('Partials.icon', ['name' => 'trash', 'size' => 16])
                            Очистить корзину
                        </button>
                    @endif
                </div>
            </header>

            @if(!$total_amount || !$products)
                <article class="tm-bezel tm-bezel--soft tm-reveal">
                    <div class="tm-bezel__inner">
                        <div class="tm-empty">
                            <span class="tm-empty__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'cart', 'size' => 24])</span>
                            <h3>Ваша корзина пуста</h3>
                            <p>Добавьте товары из каталога — здесь появится состав заказа, стоимость и оформление в пару кликов.</p>
                            <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--primary">
                                Перейти в каталог
                                <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                            </a>
                        </div>
                    </div>
                </article>
            @else
                <div class="tm-cart-layout">
                    <div class="tm-cart-main">
                        <article class="tm-bezel tm-reveal">
                            <div class="tm-bezel__inner">
                                <div class="tm-panel-head">
                                    <div>
                                        <h2>Товары в заказе</h2>
                                        <p>{{ $products_count }} {{ plural_ru($products_count, 'товар', 'товара', 'товаров') }} · {{ count($products) }} {{ plural_ru(count($products), 'позиция', 'позиции', 'позиций') }}</p>
                                    </div>
                                </div>

                                <div class="tm-note tm-note--error tm-cart-stock-error" id="cartStockError" role="alert" hidden>
                                    @include('Partials.icon', ['name' => 'alert-circle'])
                                    <span id="cartStockErrorText"></span>
                                </div>

                                <div class="tm-cart-list">
                                    @foreach($products as $product)
                                        @php
                                            $images = json_decode($product->image_urls ?? '[]', true);
                                            if (is_string($images)) {
                                                $images = json_decode($images, true);
                                            }
                                            if (!is_array($images) || count($images) === 0) {
                                                $images = ['/image/TestProductImg/product-test.png'];
                                            }
                                            $attrs = json_decode($product->attributes ?? '{}', true);
                                            if (is_string($attrs)) {
                                                $attrs = json_decode($attrs, true);
                                            }
                                            if (!is_array($attrs)) {
                                                $attrs = [];
                                            }
                                            $stockQty = max(0, (int) ($product->stock_quantity ?? 0));
                                        @endphp
                                        <article class="tm-cart-item" data-cart-item="{{ $product->id }}">
                                            <a href="{{ product_path($product) }}" class="tm-cart-item__image">
                                                <img src="{{ $images[0] }}" alt="{{ $product->name }}" width="104" height="104" loading="lazy">
                                            </a>
                                            <div class="tm-cart-item__body">
                                                <div class="tm-cart-item__top">
                                                    <div class="tm-cart-item__title-wrap">
                                                        <a class="tm-cart-item__title" href="{{ product_path($product) }}">{{ $product->name }}</a>
                                                        <span class="tm-cart-item__rating">
                                                            <img src="/icon/star-gold.svg" alt="" width="13" height="13">
                                                            {{ number_format($product->rating ?? 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <div class="tm-cart-item__actions">
                                                        <a class="tm-cart-item__ask"
                                                           href="{{ support_question_url($product) }}"
                                                           aria-label="Задать вопрос по товару"
                                                           title="Задать вопрос по товару">
                                                            @include('Partials.icon', ['name' => 'support', 'size' => 17])
                                                            <span class="tm-cart-item__ask-label">Задать вопрос</span>
                                                        </a>
                                                        <button type="button"
                                                                class="tm-cart-item__remove remove-item"
                                                                data-id="{{ $product->id }}"
                                                                aria-label="Удалить товар"
                                                                title="Удалить товар">
                                                            @include('Partials.icon', ['name' => 'trash', 'size' => 17])
                                                        </button>
                                                    </div>
                                                </div>

                                                @if($attrs)
                                                    @php
                                                        $attrChips = [];
                                                        foreach ($attrs as $attrName => $attrValue) {
                                                            $localizedValue = is_array($attrValue) ? implode(', ', array_map('tr', $attrValue)) : tr((string) $attrValue);
                                                            $attrChips[] = trim(tr($attrName) . ': ' . $localizedValue);
                                                        }
                                                        $headAttrs = array_slice($attrChips, 0, 3);
                                                        $moreAttrs = array_slice($attrChips, 3);
                                                    @endphp
                                                    <div class="tm-cart-item__attrs">
                                                        @foreach($headAttrs as $chip)
                                                            <span class="tm-cart-chip">{{ $chip }}</span>
                                                        @endforeach
                                                        @if($moreAttrs)
                                                            <details class="tm-cart-more">
                                                                <summary class="tm-cart-chip tm-cart-chip--more">
                                                                    <span class="tm-cart-more__closed">Ещё {{ count($moreAttrs) }}</span>
                                                                    <span class="tm-cart-more__open">Свернуть</span>
                                                                </summary>
                                                                <span class="tm-cart-more__list">
                                                                    @foreach($moreAttrs as $chip)
                                                                        <span class="tm-cart-chip">{{ $chip }}</span>
                                                                    @endforeach
                                                                </span>
                                                            </details>
                                                        @endif
                                                    </div>
                                                @endif

                                                <p class="tm-cart-item__desc">{{ \Illuminate\Support\Str::limit(product_description($product), 140) }}</p>
                                                <p class="tm-cart-item__stock{{ $stockQty > 0 ? '' : ' is-out' }}">
                                                    @if($stockQty > 0)
                                                        В наличии: {{ $stockQty }} шт.
                                                    @else
                                                        Нет в наличии
                                                    @endif
                                                </p>

                                                <div class="tm-cart-item__foot">
                                                    <div class="tm-cart-qty" role="group" aria-label="Количество товара">
                                                        <button type="button"
                                                                class="tm-cart-qty__btn"
                                                                data-qty-action="-1"
                                                                data-product-id="{{ $product->id }}"
                                                                aria-label="Уменьшить количество">
                                                            @include('Partials.icon', ['name' => 'minus', 'size' => 15])
                                                        </button>
                                                        <input class="tm-cart-qty__input"
                                                               id="qty-{{ $product->id }}"
                                                               type="text"
                                                               value="{{ $product->quantity }}"
                                                               readonly
                                                               aria-label="Количество">
                                                        <button type="button"
                                                                class="tm-cart-qty__btn"
                                                                data-qty-action="1"
                                                                data-product-id="{{ $product->id }}"
                                                                aria-label="Увеличить количество">
                                                            @include('Partials.icon', ['name' => 'plus', 'size' => 15])
                                                        </button>
                                                    </div>
                                                    <div class="tm-cart-item__price"
                                                         id="price-{{ $product->id }}"
                                                         data-price="{{ product_current_price($product) }}">
                                                        {{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }} KGS
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    </div>

                    <aside class="tm-cart-side" aria-label="Итог заказа">
                        <div class="tm-bezel tm-bezel--sticky tm-reveal">
                            <div class="tm-bezel__inner tm-cart-summary">
                                <div class="tm-panel-head">
                                    <div>
                                        <h2>Ваш заказ</h2>
                                        <p>Остался один шаг до оформления</p>
                                    </div>
                                </div>

                                @if($isAuthed)
                                    <div class="tm-cart-recipient">
                                        <div class="tm-cart-recipient__head">
                                            <span class="tm-cart-recipient__label">Получатель</span>
                                            <a href="{{ url('/profile/settings') }}" class="tm-cart-recipient__edit">Изменить в настройках</a>
                                        </div>
                                        <dl class="tm-cart-recipient__list">
                                            <div>
                                                <dt>Имя</dt>
                                                <dd>{{ $recipientName !== '' ? $recipientName : 'Не указано' }}</dd>
                                            </div>
                                            <div>
                                                <dt>Телефон</dt>
                                                <dd>{{ $recipientPhone !== '' ? $recipientPhone : 'Не указан' }}</dd>
                                            </div>
                                            <div>
                                                <dt>Адрес</dt>
                                                <dd>{{ $recipientAddress !== '' ? $recipientAddress : 'Не указан' }}</dd>
                                            </div>
                                        </dl>
                                    </div>
                                @endif

                                <dl class="tm-summary-list">
                                    <div>
                                        <dt>Товары <span data-cart-count-label>{{ $products_count }} шт.</span></dt>
                                        <dd id="cart-subtotal">{{ number_format($total_amount, 0, ',', ' ') }} KGS</dd>
                                    </div>
                                    {{-- TODO: временно отключено — строка доставки с районом и ценой по городу скрыта.
                                    <div>
                                        <dt>
                                            Доставка
                                            @if($isAuthed && $deliveryDistrict !== '')
                                                <span>{{ $deliveryDistrict }}</span>
                                            @endif
                                        </dt>
                                        <dd id="cart-delivery">
                                            @if($isAuthed)
                                                {{ number_format($deliveryCost, 0, ',', ' ') }} KGS
                                            @else
                                                <span class="tm-cart-delivery-note">После входа</span>
                                            @endif
                                        </dd>
                                    </div>
                                    --}}
                                    <div class="tm-summary-total">
                                        <dt>{{ $isAuthed ? 'К оплате' : 'Итого' }}</dt>
                                        <dd id="cart-total">{{ number_format($total_amount + $deliveryCost, 0, ',', ' ') }} KGS</dd>
                                    </div>
                                </dl>

                                <div class="tm-note tm-note--error tm-cart-order-error" id="cartOrderError" role="alert" hidden>
                                    @include('Partials.icon', ['name' => 'alert-circle'])
                                    <span id="cartOrderErrorText">Не удалось оформить заказ. Проверьте соединение и попробуйте ещё раз.</span>
                                </div>

                                @if($isAuthed)
                                    <button type="button" id="orderButton" class="tm-btn tm-btn--primary tm-btn--wide tm-cart-order-btn">
                                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                                        <span class="tm-btn__label">Оформить заказ</span>
                                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                    </button>
                                    <p class="tm-cart-payment-note">
                                        @include('Partials.icon', ['name' => 'shield-check', 'size' => 15])
                                        Оплата после обработки заказа. После оформления менеджер позвонит и уточнит детали заказа.
                                    </p>
                                @else
                                    <div class="tm-cart-auth-actions">
                                        <a href="{{ url('/login') }}" class="tm-btn tm-btn--primary tm-btn--wide">
                                            Войти и оформить заказ
                                            <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                        </a>
                                        <a href="{{ url('/register') }}" class="tm-btn tm-btn--secondary tm-btn--wide">Зарегистрироваться</a>
                                    </div>
                                    <p class="tm-cart-payment-note">
                                        @include('Partials.icon', ['name' => 'info', 'size' => 15])
                                        Товары сохранятся в корзине после входа или регистрации.
                                    </p>
                                @endif

                                <ul class="tm-cart-perks">
                                    <li>
                                        <span class="tm-cart-perks__icon">@include('Partials.icon', ['name' => 'wallet', 'size' => 16])</span>
                                        <span><b>Оплата после обработки заказа</b><small>Мы свяжемся с вами для подтверждения деталей</small></span>
                                    </li>
                                    <li>
                                        <span class="tm-cart-perks__icon">@include('Partials.icon', ['name' => 'truck', 'size' => 16])</span>
                                        <span><b>Доставка по Кыргызстану</b><small>{{-- TODO: временно скрыто «Тариф по вашему району» — тарифы по городам отключены --}}Условия уточнит менеджер</small></span>
                                    </li>
                                    <li>
                                        <span class="tm-cart-perks__icon">@include('Partials.icon', ['name' => 'support', 'size' => 16])</span>
                                        <span><b>Поддержка на связи</b><small>Поможем с заказом</small></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif

            <div data-cart-empty-after hidden>
                <article class="tm-bezel tm-bezel--soft">
                    <div class="tm-bezel__inner">
                        <div class="tm-empty">
                            <span class="tm-empty__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'check-circle', 'size' => 24])</span>
                            <h3>Заказ оформлен, корзина пуста</h3>
                            <p>Статус и детали заказа уже доступны в разделе «Мои заказы». Менеджер свяжется с вами по указанному телефону.</p>
                            <a href="{{ url('/orders') }}" class="tm-btn tm-btn--primary">
                                Мои заказы
                                <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
            @endcomponent
        </div>

        <!-- Подтверждение очистки корзины -->
        <dialog class="tm-dialog tm-dialog--compact" id="clearCartDialog" aria-labelledby="clearCartTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <h2 id="clearCartTitle">Очистить корзину?</h2>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Все товары будут удалены из корзины. Это действие нельзя отменить.</p>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="button" class="tm-btn tm-btn--danger" id="confirmClearCartBtn">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" data-clear-label>Очистить</span>
                    </button>
                </div>
            </div>
        </dialog>

        <!-- Успешное оформление заказа -->
        <dialog class="tm-dialog tm-dialog--compact" id="successModal" aria-labelledby="successModalLabel">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div class="tm-success-head">
                        <span class="tm-success-icon" aria-hidden="true">
                            @include('Partials.icon', ['name' => 'check-circle', 'size' => 24])
                        </span>
                        <h2 id="successModalLabel">Заказ оформлен</h2>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Ваш заказ успешно оформлен! Мы свяжемся с вами по указанному телефону, чтобы уточнить детали доставки.</p>
                    <div class="tm-dialog__summary">
                        <span>Статус заказа</span>
                        <strong>Заказ в обработке</strong>
                    </div>
                    <p class="tm-dialog__lead">Статус и детали появятся в разделе «Мои заказы».</p>
                </div>
                <div class="tm-dialog__foot">
                    <a href="{{ url('/') }}" class="tm-btn tm-btn--ghost">На главную</a>
                    <a href="{{ url('/orders') }}" class="tm-btn tm-btn--primary">
                        Мои заказы
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </a>
                </div>
            </div>
        </dialog>

    @if($isAuthed)
        <dialog class="tm-dialog tm-dialog--compact tm-cart-confirm-dialog" id="cartConfirmDialog" aria-labelledby="cartConfirmTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="cartConfirmTitle">Подтвердите заказ</h2>
                        <p class="tm-cart-confirm__sub">Проверьте получателя, состав и сумму перед оформлением.</p>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <div class="tm-cart-confirm__section">
                        <div class="tm-cart-confirm__section-head">
                            <span class="tm-cart-confirm__label">Получатель</span>
                            <a href="{{ url('/profile/settings') }}" class="tm-cart-recipient__edit">Изменить в настройках</a>
                        </div>
                        <dl class="tm-cart-confirm__recipient">
                            <div>
                                <dt>Имя</dt>
                                <dd>{{ $recipientName !== '' ? $recipientName : 'Не указано' }}</dd>
                            </div>
                            <div>
                                <dt>Телефон</dt>
                                <dd>{{ $recipientPhone !== '' ? $recipientPhone : 'Не указан' }}</dd>
                            </div>
                            <div>
                                <dt>Адрес</dt>
                                <dd>{{ $recipientAddress !== '' ? $recipientAddress : 'Не указан' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="tm-cart-confirm__section">
                        <span class="tm-cart-confirm__label">Пункт выдачи</span>
                        <p class="tm-cart-confirm__pickup">Подберёт менеджер по вашему адресу</p>
                    </div>

                    <div class="tm-cart-confirm__section">
                        <span class="tm-cart-confirm__label">Состав заказа</span>
                        <ul class="tm-cart-confirm__items">
                            @foreach($products as $product)
                                <li class="tm-cart-confirm__item" data-confirm-item="{{ $product->id }}">
                                    <span class="tm-cart-confirm__item-name">{{ $product->name }}</span>
                                    <span class="tm-cart-confirm__item-qty" data-confirm-qty>{{ $product->quantity }} шт.</span>
                                    <span class="tm-cart-confirm__item-price" data-confirm-price>{{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }} KGS</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tm-cart-confirm__section tm-cart-confirm__totals">
                        <dl class="tm-summary-list">
                            <div>
                                <dt>Товары <span data-confirm-count>{{ $products_count }} шт.</span></dt>
                                <dd data-confirm-subtotal>{{ number_format($total_amount, 0, ',', ' ') }} KGS</dd>
                            </div>
                            <div class="tm-summary-total">
                                <dt>К оплате</dt>
                                <dd data-confirm-total>{{ number_format($total_amount + $deliveryCost, 0, ',', ' ') }} KGS</dd>
                            </div>
                        </dl>
                        <p class="tm-cart-confirm__note">Оплата после обработки заказа. Стоимость доставки и условия получения подтвердит менеджер.</p>
                    </div>

                    <div class="tm-note tm-note--error tm-cart-confirm__error" id="cartConfirmError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span id="cartConfirmErrorText"></span>
                    </div>
                </div>
                <div class="tm-dialog__foot tm-cart-confirm__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Вернуться в корзину</button>
                    <button type="button" class="tm-btn tm-btn--primary" id="confirmOrderButton">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" id="confirmOrderButtonLabel">Подтвердить заказ</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </div>
        </dialog>
    @endif
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261240a" defer></script>
    <script src="{{ asset('js/tmarket-cart.js') }}?v=20261238a" defer></script>
@endsection
