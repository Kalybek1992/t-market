<?php


namespace App\Project\LogicManagerTg;


use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use Illuminate\Support\Facades\DB;



/**
 * @DESC Формирует уведомления о новых заказах (с карточки товара и из корзины) и отправляет их в Telegram.
 */
class OrderSendMassageLM
{
    private static function esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function money($value): string
    {
        return number_format((float) $value, 0, ',', ' ');
    }

    private static function phone(?string $phone): string
    {
        if (function_exists('format_display_phone')) {
            return format_display_phone($phone);
        }

        return (string) $phone;
    }

    public static function orderProduct($count, $attributes): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            \Illuminate\Support\Facades\Log::info('Telegram-уведомление о заказе пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return;
        }

        $tg_bot = new TgBot($token, $chatId);

        $user = BuyerUsers::$user;
        $product = Products::$product;
        $sum_prise = $product->price * $count;
        // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не добавляем.
        // $sum_prise_payment = ($product->price * $count) + $user->prise_delivery;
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

        $message_txt = "🛒 <b>Новый заказ с карточки товара</b>\n\n";

        $message_txt .= "👤 <b>Покупатель</b>\n";
        $message_txt .= "Телефон: <code>" . self::esc(self::phone($user->phone ?? '')) . "</code>\n";
        // TODO: временно отключено — регион, район и стоимость доставки по городам не показываем.
        // $message_txt .= "Регион: <code>" . self::esc($user->regions_name) . "</code>\n";
        // $message_txt .= "Район: <code>" . self::esc($user->districts_name) . "</code>\n";
        $message_txt .= "Адрес: " . self::esc($user->address ?? '—') . "\n\n";

        $message_txt .= "📦 <b>Товар</b>\n";
        $message_txt .= "ID: <code>" . self::esc($product->id) . "</code>\n";
        $message_txt .= "<b>" . self::esc($product->name) . "</b>\n";
        $message_txt .= "Цена: <b>" . self::esc(self::money($product->price)) . " KGS</b>\n";
        $message_txt .= "Количество: <b>" . self::esc($count) . " шт.</b>\n";
        $message_txt .= "Сумма товаров: <b>" . self::esc(self::money($sum_prise)) . " KGS</b>\n";
        $message_txt .= "К оплате после обработки заказа: <b>" . self::esc(self::money($sum_prise_payment)) . " KGS</b>";

        if ($attributes_txt !== '') {
            $message_txt .= "\n\n⚙️ <b>Характеристики</b>\n" . $attributes_txt;
        }

        TgManager::sendMessages(
            $tg_bot, [
                'i_buttons' => ['🛍 Открыть товар' => $link_product],
                'i_text' => $message_txt,
            ]);
    }


    public static function orderProductBasket($count, $sum_prise, $order_id): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            \Illuminate\Support\Facades\Log::info('Telegram-уведомление о заказе корзины пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return;
        }

        $tg_bot = new TgBot($token, $chatId);
        $user = BuyerUsers::$user;
        $userId = (int) ($user->id ?? 0);
        $prise = $sum_prise;
        // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не добавляем.
        // $sum_prise_payment = number_format($prise + $user->prise_delivery, 0, ',', ' ');
        $sum_prise_payment = $prise;

        $link_product = url('/users/UsersBasketOrders?order_id=' . $order_id . '&user_id=' . ($user->id ?? 0));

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
                'o.product_id as product_id',
                'o.quantity as quantity',
                'o.total_amount as total_amount',
                'p.name as product_name',
            ])->all();
        } catch (\Throwable $e) {
            $orderRows = [];
        }

        $itemsTxt = '';
        $itemsCount = 0;
        $positionIndex = 1;
        foreach ($orderRows as $row) {
            $itemsCount++;
            $name = trim((string) ($row->product_name ?? '')) ?: ('Товар #' . (int) ($row->product_id ?? 0));
            $qty = (int) ($row->quantity ?? 1);
            $rowTotal = (float) ($row->total_amount ?? 0);
            $itemsTxt .= $positionIndex . '. ' . self::esc($name) . ' — ' . $qty . ' шт. · <b>' . self::esc(self::money($rowTotal)) . " KGS</b>\n";
            $positionIndex++;
        }

        $orderDate = function_exists('format_order_datetime') ? format_order_datetime((int) $order_id) : date('d.m.Y, H:i', (int) $order_id);

        $message_txt = "🛒 <b>Новый заказ из корзины</b>\n\n";

        $message_txt .= "👤 <b>Покупатель</b>\n";
        $message_txt .= "Телефон: <code>" . self::esc(self::phone($user->phone ?? '')) . "</code>\n";
        // TODO: временно отключено — регион, район и стоимость доставки по городам не показываем.
        // $message_txt .= "Регион: <code>" . self::esc($user->regions_name) . "</code>\n";
        // $message_txt .= "Район: <code>" . self::esc($user->districts_name) . "</code>\n";
        $message_txt .= "Адрес: " . self::esc($user->address ?? '—') . "\n\n";

        $message_txt .= "🧾 <b>Заказ из корзины</b>\n";
        $message_txt .= "Дата: <b>" . self::esc($orderDate) . "</b>\n";
        if ($itemsCount > 0) {
            $message_txt .= "Позиций: <b>" . $itemsCount . "</b>\n";
        }
        $message_txt .= "Количество товаров: <b>" . self::esc($count) . " шт.</b>\n";
        $message_txt .= "Сумма товаров: <b>" . self::esc(self::money($prise)) . " KGS</b>\n";
        $message_txt .= "К оплате после обработки заказа: <b>" . self::esc(self::money($sum_prise_payment)) . " KGS</b>";

        if ($itemsTxt !== '') {
            $message_txt .= "\n\n📦 <b>Состав заказа</b>\n" . $itemsTxt;
        }

        TgManager::sendMessages(
            $tg_bot, [
                'i_buttons' => ['🧾 Открыть заказ' => $link_product],
                'i_text' => $message_txt,
            ]);
    }
}
