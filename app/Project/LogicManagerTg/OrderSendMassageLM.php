<?php


namespace App\Project\LogicManagerTg;


use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;



/**
 * @DESC Validates email unique in users table
 */
class OrderSendMassageLM
{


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

        $product_price = number_format($product->price, 0, ',');
        $sum_prise_payment = number_format($sum_prise_payment, 0, ',');
        $sum_prise = number_format($sum_prise, 0, ',');

        if ($attributes) {
            foreach ($attributes as $key => $value) {
                if (is_array($value)) {
                    $value = implode(', ', $value);
                }
                $attributes_txt .= "*$key:* $value\n";
            }
        }

        $link_product = \product_url($product);

        $message_txt = "👏 *Новый заказ*\n\n";

        $message_txt .= "🤳‍ _Покупатель:_\n";
        $message_txt .= "*Номер телефона:* `+996{$user->phone}`\n";
        // TODO: временно отключено — регион, район и стоимость доставки по городам не показываем.
        // $message_txt .= "*Регион:* `{$user->regions_name}`\n";
        // $message_txt .= "*Район:* `{$user->districts_name}`\n";
        $message_txt .= "*Адрес:* `{$user->address}`\n\n";

        $message_txt .= "🛍 _Товар:_\n";
        $message_txt .= "*Товар id:* `{$product->id}`\n";
        $message_txt .= "*Название товара:* `{$product->name}`\n";
        $message_txt .= "*Цена: {$product_price}*\n";
        $message_txt .= "*Общая сумма: {$sum_prise}*\n";
        // $message_txt .= "*Цена доставки: {$user->prise_delivery}*\n";
        $message_txt .= "*Количество товара: $count*\n";
        $message_txt .= "*Сумма к оплате: $sum_prise_payment*\n\n";

        $message_txt .= "📝 _Атрибуты:_\n$attributes_txt";

        TgManager::sendMessages(
            $tg_bot, [
            'i_buttons' => ['🛍 Страница с товаром' => $link_product],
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
        $prise = $sum_prise;

        $sum_prise = number_format($sum_prise, 0, ',');
        // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не добавляем.
        // $sum_prise_payment = number_format($prise + $user->prise_delivery, 0, ',');
        $sum_prise_payment = number_format($prise, 0, ',');

        $link_product = url('/users/UsersBasketOrders?order_id=' . $order_id . '&user_id=' . $user->id);

        $message_txt = "👏 *Новый заказ*\n\n";

        $message_txt .= "🤳‍ _Покупатель:_\n";
        $message_txt .= "*Номер телефона:* `+996{$user->phone}`\n";
        // TODO: временно отключено — регион, район и стоимость доставки по городам не показываем.
        // $message_txt .= "*Регион:* `{$user->regions_name}`\n";
        // $message_txt .= "*Район:* `{$user->districts_name}`\n";
        $message_txt .= "*Адрес:* `{$user->address}`\n\n";

        $message_txt .= "🛒 _Корзина:_\n";
        $message_txt .= "*Общая сумма: {$sum_prise}*\n";
        // $message_txt .= "*Цена доставки: {$user->prise_delivery}*\n";
        $message_txt .= "*Количество товара: $count*\n";
        $message_txt .= "*Сумма к оплате: $sum_prise_payment*\n\n";

        TgManager::sendMessages(
            $tg_bot, [
            'i_buttons' => ['🛒 Страница с корзиной' => $link_product],
            'i_text' => $message_txt,
        ]);
    }


}
