@extends('main')

@section('title', 'Мои заказы — T-MARKET')
@section('meta_description', 'История заказов покупателя T-MARKET: статусы, доставка и сумма к оплате.')
@section('canonical', url('/orders'))
@section('robots', 'noindex, follow')

@section('content')
    @php
        $formatOrderPhone = static function ($phone) {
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

        $decodeOrderImage = static function ($json) {
            $images = json_decode($json ?? '[]', true);
            if (is_string($images)) {
                $images = json_decode($images, true);
            }
            return (is_array($images) && count($images) > 0) ? $images[0] : '/image/TestProductImg/product-test.png';
        };

        $ordersList = is_array($orders ?? null) ? $orders : (array) ($orders ?? []);
        $statusMap = [
            0 => ['class' => 'processing', 'label' => 'В обработке'],
            1 => ['class' => 'transit', 'label' => 'В пути'],
            2 => ['class' => 'done', 'label' => 'Доставлен'],
            -1 => ['class' => 'cancelled', 'label' => 'Отменён'],
        ];

        $statusCounts = ['all' => count($ordersList), 'processing' => 0, 'transit' => 0, 'done' => 0, 'cancelled' => 0];
        foreach ($ordersList as $orderItem) {
            $statusKey = (int) ($orderItem->order_status ?? 0);
            $statusClass = $statusMap[$statusKey]['class'] ?? 'processing';
            if (isset($statusCounts[$statusClass])) {
                $statusCounts[$statusClass]++;
            }
        }

        $filterLabels = [
            'all' => 'Все',
            'processing' => 'В обработке',
            'transit' => 'В пути',
            'done' => 'Доставлены',
            'cancelled' => 'Отменённые',
        ];

        $recipientPhone = $formatOrderPhone($user->phone ?? '');
        $buildOrderAddress = static function ($user) {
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
        $recipientAddress = $buildOrderAddress($user ?? new stdClass()) ?: 'Адрес не указан';
    @endphp

    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Мои заказы'],
        ],
    ])

    <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261217b">

    <div class="tm-redesign tm-page-orders">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <header class="tm-page-head tm-reveal">
                <div>
                    <h1 class="tm-display">Мои заказы</h1>
                    <p class="tm-lead">История покупок со статусами, доставкой и суммой к оплате. Раскройте заказ, чтобы увидеть детали.</p>
                </div>
                <div class="tm-page-head__actions">
                    <a href="{{ url('/profile') }}" class="tm-btn tm-btn--secondary">
                        @include('Partials.icon', ['name' => 'user', 'size' => 16])
                        В профиль
                    </a>
                </div>
            </header>

            @if($ordersList)
                <article class="tm-bezel tm-bezel--soft tm-reveal">
                    <div class="tm-bezel__inner">
                        <div class="tm-filter-row" role="group" aria-label="Фильтр заказов по статусу">
                            @foreach($filterLabels as $filterKey => $filterLabel)
                                <button type="button"
                                        class="tm-filter"
                                        data-filter="{{ $filterKey }}"
                                        aria-pressed="{{ $filterKey === 'all' ? 'true' : 'false' }}">
                                    {{ $filterLabel }}
                                    <span class="tm-filter__count">{{ $statusCounts[$filterKey] ?? 0 }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="tm-orders-stack" id="tmOrdersList">
                            @foreach($ordersList as $order)
                                @php
                                    $orderStatus = (int) ($order->order_status ?? 0);
                                    $statusInfo = $statusMap[$orderStatus] ?? $statusMap[0];
                                    $orderId = $order->order_id ?? $loop->iteration;
                                    $orderDateTs = (int) ($order->order_date ?? 0);
                                    $orderDate = $orderDateTs ? date('d.m.Y', $orderDateTs) : '—';
                                    $orderTotal = $order->total_amount ?? (($order->product_price ?? 0) * ($order->quantity ?? 1));
                                    // TODO: временно отключено — стоимость доставки по районам/городам (delivery_fee) не показываем.
                                    // $orderDelivery = (float) ($order->delivery_fee ?? 0);
                                    $orderDelivery = 0.0;
                                    $orderImage = $decodeOrderImage($order->product_image ?? null);
                                    $productUrl = url(product_path(['id' => $order->product_id ?? 0, 'slug' => $order->product_slug ?? '']));
                                    $rawAttributes = $order->product_attributes ?? null;
                                    if (is_string($rawAttributes)) {
                                        $rawAttributes = json_decode($rawAttributes, true);
                                    }
                                    if (is_string($rawAttributes)) {
                                        $rawAttributes = json_decode($rawAttributes, true);
                                    }
                                    $orderAttributes = is_array($rawAttributes) ? array_filter($rawAttributes, static function ($value) {
                                        if (is_array($value)) return count($value) > 0;
                                        return $value !== null && $value !== '';
                                    }) : [];
                                @endphp

                                <details class="tm-order-detail" id="order-{{ $orderId }}" data-status="{{ $statusInfo['class'] }}">
                                    <summary>
                                        <img class="tm-order-detail__thumb" src="{{ asset($orderImage) }}" alt="{{ $order->product_name ?? 'Товар' }}" loading="lazy" width="64" height="64">
                                        <div class="tm-order-detail__main">
                                            <p class="tm-order-detail__number">
                                                <span>Заказ № {{ $orderId }}</span>
                                                <span class="tm-status tm-status--{{ $statusInfo['class'] }}">{{ $statusInfo['label'] }}</span>
                                            </p>
                                            <span class="tm-order-detail__name">{{ $order->product_name ?? 'Товар' }}</span>
                                            <p class="tm-order-detail__meta">
                                                <span>
                                                    @include('Partials.icon', ['name' => 'calendar'])
                                                    {{ $orderDate }}
                                                </span>
                                                <span>
                                                    @include('Partials.icon', ['name' => 'package'])
                                                    {{ $order->quantity ?? 1 }} шт.
                                                </span>
                                                {{-- TODO: временно отключено — строка «Доставка ... сом» по районам/городам скрыта.
                                                <span class="tm-order-detail__delivery">
                                                    @include('Partials.icon', ['name' => 'truck'])
                                                    Доставка {{ number_format($orderDelivery, 0, ',', ' ') }} сом
                                                </span>
                                                --}}
                                            </p>
                                        </div>
                                        <div class="tm-order-detail__sum">
                                            <span class="tm-order-detail__total">{{ number_format((float) $orderTotal, 0, ',', ' ') }} KGS</span>
                                        </div>
                                        <span class="tm-order-detail__chevron" aria-hidden="true">
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </span>
                                    </summary>

                                    <div class="tm-order-detail__body">
                                        <div class="tm-order-detail__grid">
                                            <div>
                                                <span class="tm-order-detail__label">Дата оформления</span>
                                                <span class="tm-order-detail__value">{{ $orderDate }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Получатель</span>
                                                <span class="tm-order-detail__value">{{ $recipientPhone }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Адрес доставки</span>
                                                <span class="tm-order-detail__value">{{ $recipientAddress }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">К оплате при получении</span>
                                                <span class="tm-order-detail__value">{{-- TODO: временно без доставки по районам/городам — только сумма товаров --}}{{ number_format((float) $orderTotal, 0, ',', ' ') }} KGS</span>
                                            </div>
                                            @if($orderAttributes)
                                                <div>
                                                    <span class="tm-order-detail__label">Характеристики</span>
                                                    <span class="tm-order-detail__value">
                                                        @foreach($orderAttributes as $attrName => $attrValue)
                                                            {{ $attrName }}: {{ is_array($attrValue) ? implode(', ', $attrValue) : $attrValue }}@if(!$loop->last) · @endif
                                                        @endforeach
                                                    </span>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="tm-order-detail__label">Способ оплаты</span>
                                                <span class="tm-order-detail__value">Оплата при получении</span>
                                            </div>
                                        </div>
                                        <div class="tm-order-detail__footer">
                                            <span class="tm-payment-note">
                                                @include('Partials.icon', ['name' => 'shield-check'])
                                                Заказ подтверждается менеджером в Telegram
                                            </span>
                                            <a href="{{ $productUrl }}" class="tm-link">
                                                Открыть товар
                                                @include('Partials.icon', ['name' => 'arrow-right'])
                                            </a>
                                        </div>
                                    </div>
                                </details>
                            @endforeach
                        </div>

                        <div class="tm-empty" id="tmOrdersEmpty" hidden>
                            <span class="tm-empty__icon">@include('Partials.icon', ['name' => 'package', 'size' => 24])</span>
                            <h3>В этом статусе заказов нет</h3>
                            <p>Выберите другой статус или посмотрите все заказы — история покупок никуда не денется.</p>
                            <button type="button" class="tm-btn tm-btn--secondary" data-filter-all>Показать все заказы</button>
                        </div>
                    </div>
                </article>
            @else
                <div class="tm-bezel tm-bezel--soft tm-reveal">
                    <div class="tm-bezel__inner">
                        <div class="tm-empty">
                            <span class="tm-empty__icon">@include('Partials.icon', ['name' => 'package', 'size' => 24])</span>
                            <h3>Заказов пока нет</h3>
                            <p>Когда оформите первый заказ, здесь появится его статус, состав и сумма к оплате.</p>
                            <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--primary">Перейти в каталог</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261220a" defer></script>
@endsection
