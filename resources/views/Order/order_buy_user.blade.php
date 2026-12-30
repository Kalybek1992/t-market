@extends('main')

@section('title', 'Оформление заказа — T-MARKET Кыргызстан')
@section('meta_description', 'Оформление заказа в T-MARKET: проверьте состав, данные получателя и подтвердите заказ. Оплата после обработки заказа, доставка по Кыргызстану.')
@section('canonical', url('/checkout/product'))
@section('robots', 'noindex, nofollow')

@section('content')
    @php
        $formatCheckoutPhone = static function ($phone) {
            $digits = preg_replace('/\D+/', '', (string) $phone);
            if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
                $digits = substr($digits, -9);
            }
            $digits = substr($digits, 0, 9);
            $out = '+996';
            if (strlen($digits) > 0) $out .= ' (' . substr($digits, 0, 3);
            if (strlen($digits) >= 3) $out .= ')';
            if (strlen($digits) > 3) $out .= ' ' . substr($digits, 3, 2);
            if (strlen($digits) > 5) $out .= '-' . substr($digits, 5, 2);
            if (strlen($digits) > 7) $out .= '-' . substr($digits, 7, 2);
            return $out;
        };

        $productImages = json_decode($product->image_urls ?? '[]', true);
        if (is_string($productImages)) {
            $productImages = json_decode($productImages, true);
        }
        $productImage = (is_array($productImages) && count($productImages) > 0)
            ? $productImages[0]
            : '/image/TestProductImg/product-test.png';

        $decodedAttributes = json_decode($product->attributes ?? '{}', true);
        if (!is_array($decodedAttributes)) {
            $decodedAttributes = [];
        }

        $attributeSummaryParts = [];
        $orderProperties = [];
        foreach ($decodedAttributes as $attrName => $attrValue) {
            if (is_array($attrValue)) {
                continue;
            }
            $displayValue = trim((string) $attrValue);
            if ($displayValue === '') {
                continue;
            }
            $attributeSummaryParts[] = tr($attrName) . ': ' . tr($displayValue);
            $orderProperties[$attrName] = $displayValue;
        }
        $attributeSummary = $attributeSummaryParts ? implode(' · ', $attributeSummaryParts) : tr('Характеристики уточнит менеджер');

        $productPrice = product_current_price($product);
        $productStock = max(0, (int) ($product->quantity ?? 0));
        $quantity = max(1, (int) ($products_count ?? 1));
        $goodsTotal = $productPrice * $quantity;
        // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не сохраняем.
        // $deliveryCost = (float) ($user->prise_delivery ?? 0);
        // $grandTotal = $goodsTotal + $deliveryCost;
        $deliveryCost = 0.0;
        $grandTotal = $goodsTotal + $deliveryCost;

        $checkoutPhone = $formatCheckoutPhone($user->phone ?? '');
        $buildCheckoutAddress = static function ($user) {
            // TODO: временно отключено — область/район в адресе не показываем, пока список городов и тарифы неактуальны.
            // $region = trim((string) ($user->regions_name ?? ''));
            // $district = trim((string) ($user->districts_name ?? ''));
            $address = trim((string) ($user->address ?? ''));
            $parts = [];
            // if ($region !== '' && ($address === '' || mb_stripos($address, $region) === false)) {
            //     $parts[] = $region;
            // }
            // if ($district !== '' && ($address === '' || mb_stripos($address, $district) === false)) {
            //     $parts[] = $district;
            // }
            if ($address !== '') {
                $parts[] = $address;
            }
            return $parts ? implode(', ', $parts) : '';
        };
        $checkoutRegion = trim((string) ($user->regions_name ?? '')) ?: 'Не указана';
        $checkoutDistrict = trim((string) ($user->districts_name ?? '')) ?: 'Не указан';
        $checkoutAddress = $buildCheckoutAddress($user ?? new stdClass()) ?: 'Укажите адрес получателя в профиле';
        $showShops = (bool) config('tmarket.show_shops', false);
        $sellerName = $showShops
            ? (shop_data((int) $product->shop_id)['name'] ?? 'T-MARKET Официальный')
            : null;
        $productUrl = url(product_path($product));
    @endphp

    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Корзина', 'url' => url('/cart')],
            ['name' => 'Оформление заказа'],
        ],
    ])

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <div class="tm-redesign tm-page-order">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <header class="tm-page-head tm-reveal">
                <div>
                    <h1 class="tm-display">Оформление заказа</h1>
                    <p class="tm-lead">Проверьте состав и данные получателя. Заказ уйдёт менеджеру в Telegram — оплата после обработки заказа.</p>
                </div>
                <div class="tm-page-head__actions">
                    <a href="{{ url('/cart') }}" class="tm-btn tm-btn--secondary">
                        @include('Partials.icon', ['name' => 'arrow-left', 'size' => 16])
                        В корзину
                    </a>
                </div>
            </header>

            <div class="tm-checkout-grid"
                 data-product-id="{{ $product->id ?? '' }}"
                 data-unit-price="{{ $productPrice }}"
                 data-max-stock="{{ $productStock }}"
                 data-delivery-cost="{{ $deliveryCost }}"
                 data-order-properties="{{ json_encode($orderProperties, JSON_UNESCAPED_UNICODE) }}">
                <div class="tm-checkout-main">
                    <article class="tm-bezel tm-reveal">
                        <div class="tm-bezel__inner">
                            <div class="tm-panel-head">
                                <div>
                                    <h2>Товар</h2>
                                    <p>Проверьте количество перед оформлением</p>
                                </div>
                                <span class="tm-muted">1 позиция</span>
                            </div>

                            <div class="tm-order-item">
                                <img class="tm-order-item__image" src="{{ asset($productImage) }}" alt="{{ $product->name ?? 'Товар' }}" width="112" height="112">

                                <div class="tm-order-item__info">
                                    <a class="tm-order-item__name" href="{{ $productUrl }}">{{ $product->name ?? 'Товар' }}</a>
                                    <p class="tm-order-item__attrs">{{ $attributeSummary }}</p>
                                    @if($showShops && $sellerName)
                                        <p class="tm-order-item__seller">Магазин: <strong>{{ $sellerName }}</strong></p>
                                    @endif
                                    <p class="tm-order-item__stock">{{ $productStock > 0 ? 'В наличии: ' . $productStock . ' шт.' : 'Нет в наличии' }}</p>

                                    <div class="tm-qty" data-qty role="group" aria-label="Количество товара">
                                        <button type="button" class="tm-qty__btn" data-qty-dec aria-label="Уменьшить количество">
                                            @include('Partials.icon', ['name' => 'minus'])
                                        </button>
                                        <output class="tm-qty__value" data-qty-value aria-live="polite">{{ $quantity }}</output>
                                        <button type="button" class="tm-qty__btn" data-qty-inc aria-label="Увеличить количество">
                                            @include('Partials.icon', ['name' => 'plus'])
                                        </button>
                                    </div>
                                </div>

                                <div class="tm-order-item__price" data-item-price aria-live="polite">{{ number_format($goodsTotal, 0, ',', ' ') }} KGS</div>
                            </div>
                        </div>
                    </article>

                    <article class="tm-bezel tm-reveal">
                        <div class="tm-bezel__inner">
                            <div class="tm-panel-head">
                                <div>
                                    <h2>Получатель и доставка</h2>
                                    <p>Данные из личного кабинета</p>
                                </div>
                                <a href="{{ url('/profile/settings') }}" class="tm-link">
                                    В настройки
                                    @include('Partials.icon', ['name' => 'arrow-right'])
                                </a>
                            </div>

                            <div class="tm-delivery-grid">
                                <div>
                                    <div class="tm-delivery-item__label">
                                        @include('Partials.icon', ['name' => 'phone'])
                                        Телефон
                                    </div>
                                    <div class="tm-delivery-item__value tm-delivery-item__value--phone">{{ $checkoutPhone }}</div>
                                </div>
                                <div>
                                    <div class="tm-delivery-item__label">
                                        @include('Partials.icon', ['name' => 'map-pin'])
                                        Область
                                    </div>
                                    <div class="tm-delivery-item__value">{{ $checkoutRegion }}</div>
                                </div>
                                <div>
                                    <div class="tm-delivery-item__label">
                                        @include('Partials.icon', ['name' => 'map-pin'])
                                        Район / город
                                    </div>
                                    <div class="tm-delivery-item__value">{{ $checkoutDistrict }}</div>
                                </div>
                                <div>
                                    <div class="tm-delivery-item__label">
                                        @include('Partials.icon', ['name' => 'map-pin'])
                                        Адрес получателя
                                    </div>
                                    <div class="tm-delivery-item__value">{{ $checkoutAddress }}</div>
                                </div>
                                <div class="tm-delivery-item--wide">
                                    <div class="tm-delivery-item__label">
                                        @include('Partials.icon', ['name' => 'package'])
                                        Пункт выдачи
                                    </div>
                                    <div class="tm-delivery-item__value">Подберёт менеджер по вашему адресу</div>
                                </div>
                            </div>

                            <p class="tm-note">
                                @include('Partials.icon', ['name' => 'info'])
                                Если адрес, область, район или номер изменились, обновите их в профиле — детали доставки подтвердит менеджер.
                            </p>
                        </div>
                    </article>

                    <article class="tm-bezel tm-reveal">
                        <div class="tm-bezel__inner">
                            <div class="tm-panel-head">
                                <div>
                                    <h2>Оплата</h2>
                                    <p>После обработки заказа</p>
                                </div>
                            </div>

                            <div class="tm-payment-card">
                                <span class="tm-payment-card__icon">
                                    @include('Partials.icon', ['name' => 'wallet', 'size' => 21])
                                </span>
                                <div class="tm-payment-card__body">
                                    <span class="tm-payment-card__title">Оплата после обработки заказа</span>
                                    <p class="tm-payment-card__text">После обработки заказа мы свяжемся с вами для подтверждения деталей и оплаты.</p>
                                </div>
                                <span class="tm-tag">После обработки</span>
                            </div>
                        </div>
                    </article>

                    <div class="tm-note tm-note--error" id="tmOrderError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span>Не удалось отправить заказ. Проверьте соединение и попробуйте ещё раз — данные не потеряются.</span>
                    </div>
                </div>

                <aside class="tm-checkout-side" aria-label="Итог заказа">
                    <div class="tm-bezel tm-bezel--sticky tm-reveal">
                        <div class="tm-bezel__inner tm-summary">
                            <h2>Ваш заказ</h2>

                            <dl class="tm-summary-list">
                                <div>
                                    <dt>Товары <span data-summary-qty>{{ $quantity }} шт.</span></dt>
                                    <dd data-summary-goods>{{ number_format($goodsTotal, 0, ',', ' ') }} KGS</dd>
                                </div>
                                {{-- TODO: временно отключено — строка стоимости доставки по районам/городам скрыта.
                                <div>
                                    <dt>Доставка</dt>
                                    <dd>{{ number_format($deliveryCost, 0, ',', ' ') }} KGS</dd>
                                </div>
                                --}}
                                <div class="tm-summary-total">
                                    <dt>Итого</dt>
                                    <dd data-summary-total aria-live="polite">{{ number_format($grandTotal, 0, ',', ' ') }} KGS</dd>
                                </div>
                            </dl>

                            <button type="button" class="tm-btn tm-btn--primary tm-btn--wide" data-confirm-order>
                                <span class="tm-btn__spinner" aria-hidden="true"></span>
                                <span class="tm-btn__label">Подтвердить заказ</span>
                                <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                            </button>

                            <p class="tm-summary-note">
                                @include('Partials.icon', ['name' => 'shield-check'])
                                Заказ отправится менеджеру в Telegram. Он свяжется с вами для подтверждения доставки.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <!-- Мобильная закреплённая панель итога -->
        <div class="tm-mobile-checkout" role="region" aria-label="Итог заказа">
            <div class="tm-mobile-checkout__sum">
                <span class="tm-mobile-checkout__label">Итого · <span data-summary-qty>{{ $quantity }} шт.</span></span>
                <span class="tm-mobile-checkout__total" data-mobile-total>{{ number_format($grandTotal, 0, ',', ' ') }} KGS</span>
            </div>
            <button type="button" class="tm-btn tm-btn--primary" data-confirm-order data-loading-label="Отправляем…">
                <span class="tm-btn__spinner" aria-hidden="true"></span>
                <span class="tm-btn__label">Подтвердить</span>
            </button>
        </div>

        <!-- Успешное оформление -->
        <dialog class="tm-dialog tm-dialog--compact" id="tmSuccessDialog" aria-labelledby="tmSuccessTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div class="tm-success-head">
                        <span class="tm-success-icon">
                            @include('Partials.icon', ['name' => 'check-circle', 'size' => 24])
                        </span>
                        <h2 id="tmSuccessTitle">Заказ оформлен</h2>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Менеджер получил заказ и свяжется с вами в Telegram, чтобы подтвердить детали. Оплата — после обработки заказа.</p>
                    <div class="tm-dialog__summary">
                        <span>К оплате после обработки заказа</span>
                        <strong data-success-total>{{ number_format($grandTotal, 0, ',', ' ') }} KGS</strong>
                    </div>
                    <p class="tm-dialog__lead">Состав: <span data-success-qty>{{ $quantity }} шт.</span> Статус и детали появятся в разделе «Мои заказы».</p>
                </div>
                <div class="tm-dialog__foot">
                    <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--ghost">Продолжить покупки</a>
                    <a href="{{ url('/orders') }}" class="tm-btn tm-btn--primary">
                        Мои заказы
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </a>
                </div>
            </div>
        </dialog>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261240a" defer></script>
@endsection
