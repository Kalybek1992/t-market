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
        'order' => ['category' => 'order', 'label' => 'В пути', 'icon' => 'plane', 'tone' => 'info'],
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

        $orders = $userId > 0 ? OrdersLM::getProductsOrder($userId, 100) : [];
        $userShop = $userId > 0 ? UserShopLM::getUserShop($userId) : null;

        $notificationsData = self::buildNotificationsData($userId);
        $supportData = app(SupportController::class)->buildSupportData($request, $user);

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
                'description' => 'Служба поддержки T-MARKET: задайте вопрос по заказу, доставке или товару. Обращения обрабатываются менеджером в Telegram.',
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

    private static function buildNotificationsData(int $userId): array
    {
        $rows = [];
        $counts = ['all' => 0, 'order' => 0, 'promo' => 0, 'system' => 0];
        $unreadCount = 0;
        $notifications = [];

        if ($userId > 0) {
            try {
                $rows = DB::table('user_notifications')
                    ->where('user_id', $userId)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(100)
                    ->get();
            } catch (\Throwable $e) {
                $rows = [];
            }
        }

        $today = strtotime('today');
        $yesterday = $today - 86400;

        foreach ($rows as $row) {
            $type = (string) ($row->type ?? 'system');
            $meta = self::TYPE_META[$type] ?? self::TYPE_META['system'];
            $category = $meta['category'];
            $isRead = (int) ($row->is_read ?? 0) === 1;

            $counts['all']++;
            if (isset($counts[$category])) {
                $counts[$category]++;
            }
            if (!$isRead) {
                $unreadCount++;
            }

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
            'notifications' => $notifications,
            'counts' => $counts,
            'unreadCount' => $unreadCount,
            'filters' => [
                'all' => 'Все',
                'order' => 'Заказы',
                'promo' => 'Предложения',
                'system' => 'Система',
            ],
        ];
    }
}
