<?php

namespace App\Project\Services;

use App\Base\HttpRequests\TgBot;
use Illuminate\Support\Facades\DB;
use App\Project\Services\WebPushService;

class SellerWorkspaceEvents
{
    private const STATUS_LABELS = [
        0 => 'Заказ в обработке',
        1 => 'Заказ обработан продавцом',
        2 => 'Заказ оплачен',
        3 => 'Заказ в пути',
        4 => 'В пункте выдачи',
        5 => 'Заказ выдан',
        6 => 'Отменён',
    ];

    public static function orderCreated(int $orderId): void
    {
        $row = DB::table('orders as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->join('user_shop as s', 's.id', '=', 'p.shop_id')
            ->where('o.id', $orderId)
            ->first([
                'o.id', 'o.quantity', 'o.total_amount', 'o.user_id',
                'p.name as product_name', 's.id as shop_id', 's.user_id as seller_user_id',
                's.telegram_chat_id',
            ]);
        if (!$row) {
            return;
        }

        $title = 'Новый заказ #' . (int) $row->id;
        $body = trim((string) $row->product_name) . ' · ' . (int) $row->quantity . ' шт. · '
            . number_format((float) $row->total_amount, 0, ',', ' ') . ' KGS';
        self::sellerNotification((int) $row->seller_user_id, (int) $row->shop_id, (int) $row->id, 'order', $title, $body);
        self::buyerNotification((int) $row->user_id, 'Новый заказ принят', $body, 'Заказ', url('/orders'));

        self::telegram($row->telegram_chat_id, "🛒 <b>{$title}</b>\n" . e($body) . "\nОткройте панель продавца: " . e(url('/seller/orders')));
    }

    public static function statusChanged(int $orderId, int $status): void
    {
        $row = DB::table('orders as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->join('user_shop as s', 's.id', '=', 'p.shop_id')
            ->where('o.id', $orderId)
            ->first([
                'o.id', 'o.user_id', 'p.name as product_name',
                's.id as shop_id', 's.user_id as seller_user_id', 's.telegram_chat_id',
            ]);
        if (!$row) {
            return;
        }

        $label = self::STATUS_LABELS[$status] ?? 'Статус заказа изменён';
        $body = 'Заказ #' . (int) $row->id . ': ' . trim((string) $row->product_name) . ' — ' . $label . '.';
        self::sellerNotification((int) $row->seller_user_id, (int) $row->shop_id, (int) $row->id, 'status', $label, $body);
        self::buyerNotification((int) $row->user_id, $label, $body, 'Заказ', url('/orders'), 'order_status');
        self::telegram($row->telegram_chat_id, '📦 <b>' . e($label) . '</b>\n' . e($body), true);
    }

    private static function sellerNotification(int $sellerId, int $shopId, ?int $orderId, string $type, string $title, string $body): void
    {
        DB::table('seller_notifications')->insert([
            'seller_user_id' => $sellerId,
            'shop_id' => $shopId,
            'order_id' => $orderId,
            'type' => $type,
            'title' => mb_substr($title, 0, 180),
            'body' => $body,
            'is_read' => 0,
            'created_at' => time(),
        ]);

        WebPushService::sendToUser(
            $sellerId,
            $title,
            $body,
            url('/seller/notifications'),
            ['type' => 'seller_' . $type, 'tag' => 'seller-order-' . ((int) $orderId)]
        );
    }

    private static function buyerNotification(int $userId, string $title, string $body, string $actionLabel, string $actionUrl, string $type = 'order'): void
    {
        DB::table('user_notifications')->insert([
            'user_id' => $userId,
            'type' => $type,
            'title' => mb_substr($title, 0, 180),
            'body' => $body,
            'action_label' => $actionLabel,
            'action_url' => $actionUrl,
            'is_read' => 0,
            'created_at' => time(),
        ]);

        WebPushService::sendToUser(
            $userId,
            $title,
            $body,
            $actionUrl,
            ['type' => $type, 'tag' => 'buyer-' . $type . '-' . md5($actionUrl . '|' . $title)]
        );
    }

    private static function telegram(?string $chatId, string $message, bool $useExistingChannel = false): void
    {
        $token = config('services.telegram.bot_token');
        if (!$chatId && $useExistingChannel) {
            $chatId = (string) config('services.telegram.chat_id', '');
        }
        if (!$token || !$chatId) {
            return;
        }

        try {
            (new TgBot($token, $chatId))->sendMessage($message);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Seller Telegram notification failed: ' . $e->getMessage());
        }
    }
}
