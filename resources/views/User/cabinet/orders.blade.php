<div class="tm-cabinet-panel tm-page-orders" data-cabinet-panel="orders" @if(($activeTab ?? 'orders') !== 'orders') hidden @endif>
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
            foreach ([0, 1, 2, 3, 4, 5, 6] as $statusValue) {
                $statusMap[$statusValue] = order_status_meta($statusValue);
            }

            $orderGroups = group_user_orders($ordersList);
            $statusCounts = array_merge(
                ['all' => count($orderGroups), 'processing' => 0, 'processed' => 0, 'paid' => 0, 'transit' => 0, 'pickup' => 0, 'done' => 0, 'cancelled' => 0],
                is_array($ordersStatusCounts ?? null) ? $ordersStatusCounts : []
            );
            $orderHistoryMap = function_exists('order_status_history_map')
                ? order_status_history_map(array_map(static fn ($orderGroup) => (int) ($orderGroup['anchor'] ?? 0), $orderGroups))
                : [];
            if (!is_array($ordersStatusCounts ?? null)) {
                foreach ($orderGroups as $orderGroup) {
                    $statusKey = (int) ($orderGroup['status'] ?? 0);
                    $statusClass = $statusMap[$statusKey]['class'] ?? 'processing';
                    if (isset($statusCounts[$statusClass])) {
                        $statusCounts[$statusClass]++;
                    }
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
                'processing' => 'В обработке',
                'processed' => 'Обработаны',
                'paid' => 'Оплачены',
                'transit' => 'В пути',
                'pickup' => 'В пункте выдачи',
                'done' => 'Выданы',
                'cancelled' => 'Отменённые',
            ];
            $ordersFilterUrl = static function (string $filterKey): string {
                return $filterKey === 'all'
                    ? url('/profile')
                    : url('/profile') . '?' . http_build_query(['status' => $filterKey]);
            };
    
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

                        <header class="tm-page-head tm-reveal">
                            <div>
                                @if(($activeTab ?? 'orders') === 'orders')
                                    <h1 class="tm-display">Мои заказы</h1>
                                @else
                                    <h2 class="tm-display">Мои заказы</h2>
                                @endif
                                <p class="tm-lead">История покупок со статусами, доставкой и суммой к оплате. Раскройте заказ, чтобы увидеть детали.</p>
                            </div>
                        </header>
            
                        @if($orderGroups)
                            <article class="tm-bezel tm-bezel--soft tm-reveal">
                                <div class="tm-bezel__inner">
                                    <div class="tm-filter-row" role="group" aria-label="Фильтр заказов по статусу">
                                        @foreach($filterLabels as $filterKey => $filterLabel)
                                            <a
                                                    class="tm-filter"
                                                    data-filter="{{ $filterKey }}"
                                                    href="{{ $ordersFilterUrl($filterKey) }}"
                                                    @if(($ordersFilter ?? 'all') === $filterKey) aria-current="page" @endif>
                                                {{ $filterLabel }}
                                                <span class="tm-filter__count">{{ $statusCounts[$filterKey] ?? 0 }}</span>
                                            </a>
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
                                                $groupPickupPoint = $groupStatus === 4 ? $userPickupPoint : null;
                                                $singleItemReview = (in_array($groupStatus, [4, 5], true) && $firstItem)
                                                    ? ($userProductReviews[(int) ($firstItem->product_id ?? 0)] ?? null)
                                                    : null;
                                                $singleItemOrderId = (int) ($firstItem->order_id ?? $groupAnchor);
                                                $singleItemAttributes = $isSingleProductOrder
                                                    ? $decodeOrderAttributes($firstItem->product_attributes ?? null)
                                                    : [];
                                                $groupTitle = $isCartGroup
                                                    ? $groupItemsCount . ' ' . plural_ru($groupItemsCount, 'товар', 'товара', 'товаров') . ' в заказе'
                                                    : ($firstItem->product_name ?? 'Товар');
                                                $singleItemUrl = ($isSingleProductOrder && $firstItem)
                                                    ? url(product_path(['id' => $firstItem->product_id ?? 0, 'slug' => $firstItem->product_slug ?? '']))
                                                    : null;
                                                $orderQuestionUrl = ($isSingleProductOrder && $firstItem)
                                                    ? support_question_url($firstItem, $groupAnchor)
                                                    : support_question_url(null, $groupAnchor);
                                                $orderQuestionAria = ($isSingleProductOrder && $firstItem)
                                                    ? 'Задать вопрос по товару'
                                                    : 'Задать вопрос по заказу';
                                                $isCancelled = $groupStatus === 6;
                                                $timeline = function_exists('order_status_timeline')
                                                    ? order_status_timeline($groupAnchor, $groupStatus, $groupDateTs, $orderHistoryMap)
                                                    : [];
                                            @endphp
            
                                            <details class="tm-order-detail" id="order-{{ $groupAnchor }}" data-status="{{ $statusInfo['class'] }}">
                                                        <summary>
                                                            @if($singleItemUrl)
                                                                <a class="tm-order-detail__thumb-link tm-order-link" href="{{ $singleItemUrl }}" aria-label="Открыть товар «{{ $groupTitle }}»">
                                                                    <img class="tm-order-detail__thumb" src="{{ asset($groupImage) }}" alt="{{ $groupTitle }}" loading="lazy" width="64" height="64">
                                                                </a>
                                                            @else
                                                                <img class="tm-order-detail__thumb" src="{{ asset($groupImage) }}" alt="{{ $groupTitle }}" loading="lazy" width="64" height="64">
                                                            @endif
                                                            <div class="tm-order-detail__main">
                                                                <p class="tm-order-detail__number">
                                                                    <span>Заказ № {{ $groupAnchor }}</span>
                                                                    @include('Partials.order_status', ['statusInfo' => $statusInfo])
                                                                </p>
                                                                @if($singleItemUrl)
                                                                    <a class="tm-order-detail__name tm-order-link" href="{{ $singleItemUrl }}">{{ $groupTitle }}</a>
                                                                @else
                                                                    <span class="tm-order-detail__name">{{ $groupTitle }}</span>
                                                                @endif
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
                                                            <div class="tm-order-detail__top">
                                                                <div class="tm-order-detail__top-info">
                                                                    <div class="tm-order-detail__top-field">
                                                                        <span class="tm-order-detail__label">Дата оформления</span>
                                                                        <span class="tm-order-detail__value">{{ $groupDate }}</span>
                                                                    </div>
                                                                    <div class="tm-order-detail__top-field tm-order-detail__top-field--price">
                                                                        <span class="tm-order-detail__label">{{ $isCancelled ? 'Заказ отменён' : ($groupStatus >= 2 ? 'Оплачено' : 'К оплате после обработки заказа') }}</span>
                                                                        <span class="tm-order-detail__value tm-order-detail__price">{{ number_format($groupTotal, 0, ',', ' ') }} KGS</span>
                                                                        @if(!$isCancelled)
                                                                            <span class="tm-order-detail__pay-note">Оплата после обработки заказа</span>
                                                                        @endif
                                                                    </div>
                                                                </div>

                                                @if(in_array($groupStatus, [4, 5], true) && $isSingleProductOrder && $firstItem)
                                                                    <div class="tm-order-detail__top-review">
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
                                                                    </div>
                                                                @endif
                                                            </div>

                                                            @if($timeline)
                                                                <div class="tm-order-detail__timeline-block">
                                                                    <span class="tm-order-detail__label">Статус заказа</span>
                                                                    @include('Partials.order_timeline', ['timeline' => $timeline])
                                                                </div>
                                                            @endif

                                                            @if($isSingleProductOrder && $singleItemAttributes)
                                                                <div class="tm-order-detail__characteristics">
                                                                    <span class="tm-order-detail__label">Характеристики</span>
                                                                    <div class="tm-order-detail__chips">
                                                                        @foreach($singleItemAttributes as $attrName => $attrValue)
                                                                            <span class="tm-order-detail__chip">{{ $attrName }}: {{ is_array($attrValue) ? implode(', ', $attrValue) : $attrValue }}</span>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @endif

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
                                                                            $itemReview = in_array($groupStatus, [4, 5], true)
                                                                                ? ($userProductReviews[$itemProductId] ?? null)
                                                                                : null;
                                                                        @endphp
                                                                        <div class="tm-order-product">
                                                                            <a class="tm-order-product__thumb-link tm-order-link" href="{{ $itemUrl }}" aria-label="Открыть товар «{{ $item->product_name ?? 'Товар' }}»">
                                                                                <img class="tm-order-product__thumb" src="{{ asset($itemImage) }}" alt="{{ $item->product_name ?? 'Товар' }}" loading="lazy" width="56" height="56">
                                                                            </a>
                                                                            <div class="tm-order-product__info">
                                                                                <a class="tm-order-product__name tm-order-link" href="{{ $itemUrl }}">{{ $item->product_name ?? 'Товар' }}</a>
                                                                                <div class="tm-order-product__meta">{{ $item->quantity ?? 1 }} шт. · {{ number_format($itemTotal, 0, ',', ' ') }} KGS</div>
                                                                                @if($itemAttributes)
                                                                                    <div class="tm-order-product__attrs">
                                                                                        @foreach($itemAttributes as $attrName => $attrValue)
                                                                                            <span class="tm-order-detail__chip">{{ tr($attrName) }}: {{ is_array($attrValue) ? implode(', ', array_map('tr', $attrValue)) : tr((string) $attrValue) }}</span>
                                                                                        @endforeach
                                                                                    </div>
                                                                                @endif
                                                                                @if(in_array($groupStatus, [4, 5], true) && $itemReview)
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
                                                                            @if(in_array($groupStatus, [4, 5], true) && !$itemReview)
                                                                                <div class="tm-order-product__actions">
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
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif

                                                            <div class="tm-order-detail__section">
                                                                <h3 class="tm-order-detail__section-title">Получатель и адрес</h3>
                                                                <div class="tm-order-detail__grid">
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
                                                                    <div class="tm-order-detail__field--wide">
                                                                        <span class="tm-order-detail__label">Адрес получателя</span>
                                                                        <span class="tm-order-detail__value">{{ $recipientAddress }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="tm-order-detail__pickup-section">
                                                                <span class="tm-order-detail__label">Пункт выдачи</span>
                                                                @if($isCancelled)
                                                                    <span class="tm-order-detail__value">Заказ отменён — доставка не осуществляется</span>
                                                                @elseif($groupPickupPoint)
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

                                                            <div class="tm-order-detail__footer">
                                                                <span class="tm-payment-note">
                                                                    @include('Partials.icon', ['name' => 'shield-check'])
                                                                    {{ $statusInfo['note'] }}
                                                                </span>
                                                                <div class="tm-order-detail__footer-actions">
                                                                    <button type="button"
                                                                            class="tm-btn tm-btn--secondary tm-btn--sm tm-order-action-btn"
                                                                            data-order-repeat
                                                                            data-order-id="{{ $groupAnchor }}"
                                                                            data-order-anchor="{{ $groupAnchor }}">
                                                                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                                                                        @include('Partials.icon', ['name' => 'refresh', 'size' => 15])
                                                                        <span class="tm-btn__label" data-order-action-label>Повторить заказ</span>
                                                                    </button>
                                                                    @if(in_array($groupStatus, [0, 1], true))
                                                                        <button type="button"
                                                                                class="tm-btn tm-btn--ghost tm-btn--sm tm-order-action-btn tm-order-cancel-btn"
                                                                                data-order-cancel
                                                                                data-order-id="{{ $groupAnchor }}"
                                                                                data-order-anchor="{{ $groupAnchor }}"
                                                                                data-order-title="Заказ № {{ $groupAnchor }}">
                                                                            @include('Partials.icon', ['name' => 'close', 'size' => 15])
                                                                            <span class="tm-btn__label">Отменить заказ</span>
                                                                        </button>
                                                                    @endif
                                                                    <a class="tm-order-ask"
                                                                       href="{{ $orderQuestionUrl }}"
                                                                       aria-label="{{ $orderQuestionAria }}"
                                                                       title="{{ $orderQuestionAria }}">
                                                                        @include('Partials.icon', ['name' => 'support', 'size' => 15])
                                                                        <span class="tm-order-ask__label">Задать вопрос</span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </details>
                                        @endforeach
                                    </div>
            
                                </div>
                            </article>
                            @include('User.cabinet.pagination', [
                                'paginator' => $ordersPaginator ?? null,
                                'paginationLabel' => 'Страницы заказов',
                            ])
                        @else
                            <div class="tm-bezel tm-bezel--soft tm-reveal">
                                <div class="tm-bezel__inner">
                                    <div class="tm-empty">
                                        <span class="tm-empty__icon">@include('Partials.icon', ['name' => 'package', 'size' => 24])</span>
                                        @if(($ordersFilter ?? 'all') !== 'all' && ($statusCounts['all'] ?? 0) > 0)
                                            <h3>Заказов с таким статусом нет</h3>
                                            <p>Попробуйте открыть все заказы или выбрать другой статус.</p>
                                            <a href="{{ url('/profile') }}" class="tm-btn tm-btn--secondary">Показать все заказы</a>
                                        @else
                                            <h3>Заказов пока нет</h3>
                                            <p>Когда оформите первый заказ, здесь появится его статус, состав и сумма к оплате.</p>
                                            <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--primary">Перейти в каталог</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
</div>
