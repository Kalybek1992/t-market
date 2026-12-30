<?php

namespace App\Project\Services;

use App\Http\Controllers\SupportController;
use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\FavoritesLM;
use App\Project\LogicPdoModel\OrdersLM;
use App\Project\LogicPdoModel\UserShopLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Regions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Данные единого личного кабинета: все вкладки (заказы, уведомления, корзина,
 * поддержка, настройки) рендерятся в одном документе и переключаются без перехода.
 */
class CabinetService
{
    public const TABS = ['orders', 'notifications', 'cart', 'favorites', 'support', 'settings'];

    private const TYPE_META = [
        'delivered' => ['category' => 'order', 'label' => 'В пункте выдачи', 'icon' => 'package', 'tone' => 'success'],
        'delayed' => ['category' => 'order', 'label' => 'Задержка в пути', 'icon' => 'alert-triangle', 'tone' => 'warning'],
        'order' => ['category' => 'order', 'label' => 'Заказ', 'icon' => 'package', 'tone' => 'info'],
        'order_status' => ['category' => 'order', 'label' => 'Статус заказа', 'icon' => 'refresh', 'tone' => 'info'],
        'promo' => ['category' => 'promo', 'label' => 'Предложение', 'icon' => 'tag', 'tone' => 'promo'],
        'system' => ['category' => 'system', 'label' => 'Система', 'icon' => 'info', 'tone' => 'neutral'],
    ];

    public static function build(Request $request, string $activeTab = 'orders'): array
    {
        if (!in_array($activeTab, self::TABS, true)) {
            $activeTab = 'orders';
        }

        $user = BuyerUsers::$user;
        $userId = (int) ($user->id ?? 0);

        $regions = PdoConnector::execute(
            Regions::newQueryBuilder()
                ->select()
                ->where([
                    'status = ?' => 1,
                ])
        ) ?? [];
        if (Translator::isKyrgyz()) {
            foreach ($regions as $region) {
                $regionKy = trim((string) ($region->name_ky ?? ''));
                if ($regionKy !== '') {
                    $region->name = $regionKy;
                }
            }
        }

        $orderStatusFilters = [
            'processing' => 0,
            'processed' => 1,
            'paid' => 2,
            'transit' => 3,
            'pickup' => 4,
            'done' => 5,
            'cancelled' => 6,
        ];
        $isOrdersTab = $activeTab === 'orders';
        $requestedOrderFilter = $isOrdersTab ? (string) $request->query('status', 'all') : 'all';
        $orderFilter = array_key_exists($requestedOrderFilter, $orderStatusFilters) ? $requestedOrderFilter : 'all';
        $orderPage = $isOrdersTab ? max(1, (int) $request->query('page', 1)) : 1;
        $orderPageData = $userId > 0
            ? OrdersLM::getProductsOrderPage(
                $userId,
                20,
                $orderFilter === 'all' ? null : (string) $orderStatusFilters[$orderFilter],
                $orderPage
            )
            : ['orders' => [], 'paginator' => null, 'status_counts' => ['all' => 0]];
        if (!empty($orderPageData['paginator'])) {
            $orderPageData['paginator']->withPath(url('/profile'));
            if ($orderFilter !== 'all') {
                $orderPageData['paginator']->appends(['status' => $orderFilter]);
            }
        }
        $orders = $orderPageData['orders'];
        $userShop = $userId > 0 ? UserShopLM::getUserShop($userId) : null;

        if ($activeTab === 'orders' && $userId > 0) {
            try {
                DB::table('user_notifications')
                    ->where('user_id', $userId)
                    ->where('type', 'order_status')
                    ->where('is_read', 0)
                    ->update([
                        'is_read' => 1,
                        'read_at' => time(),
                    ]);
            } catch (\Throwable $e) {
                // The orders page should still render if notifications are unavailable.
            }
        }

        $supportData = app(SupportController::class)->buildSupportData($request, $user, $activeTab === 'support');
        $notificationsData = self::buildNotificationsData($userId, $request, $activeTab);

        $fingerprint = sha1((string) ($request->userAgent() ?? ''));
        $userBasket = $userId > 0 ? BasketsLM::findUserBasket($userId, $fingerprint) : null;
        $products = [];
        if ($userBasket) {
            try {
                $products = BasketsLM::getBasketProducts($userBasket->basket_id);
            } catch (\Throwable $e) {
                $products = [];
            }
        }
        if (!is_array($products)) {
            $products = [];
        }

        $favoritesHasMore = false;
        try {
            $favoritesTotal = $userId > 0 ? FavoritesLM::count($userId) : 0;
            $favorites = $userId > 0 ? FavoritesLM::getFavorites($userId, 41, 0) : [];
            $favoritesHasMore = count($favorites) > 40;
            if ($favoritesHasMore) {
                $favorites = array_slice($favorites, 0, 40);
            }
        } catch (\Throwable $e) {
            $favorites = [];
            $favoritesTotal = 0;
        }
        if (!is_array($favorites)) {
            $favorites = [];
        }
        $favoritesCount = (int) ($favoritesTotal ?? count($favorites));

        $total_amount = 0;
        $products_count = 0;
        foreach ($products as $product) {
            $total_amount += ((float) ($product->price ?? 0)) * ((int) ($product->quantity ?? 0));
            $products_count += (int) ($product->quantity ?? 0);
        }

        // TODO: временно отключено — стоимость и район доставки по списку городов (prise_delivery) не используем.
        $deliveryCost = 0;
        $deliveryDistrict = '';

        $recipientName = trim((string) ($user->name ?? ''));
        $recipientPhone = function_exists('format_display_phone')
            ? format_display_phone($user->phone ?? '')
            : (string) ($user->phone ?? '');
        $recipientRegion = trim((string) ($user->regions_name ?? ''));
        $recipientDistrict = trim((string) ($user->districts_name ?? ''));
        $recipientAddressLine = trim((string) ($user->address ?? ''));
        $recipientAddress = implode(', ', array_filter(
            [$recipientRegion, $recipientDistrict, $recipientAddressLine],
            static fn ($part) => $part !== ''
        ));

        $pickupPoints = function_exists('pickup_points') ? pickup_points() : [];
        $userPickupPoint = function_exists('pickup_point_for_user')
            ? pickup_point_for_user($user)
            : null;

        $userDisplayName = trim((string) ($user->name ?? ''));
        $userPhoneFormatted = function_exists('format_display_phone')
            ? format_display_phone($user->phone ?? '')
            : (string) ($user->phone ?? '');
        $userRegionId = $user->regions_id ?? $user->region_id ?? '';
        $userDistrictId = $user->districts_id ?? $user->district_id ?? '';
        $shop = (!empty($userShop) && is_object($userShop)) ? $userShop : null;

        $pageMeta = [
            'orders' => [
                'title' => 'Мои заказы — T-MARKET',
                'description' => 'История заказов покупателя T-MARKET: статусы, доставка и сумма к оплате.',
                'canonical' => url('/profile'),
            ],
            'notifications' => [
                'title' => 'Уведомления — T-MARKET',
                'description' => 'Уведомления покупателя T-MARKET: статусы доставки, задержки заказов и выгодные предложения.',
                'canonical' => url('/notifications'),
            ],
            'cart' => [
                'title' => 'Корзина — T-MARKET Кыргызстан',
                'description' => 'Корзина покупателя T-MARKET. Проверьте состав заказа, количество товаров и оформите доставку по Кыргызстану с оплатой после обработки заказа.',
                'canonical' => url('/cart'),
            ],
            'favorites' => [
                'title' => 'Избранные товары — T-MARKET Кыргызстан',
                'description' => 'Сохранённые товары в T-MARKET: вернитесь к понравившимся товарам и оформите заказ с доставкой по Кыргызстану.',
                'canonical' => url('/favorites'),
            ],
            'support' => [
                'title' => 'Поддержка — T-MARKET Кыргызстан',
                'description' => 'Чат поддержки T-MARKET: история обращений, ответы менеджера, вопросы по заказу, доставке и возврату товара.',
                'canonical' => url('/support'),
            ],
            'settings' => [
                'title' => 'Настройки профиля — T-MARKET',
                'description' => 'Настройки профиля покупателя T-MARKET: имя, телефон, пароль, область, район и адрес доставки.',
                'canonical' => url('/profile/settings'),
            ],
        ];
        $meta = $pageMeta[$activeTab] ?? $pageMeta['orders'];

        return array_merge([
            'user' => $user,
            'activeTab' => $activeTab,
            'pageTitle' => $meta['title'],
            'pageDescription' => $meta['description'],
            'pageCanonical' => $meta['canonical'],
            'regions' => $regions,
            'orders' => $orders,
            'ordersPaginator' => $orderPageData['paginator'],
            'ordersStatusCounts' => $orderPageData['status_counts'],
            'ordersFilter' => $orderFilter,
            'user_shop' => $userShop,
            'shop' => $shop,
            'products' => $products,
            'total_amount' => $total_amount,
            'products_count' => $products_count,
            'favorites' => $favorites,
            'favoritesCount' => $favoritesCount,
            'favoritesHasMore' => $favoritesHasMore,
            'isAuthed' => is_object($user) && $userId > 0,
            'deliveryCost' => $deliveryCost,
            'deliveryDistrict' => $deliveryDistrict,
            'recipientName' => $recipientName,
            'recipientPhone' => $recipientPhone,
            'recipientRegion' => $recipientRegion,
            'recipientDistrict' => $recipientDistrict,
            'recipientAddressLine' => $recipientAddressLine,
            'recipientAddress' => $recipientAddress,
            'pickupPoints' => $pickupPoints,
            'userPickupPoint' => $userPickupPoint,
            'userDisplayName' => $userDisplayName,
            'userPhoneFormatted' => $userPhoneFormatted,
            'userRegionId' => $userRegionId,
            'userDistrictId' => $userDistrictId,
        ], $notificationsData, $supportData);
    }

    private static function buildNotificationsData(int $userId, Request $request, string $activeTab = 'orders'): array
    {
        $rows = collect();
        $counts = ['all' => 0, 'order' => 0, 'promo' => 0, 'system' => 0];
        $unreadCount = 0;
        $notifications = [];
        $filterLabels = [
            'all' => 'Все',
            'order' => 'Заказы',
            'promo' => 'Предложения',
            'system' => 'Система',
        ];
        $isNotificationsTab = $activeTab === 'notifications';
        $requestedFilter = $isNotificationsTab ? (string) $request->query('type', 'all') : 'all';
        $notificationFilter = array_key_exists($requestedFilter, $filterLabels) ? $requestedFilter : 'all';
        $notificationsPaginator = null;

        if ($userId > 0) {
            try {
                $baseQuery = DB::table('user_notifications')
                    ->where('user_id', $userId)
                    ->where('type', '<>', 'support_reply')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id');

                $typeTotals = (clone $baseQuery)
                    ->reorder()
                    ->select('type')
                    ->selectRaw('COUNT(*) AS row_count')
                    ->groupBy('type')
                    ->get();
                foreach ($typeTotals as $typeTotal) {
                    $type = (string) ($typeTotal->type ?? 'system');
                    $meta = self::TYPE_META[$type] ?? self::TYPE_META['system'];
                    $counts['all'] += (int) $typeTotal->row_count;
                    $counts[$meta['category']] = ($counts[$meta['category']] ?? 0) + (int) $typeTotal->row_count;
                }

                $unreadCount = (int) DB::table('user_notifications')
                    ->where('user_id', $userId)
                    ->where('type', '<>', 'support_reply')
                    ->where('is_read', 0)
                    ->count();

                $filteredQuery = clone $baseQuery;
                if ($notificationFilter !== 'all') {
                    $matchingTypes = array_keys(array_filter(
                        self::TYPE_META,
                        static fn (array $meta): bool => $meta['category'] === $notificationFilter
                    ));
                    $filteredQuery->where(static function ($query) use ($matchingTypes, $notificationFilter): void {
                        if ($matchingTypes) {
                            $query->whereIn('type', $matchingTypes);
                        }
                        if ($notificationFilter === 'system') {
                            if ($matchingTypes) {
                                $query->orWhereNotIn('type', array_keys(self::TYPE_META));
                            } else {
                                $query->whereNotIn('type', array_keys(self::TYPE_META));
                            }
                        }
                    });
                }

                $total = (clone $filteredQuery)->count();
                $perPage = 20;
                $lastPage = max(1, (int) ceil($total / $perPage));
                $requestedPage = $isNotificationsTab ? (int) $request->query('page', 1) : 1;
                $currentPage = min($lastPage, max(1, $requestedPage));
                $rows = $filteredQuery
                    ->forPage($currentPage, $perPage)
                    ->get();
                $paginatorQuery = [];
                if ($notificationFilter !== 'all') {
                    $paginatorQuery['type'] = $notificationFilter;
                }
                $notificationsPaginator = new \Illuminate\Pagination\LengthAwarePaginator(
                    [],
                    $total,
                    $perPage,
                    $currentPage,
                    ['path' => url('/notifications'), 'query' => $paginatorQuery]
                );
            } catch (\Throwable $e) {
                $rows = [];
                $counts = ['all' => 0, 'order' => 0, 'promo' => 0, 'system' => 0];
                $unreadCount = 0;
            }
        }

        $today = strtotime('today');
        $yesterday = $today - 86400;

        foreach ($rows as $row) {
            $type = (string) ($row->type ?? 'system');
            $meta = self::TYPE_META[$type] ?? self::TYPE_META['system'];
            if ($type === 'order') {
                $title = mb_strtolower(trim((string) ($row->title ?? '')));
                $body = mb_strtolower(trim((string) ($row->body ?? '')));

                if (str_contains($title, 'новый заказ принят')) {
                    $meta = array_merge($meta, ['label' => 'В обработке', 'icon' => 'clock']);
                } elseif (str_contains($title, 'в пути') || str_contains($body, 'направлен в пункт выдачи')) {
                    $meta = array_merge($meta, ['label' => 'В пути', 'icon' => 'plane']);
                } elseif (str_contains($title, 'в пункте выдачи') || str_contains($body, 'прибыл в пункт выдачи')) {
                    $meta = array_merge($meta, ['label' => 'В пункте выдачи', 'icon' => 'package', 'tone' => 'success']);
                }
            }
            $category = $meta['category'];
            $isRead = (int) ($row->is_read ?? 0) === 1;

            $createdAt = (int) ($row->created_at ?? 0);
            if ($createdAt >= $today) {
                $dateLabel = 'Сегодня, ' . date('H:i', $createdAt);
            } elseif ($createdAt >= $yesterday) {
                $dateLabel = 'Вчера, ' . date('H:i', $createdAt);
            } else {
                $dateLabel = date('d.m.Y, H:i', $createdAt);
            }

            $actionUrl = trim((string) ($row->action_url ?? ''));
            if ($actionUrl !== '' && !str_starts_with($actionUrl, 'http') && !str_starts_with($actionUrl, '/')) {
                $actionUrl = '/' . $actionUrl;
            }

            $imageUrl = trim((string) ($row->image_url ?? ''));
            if ($imageUrl !== '' && !str_starts_with($imageUrl, 'http') && !str_starts_with($imageUrl, '/')) {
                $imageUrl = '/' . $imageUrl;
            }

            $notifications[] = (object) [
                'id' => (int) $row->id,
                'type' => $type,
                'category' => $category,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'tone' => $meta['tone'],
                'title' => (string) $row->title,
                'body' => (string) $row->body,
                'action_label' => trim((string) ($row->action_label ?? '')),
                'action_url' => $actionUrl,
                'image_url' => $imageUrl,
                'is_read' => $isRead,
                'created_at' => $createdAt,
                'date_label' => $dateLabel,
            ];
        }

        return [
            'notifications' => $notificationsPaginator
                ? $notificationsPaginator->setCollection(collect($notifications))
                : $notifications,
            'notificationsPaginator' => $notificationsPaginator,
            'notificationFilter' => $notificationFilter,
            'counts' => $counts,
            'unreadCount' => $unreadCount,
            'filters' => $filterLabels,
        ];
    }
}
