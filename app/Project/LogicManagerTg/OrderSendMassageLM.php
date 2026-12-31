<?php

namespace App\Project\LogicManagerTg;

use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use App\Project\Services\TelegramMessageData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Формирует подробные уведомления о новых заказах (с карточки товара и из корзины) и отправляет их в Telegram.
 */
class OrderSendMassageLM
{
    private static function esc($value): string
    {
        return TelegramMessageData::esc($value);
    }

    private static function money($value): string
    {
        return number_format((float) $value, 0, ',', ' ');
    }

    private static function buyerBlock(array $buyer): string
    {
        $lines = [];
        $lines[] = '👤 <b>Покупатель</b>';
        $lines[] = 'Имя: <b>' . self::esc($buyer['name']) . '</b>';
        $lines[] = 'Телефон: <code>' . self::esc($buyer['phone']) . '</code>';
        $lines[] = 'ID покупателя: <code>' . ($buyer['id'] > 0 ? (int) $buyer['id'] : '—') . '</code>';
        $lines[] = 'Регион: ' . self::esc($buyer['region']);
        $lines[] = 'Район: ' . self::esc($buyer['district']);
        $lines[] = 'Адрес: ' . self::esc($buyer['address']);

        return implode("\n", $lines);
    }

    public static function orderProduct($count, $attributes, ?int $orderId = null): ?int
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::info('Telegram-уведомление о заказе пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return null;
        }

        $tg_bot = new TgBot($token, $chatId);

        $user = BuyerUsers::$user;
        $userId = (int) ($user->id ?? 0);
        $buyer = TelegramMessageData::buyer($userId, (string) ($user->phone ?? ''), is_object($user) ? $user : null);
        $product = Products::$product;
        $unitPrice = product_current_price($product);
        $sum_prise = $unitPrice * $count;
        $sum_prise_payment = $product->price * $count;

        $attributes_txt = '';
        if ($attributes) {
            foreach ($attributes as $key => $value) {
                if (is_array($value)) {
                    $value = implode(', ', $value);
                }
                $attributes_txt .= "• <b>" . self::esc($key) . ":</b> " . self::esc($value) . "\n";
            }
        }

        $link_product = \product_url($product);
        $order = $orderId ? TelegramMessageData::order($orderId) : null;
        $orderDateTs = $order ? (int) $order['date_ts'] : time();

        $message_txt = "🛒 <b>Новый заказ с карточки товара</b>\n\n";
        $message_txt .= self::buyerBlock($buyer) . "\n\n";

        $message_txt .= "🧾 <b>Заказ</b>\n";
        $message_txt .= "Номер: <b>" . ($orderId ? '#' . (int) $orderId : '—') . "</b>\n";
        $message_txt .= "Дата и время: <b>" . self::esc(TelegramMessageData::dateTime($orderDateTs)) . "</b>\n\n";

        $message_txt .= "📦 <b>Товар</b>\n";
        $message_txt .= "ID: <code>" . self::esc($product->id) . "</code>\n";
        $message_txt .= "Название: <a href=\"" . self::esc($link_product) . "\">" . self::esc($product->name) . "</a>\n";
        $message_txt .= "Ссылка: <a href=\"" . self::esc($link_product) . "\">открыть товар</a>\n";
        $message_txt .= "Цена: <b>" . self::esc(self::money($unitPrice)) . " KGS</b>\n";
        $message_txt .= "Количество: <b>" . self::esc($count) . " шт.</b>\n";
        $message_txt .= "Сумма товаров: <b>" . self::esc(self::money($sum_prise)) . " KGS</b>\n";
        $message_txt .= "К оплате после обработки заказа: <b>" . self::esc(self::money($sum_prise_payment)) . " KGS</b>";

        if ($attributes_txt !== '') {
            $message_txt .= "\n\n⚙️ <b>Характеристики</b>\n" . $attributes_txt;
        }

        $buttons = [];
        $row = ['🛍 Открыть товар' => $link_product];
        if ($orderId) {
            $row['🧾 Открыть заказ'] = TelegramMessageData::sellerOrdersUrl($orderId);
        }
        $buttons[] = $row;

        TgManager::sendMessages($tg_bot, [
            'i_buttons' => $buttons,
            'i_text' => $message_txt,
        ]);

        return $tg_bot->send_message_id ? (int) $tg_bot->send_message_id : null;
    }

    public static function orderProductBasket($count, $sum_prise, $order_id, array $orderIds = []): ?int
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::info('Telegram-уведомление о заказе корзины пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return null;
        }

        $tg_bot = new TgBot($token, $chatId);
        $user = BuyerUsers::$user;
        $userId = (int) ($user->id ?? 0);
        $buyer = TelegramMessageData::buyer($userId, (string) ($user->phone ?? ''), is_object($user) ? $user : null);
        $prise = $sum_prise;
        $sum_prise_payment = $prise;

        $orderRows = [];
        try {
            $query = DB::table('orders as o')
                ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
                ->where('o.created_at', $order_id)
                ->orderBy('o.id');
            if ($userId > 0) {
                $query->where('o.user_id', $userId);
            }
            $orderRows = $query->get([
                'o.id as order_id',
                'o.product_id as product_id',
                'o.quantity as quantity',
                'o.total_amount as total_amount',
                'p.name as product_name',
                'p.slug as product_slug',
            ])->all();
        } catch (\Throwable $e) {
            $orderRows = [];
        }

        $itemsTxt = '';
        $itemsCount = 0;
        $positionIndex = 1;
        $collectedOrderIds = [];
        foreach ($orderRows as $row) {
            $itemsCount++;
            $pid = (int) ($row->product_id ?? 0);
            $name = trim((string) ($row->product_name ?? '')) ?: ('Товар #' . $pid);
            $qty = (int) ($row->quantity ?? 1);
            $rowTotal = (float) ($row->total_amount ?? 0);
            $itemUrl = $pid > 0 ? \product_url(['id' => $pid, 'slug' => $row->product_slug ?? null]) : '';
            $label = $itemUrl !== ''
                ? '<a href="' . self::esc($itemUrl) . '">' . self::esc($name) . '</a>'
                : self::esc($name);
            $itemsTxt .= $positionIndex . '. ' . $label
                . ' (ID <code>' . $pid . '</code>) — ' . $qty . ' шт. · <b>'
                . self::esc(self::money($rowTotal)) . " KGS</b>\n";
            if (!empty($row->order_id)) {
                $collectedOrderIds[] = (int) $row->order_id;
            }
            $positionIndex++;
        }

        $orderIds = array_values(array_unique(array_filter(array_map('intval', $orderIds ?: $collectedOrderIds))));
        $firstOrderId = $orderIds[0] ?? null;
        $orderDate = TelegramMessageData::dateTime((int) $order_id);

        $message_txt = "🛒 <b>Новый заказ из корзины</b>\n\n";
        $message_txt .= self::buyerBlock($buyer) . "\n\n";

        $message_txt .= "🧾 <b>Заказ из корзины</b>\n";
        if ($orderIds !== []) {
            $message_txt .= "Номера заказов: <b>" . implode(', ', array_map(static fn ($id) => '#' . $id, $orderIds)) . "</b>\n";
        }
        $message_txt .= "Дата и время: <b>" . self::esc($orderDate) . "</b>\n";
        if ($itemsCount > 0) {
            $message_txt .= "Позиций: <b>" . $itemsCount . "</b>\n";
        }
        $message_txt .= "Количество товаров: <b>" . self::esc($count) . " шт.</b>\n";
        $message_txt .= "Сумма товаров: <b>" . self::esc(self::money($prise)) . " KGS</b>\n";
        $message_txt .= "К оплате после обработки заказа: <b>" . self::esc(self::money($sum_prise_payment)) . " KGS</b>";

        if ($itemsTxt !== '') {
            $message_txt .= "\n\n📦 <b>Состав заказа</b>\n" . $itemsTxt;
        }

        $buttons = [];
        $buttons[] = ['🧾 Открыть заказ' => TelegramMessageData::sellerOrdersUrl($firstOrderId)];

        TgManager::sendMessages($tg_bot, [
            'i_buttons' => $buttons,
            'i_text' => $message_txt,
        ]);

        return $tg_bot->send_message_id ? (int) $tg_bot->send_message_id : null;
    }
}
