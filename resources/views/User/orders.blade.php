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

        $decodeOrderAttributes = static function ($json) {
            if (is_string($json)) {
                $json = json_decode($json, true);
            }
            if (is_string($json)) {
                $json = json_decode($json, true);
            }
            return is_array($json) ? array_filter($json, static function ($value) {
                if (is_array($value)) return count($value) > 0;
                return $value !== null && $value !== '';
            }) : [];
        };

        $ordersList = is_array($orders ?? null) ? $orders : (array) ($orders ?? []);
        $statusMap = [];
        foreach ([0, 1, 2, 3] as $statusValue) {
            $statusMap[$statusValue] = order_status_meta($statusValue);
        }

        $orderGroups = group_user_orders($ordersList);
        $statusCounts = ['all' => count($orderGroups), 'processed' => 0, 'paid' => 0, 'transit' => 0, 'pickup' => 0];
        foreach ($orderGroups as $orderGroup) {
            $statusKey = (int) ($orderGroup['status'] ?? 0);
            $statusClass = $statusMap[$statusKey]['class'] ?? 'processed';
            if (isset($statusCounts[$statusClass])) {
                $statusCounts[$statusClass]++;
            }
        }

        $orderReviewUserId = (int) ($user->id ?? 0);
        $userProductReviews = [];
        if ($orderReviewUserId > 0) {
            $reviewProductIds = [];
            foreach ($orderGroups as $orderGroupForReviews) {
                foreach (($orderGroupForReviews['items'] ?? []) as $reviewOrderItem) {
                    $reviewPid = (int) ($reviewOrderItem->product_id ?? 0);
                    if ($reviewPid > 0) {
                        $reviewProductIds[] = $reviewPid;
                    }
                }
            }
            $reviewProductIds = array_values(array_unique($reviewProductIds));
            if ($reviewProductIds) {
                try {
                    $reviewRows = \Illuminate\Support\Facades\DB::table('product_reviews')
                        ->where('user_id', $orderReviewUserId)
                        ->whereIn('product_id', $reviewProductIds)
                        ->get();
                    foreach ($reviewRows as $reviewRow) {
                        $userProductReviews[(int) $reviewRow->product_id] = $reviewRow;
                    }
                } catch (\Throwable $e) {
                    $userProductReviews = [];
                }
            }
        }

        $filterLabels = [
            'all' => 'Все',
            'processed' => 'В обработке',
            'paid' => 'Оплачены',
            'transit' => 'В пути',
            'pickup' => 'В пункте выдачи',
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
        $recipientRegion = trim((string) ($user->regions_name ?? '')) ?: 'Не указана';
        $recipientDistrict = trim((string) ($user->districts_name ?? '')) ?: 'Не указан';
        $recipientAddress = $buildOrderAddress($user ?? new stdClass()) ?: 'Адрес не указан';
        $pickupPoints = function_exists('pickup_points') ? pickup_points() : [];
        $userPickupPoint = function_exists('pickup_point_for_user')
            ? pickup_point_for_user($user ?? null)
            : null;
    @endphp

    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Мои заказы'],
        ],
    ])

    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}?v=1.9.4">
    <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261229a">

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

            @if($orderGroups)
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
                            @foreach($orderGroups as $group)
                                @php
                                    $groupStatus = (int) ($group['status'] ?? 0);
                                    $statusInfo = $statusMap[$groupStatus] ?? $statusMap[0];
                                    $groupAnchor = (int) ($group['anchor'] ?? $loop->iteration);
                                    $isCartGroup = !empty($group['is_cart']);
                                    $groupDateTs = (int) ($group['date_ts'] ?? 0);
                                    $groupDate = $groupDateTs ? format_order_datetime($groupDateTs) : '—';
                                    $groupItems = is_array($group['items'] ?? null) ? $group['items'] : [];
                                    $firstItem = $groupItems[0] ?? null;
                                    $groupImage = $decodeOrderImage($firstItem->product_image ?? null);
                                    $groupItemsCount = count($groupItems);
                                    $groupTotal = (float) ($group['total'] ?? 0);
                                    $groupQuantity = (int) ($group['quantity'] ?? 0);
                                    $isSingleProductOrder = !$isCartGroup && $groupItemsCount === 1;
                                    $groupPickupPoint = $groupStatus === 3 ? $userPickupPoint : null;
                                    $singleItemReview = ($groupStatus >= 3 && $firstItem)
                                        ? ($userProductReviews[(int) ($firstItem->product_id ?? 0)] ?? null)
                                        : null;
                                    $singleItemOrderId = (int) ($firstItem->order_id ?? $groupAnchor);
                                    $singleItemAttributes = $isSingleProductOrder
                                        ? $decodeOrderAttributes($firstItem->product_attributes ?? null)
                                        : [];
                                    $groupTitle = $isCartGroup
                                        ? $groupItemsCount . ' ' . plural_ru($groupItemsCount, 'товар', 'товара', 'товаров') . ' в заказе'
                                        : ($firstItem->product_name ?? 'Товар');
                                @endphp

                                <details class="tm-order-detail" id="order-{{ $groupAnchor }}" data-status="{{ $statusInfo['class'] }}" data-source="{{ $isCartGroup ? 'cart' : 'product' }}">
                                    <summary>
                                        <img class="tm-order-detail__thumb" src="{{ asset($groupImage) }}" alt="{{ $groupTitle }}" loading="lazy" width="64" height="64">
                                        <div class="tm-order-detail__main">
                                            <p class="tm-order-detail__number">
                                                <span>Заказ № {{ $groupAnchor }}</span>
                                                @include('Partials.order_status', ['statusInfo' => $statusInfo])
                                                @if($isCartGroup)
                                                    <span class="tm-tag tm-order-detail__source">Из корзины</span>
                                                @endif
                                            </p>
                                            <span class="tm-order-detail__name">{{ $groupTitle }}</span>
                                            <p class="tm-order-detail__meta">
                                                <span>
                                                    @include('Partials.icon', ['name' => 'calendar'])
                                                    {{ $groupDate }}
                                                </span>
                                                <span>
                                                    @include('Partials.icon', ['name' => 'package'])
                                                    {{ $groupQuantity }} шт.@if($isCartGroup) · {{ $groupItemsCount }} поз.@endif
                                                </span>
                                            </p>
                                        </div>
                                        <div class="tm-order-detail__sum">
                                            <span class="tm-order-detail__total">{{ number_format($groupTotal, 0, ',', ' ') }} KGS</span>
                                        </div>
                                        <span class="tm-order-detail__chevron" aria-hidden="true">
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </span>
                                    </summary>

                                    <div class="tm-order-detail__body">
                                        @if(!$isSingleProductOrder)
                                        <div class="tm-order-products">
                                            @foreach($groupItems as $item)
                                                @php
                                                    $itemImage = $decodeOrderImage($item->product_image ?? null);
                                                    $itemUrl = url(product_path(['id' => $item->product_id ?? 0, 'slug' => $item->product_slug ?? '']));
                                                    $itemTotal = (float) ($item->total_amount ?? (($item->product_price ?? 0) * ($item->quantity ?? 1)));
                                                    $itemAttributes = $decodeOrderAttributes($item->product_attributes ?? null);
                                                    $itemProductId = (int) ($item->product_id ?? 0);
                                                    $itemOrderId = (int) ($item->order_id ?? $groupAnchor);
                                                    $itemReview = $groupStatus >= 3
                                                        ? ($userProductReviews[$itemProductId] ?? null)
                                                        : null;
                                                @endphp
                                                <div class="tm-order-product">
                                                    <img class="tm-order-product__thumb" src="{{ asset($itemImage) }}" alt="{{ $item->product_name ?? 'Товар' }}" loading="lazy" width="56" height="56">
                                                    <div class="tm-order-product__info">
                                                        <a class="tm-order-product__name" href="{{ $itemUrl }}">{{ $item->product_name ?? 'Товар' }}</a>
                                                        <div class="tm-order-product__meta">{{ $item->quantity ?? 1 }} шт. · {{ number_format($itemTotal, 0, ',', ' ') }} KGS</div>
                                                        @if($itemAttributes)
                                                            <div class="tm-order-product__attrs">
                                                                @foreach($itemAttributes as $attrName => $attrValue)
                                                                    {{ $attrName }}: {{ is_array($attrValue) ? implode(', ', $attrValue) : $attrValue }}@if(!$loop->last) · @endif
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                        @if($groupStatus >= 3 && $itemReview)
                                                            <div class="tm-order-review-inline">
                                                                <span class="tm-order-review-status">
                                                                    @for($star = 1; $star <= 5; $star++)
                                                                        <img src="{{ $star <= (int) $itemReview->rating ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="13" height="13">
                                                                    @endfor
                                                                    Ваша оценка: {{ (int) $itemReview->rating }} из 5
                                                                </span>
                                                                <button type="button"
                                                                        class="tm-link tm-order-review-edit"
                                                                        data-review-open
                                                                        data-product-id="{{ $itemProductId }}"
                                                                        data-order-id="{{ $itemOrderId }}"
                                                                        data-order-anchor="{{ $groupAnchor }}"
                                                                        data-product-name="{{ $item->product_name ?? 'Товар' }}"
                                                                        data-review-rating="{{ (int) $itemReview->rating }}"
                                                                        data-review-text="{{ $itemReview->text }}">Изменить отзыв</button>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="tm-order-product__actions">
                                                        @if($groupStatus >= 3 && !$itemReview)
                                                            <button type="button"
                                                                    class="tm-btn tm-btn--primary tm-btn--sm tm-order-review-btn"
                                                                    data-review-open
                                                                    data-product-id="{{ $itemProductId }}"
                                                                    data-order-id="{{ $itemOrderId }}"
                                                                    data-order-anchor="{{ $groupAnchor }}"
                                                                    data-product-name="{{ $item->product_name ?? 'Товар' }}"
                                                                    data-review-rating=""
                                                                    data-review-text="">
                                                                @include('Partials.icon', ['name' => 'star', 'size' => 15])
                                                                Оставить отзыв
                                                            </button>
                                                        @endif
                                                        <a class="tm-btn tm-btn--secondary tm-btn--sm tm-order-product__ask" href="{{ support_question_url($item, $groupAnchor) }}">
                                                            <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'support', 'size' => 15])</span>
                                                            Задать вопрос
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @endif

                                        <div class="tm-order-detail__grid">
                                            <div>
                                                <span class="tm-order-detail__label">Дата оформления</span>
                                                <span class="tm-order-detail__value">{{ $groupDate }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Получатель</span>
                                                <span class="tm-order-detail__value">{{ $recipientPhone }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Область</span>
                                                <span class="tm-order-detail__value">{{ $recipientRegion }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Район / город</span>
                                                <span class="tm-order-detail__value">{{ $recipientDistrict }}</span>
                                            </div>
                                            <div>
                                                <span class="tm-order-detail__label">Адрес получателя</span>
                                                <span class="tm-order-detail__value">{{ $recipientAddress }}</span>
                                            </div>
                                            <div class="tm-order-detail__field--wide">
                                                <span class="tm-order-detail__label">Пункт выдачи</span>
                                                @if($groupPickupPoint)
                                                    <div class="tm-order-detail__pickup">
                                                        <div class="tm-order-detail__pickup-info">
                                                            <span class="tm-order-detail__value">
                                                                {{ $groupPickupPoint['name'] }}
                                                                @if(!empty($groupPickupPoint['demo']))
                                                                    <span class="tm-tag tm-order-detail__demo">Демо</span>
                                                                @endif
                                                            </span>
                                                            <span class="tm-order-detail__pickup-meta">{{ $groupPickupPoint['district'] }} · {{ $groupPickupPoint['address'] }} · {{ $groupPickupPoint['hours'] }}</span>
                                                        </div>
                                                        <button type="button" class="tm-btn tm-btn--secondary tm-btn--sm tm-order-detail__map-btn"
                                                                data-pickup-map-open
                                                                data-point-id="{{ $groupPickupPoint['id'] }}">
                                                            <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'map-pin', 'size' => 15])</span>
                                                            Показать на карте
                                                        </button>
                                                    </div>
                                                @else
                                                    <span class="tm-order-detail__value">Подберёт менеджер по вашему адресу</span>
                                                @endif
                                            </div>
                                            @if($isSingleProductOrder && $singleItemAttributes)
                                                <div class="tm-order-detail__field--wide">
                                                    <span class="tm-order-detail__label">Характеристики</span>
                                                    <span class="tm-order-detail__value">
                                                        @foreach($singleItemAttributes as $attrName => $attrValue)
                                                            {{ $attrName }}: {{ is_array($attrValue) ? implode(', ', $attrValue) : $attrValue }}@if(!$loop->last) · @endif
                                                        @endforeach
                                                    </span>
                                                </div>
                                            @endif
                                            @if($groupStatus >= 1)
                                                <div>
                                                    <span class="tm-order-detail__label">Оплачено</span>
                                                    <span class="tm-order-detail__value">{{ number_format($groupTotal, 0, ',', ' ') }} KGS</span>
                                                </div>
                                                <div>
                                                    <span class="tm-order-detail__label">Оплата</span>
                                                    <span class="tm-order-detail__value">После обработки заказа</span>
                                                </div>
                                            @else
                                                <div>
                                                    <span class="tm-order-detail__label">К оплате после обработки заказа</span>
                                                    <span class="tm-order-detail__value">{{ number_format($groupTotal, 0, ',', ' ') }} KGS</span>
                                                </div>
                                                <div>
                                                    <span class="tm-order-detail__label">Способ оплаты</span>
                                                    <span class="tm-order-detail__value">Оплата после обработки заказа</span>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="tm-order-detail__label">Источник заказа</span>
                                                <span class="tm-order-detail__value">{{ $isCartGroup ? 'Корзина' : 'Страница товара' }}</span>
                                            </div>
                                        </div>
                                        <div class="tm-order-detail__footer">
                                            <span class="tm-payment-note">
                                                @include('Partials.icon', ['name' => 'shield-check'])
                                                {{ $statusInfo['note'] }}
                                            </span>
                                            <div class="tm-order-detail__actions">
                                                @if($groupStatus >= 3 && $isSingleProductOrder && $firstItem)
                                                    @if($singleItemReview)
                                                        <span class="tm-order-review-status">
                                                            @for($star = 1; $star <= 5; $star++)
                                                                <img src="{{ $star <= (int) $singleItemReview->rating ? '/icon/star-gold.svg' : '/icon/star-rotten.svg' }}" alt="" width="13" height="13">
                                                            @endfor
                                                            Ваша оценка: {{ (int) $singleItemReview->rating }} из 5
                                                        </span>
                                                        <button type="button"
                                                                class="tm-btn tm-btn--ghost tm-btn--sm"
                                                                data-review-open
                                                                data-product-id="{{ (int) ($firstItem->product_id ?? 0) }}"
                                                                data-order-id="{{ $singleItemOrderId }}"
                                                                data-order-anchor="{{ $groupAnchor }}"
                                                                data-product-name="{{ $firstItem->product_name ?? 'Товар' }}"
                                                                data-review-rating="{{ (int) $singleItemReview->rating }}"
                                                                data-review-text="{{ $singleItemReview->text }}">
                                                            @include('Partials.icon', ['name' => 'edit', 'size' => 15])
                                                            Изменить отзыв
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                                class="tm-btn tm-btn--primary tm-btn--sm"
                                                                data-review-open
                                                                data-product-id="{{ (int) ($firstItem->product_id ?? 0) }}"
                                                                data-order-id="{{ $singleItemOrderId }}"
                                                                data-order-anchor="{{ $groupAnchor }}"
                                                                data-product-name="{{ $firstItem->product_name ?? 'Товар' }}"
                                                                data-review-rating=""
                                                                data-review-text="">
                                                            @include('Partials.icon', ['name' => 'star', 'size' => 15])
                                                            Оставить отзыв
                                                        </button>
                                                    @endif
                                                @endif
                                                @if($isSingleProductOrder && $firstItem)
                                                    <a href="{{ support_question_url($firstItem, $groupAnchor) }}" class="tm-link tm-order-detail__ask">
                                                        @include('Partials.icon', ['name' => 'support', 'size' => 15])
                                                        Задать вопрос по товару
                                                    </a>
                                                @else
                                                    <a href="{{ url('/support') }}?order_id={{ $groupAnchor }}" class="tm-link">
                                                        Вопрос по заказу
                                                        @include('Partials.icon', ['name' => 'arrow-right'])
                                                    </a>
                                                @endif
                                            </div>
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

        @if($pickupPoints)
            <dialog class="tm-dialog tm-dialog--pickup-map" id="tmPickupMapDialog" aria-labelledby="tmPickupMapTitle">
                <div class="tm-dialog__surface">
                    <div class="tm-dialog__head">
                        <div>
                            <h2 id="tmPickupMapTitle">Пункт выдачи на карте</h2>
                        </div>
                        <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                            @include('Partials.icon', ['name' => 'close'])
                        </button>
                    </div>
                    <div class="tm-dialog__body">
                        <div class="tm-pickup-map__point" data-pickup-map-info>
                            <strong data-pickup-map-name></strong>
                            <span data-pickup-map-address></span>
                            <span data-pickup-map-hours></span>
                        </div>
                        <div class="tm-pickup-map__canvas" id="tmPickupMapCanvas" role="application" aria-label="Карта пунктов выдачи"></div>
                        <p class="tm-field-hint">Демонстрационные пункты выдачи по районам. Нажмите на маркер, чтобы увидеть название, район, адрес и часы работы.</p>
                    </div>
                    <div class="tm-dialog__foot">
                        <button type="button" class="tm-btn tm-btn--secondary" data-dialog-close>Закрыть</button>
                    </div>
                </div>
            </dialog>
            <script type="application/json" id="tmPickupPointsData">@json($pickupPoints, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
        @endif

        <dialog class="tm-dialog tm-dialog--compact tm-review-dialog" id="tmReviewDialog" aria-labelledby="tmReviewDialogTitle">
            <form class="tm-dialog__surface" id="tmReviewForm" method="dialog" novalidate>
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="tmReviewDialogTitle">Оставить отзыв</h2>
                        <p class="tm-review-dialog__product" data-review-product-name></p>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <input type="hidden" id="tmReviewProductId" name="product_id" value="">
                    <input type="hidden" id="tmReviewOrderId" name="order_id" value="">
                    <input type="hidden" id="tmReviewOrderAnchor" name="order_anchor" value="">

                    <div class="tm-field">
                        <span class="tm-field-label" id="tmReviewRatingLabel">Ваша оценка</span>
                        <div class="tm-review-stars" role="radiogroup" aria-labelledby="tmReviewRatingLabel" data-review-stars>
                            @for($starValue = 1; $starValue <= 5; $starValue++)
                                <label class="tm-review-star" data-star-value="{{ $starValue }}">
                                    <input type="radio"
                                           name="rating"
                                           value="{{ $starValue }}"
                                           class="tm-review-star__input"
                                           aria-label="{{ $starValue }} из 5">
                                    <img src="/icon/star-rotten.svg" alt="" width="32" height="32" data-star-img="{{ $starValue }}">
                                </label>
                            @endfor
                        </div>
                        <p class="tm-field-error" id="tmReviewRatingError" data-review-rating-error role="alert" hidden></p>
                    </div>

                    <div class="tm-field">
                        <label class="tm-field-label" for="tmReviewText">Комментарий</label>
                        <textarea class="tm-input tm-review-textarea"
                                  id="tmReviewText"
                                  name="text"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Расскажите, как вам товар: качество, соответствие описанию, упаковка…"
                                  required></textarea>
                        <div class="tm-review-counter"><span data-review-counter>0</span> / 1000</div>
                        <p class="tm-field-error" id="tmReviewTextError" data-review-text-error role="alert" hidden></p>
                    </div>

                    <div class="tm-note tm-note--error tm-review-error" id="tmReviewError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span data-review-error-text></span>
                    </div>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="submit" class="tm-btn tm-btn--primary" id="tmReviewSubmit">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" data-review-submit-label>Опубликовать отзыв</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </form>
        </dialog>
    </div>

    <script src="{{ asset('vendor/leaflet/leaflet.js') }}?v=1.9.4" defer></script>
    <script src="{{ asset('js/tmarket-pickup-map.js') }}?v=20261224a" defer></script>
    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261228a" defer></script>
    <script src="{{ asset('js/tmarket-reviews.js') }}?v=20261229a" defer></script>
@endsection
