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


    public static function orderProduct($count, $attributes):void
    {
        $tg_bot = new TgBot('7659877584:AAF5hg1qtgANYRrhguwIPZFftbViFv_FIPE', '5204778806');

        $user = BuyerUsers::$user;
        $product = Products::$product;
        $sum_prise = $product->price * $count;
        $sum_prise_payment = ($product->price * $count) + $user->prise_delivery;
        $attributes_txt = '';

        $product_price = number_format($product->price, 0, ',');
        $sum_prise_payment = number_format($sum_prise_payment, 0, ',');
        $sum_prise = number_format($sum_prise, 0, ',');

        if ($attributes){
            foreach ($attributes as $key => $value) {
                $attributes_txt .= "*$key:* $value\n";
            }
        }

        $link_product = 'https://kosolove.ru/product/productOrderPage?product_id=';

        $message_txt = "👏 *Новый заказ*\n\n";

        $message_txt .= "🤳‍ _Покупатель:_\n";
        $message_txt .= "*Номер телефона:* `+996{$user->phone}`\n";
        $message_txt .= "*Регион:* `{$user->regions_name}`\n";
        $message_txt .= "*Район:* `{$user->districts_name}`\n";
        $message_txt .= "*Адрес:* `{$user->address}`\n\n";

        $message_txt .= "🛍 _Товар:_\n";
        $message_txt .= "*Товар id:* `{$product->id}`\n";
        $message_txt .= "*Название товара:* `{$product->name}`\n";
        $message_txt .= "*Цена: {$product_price}*\n";
        $message_txt .= "*Общая сумма: {$sum_prise}*\n";
        $message_txt .= "*Цена доставки: {$user->prise_delivery}*\n";
        $message_txt .= "*Количество товара: $count*\n";
        $message_txt .= "*Сумма к оплате: $sum_prise_payment*\n\n";

        $message_txt .= "📝 _Атрибуты:_\n$attributes_txt";
        $link_product .= $product->id;


        TgManager::sendMessages(
            $tg_bot, [
            'i_buttons' => ['🛍 Страница с товаром' => $link_product],
            'i_text' => $message_txt,
        ]);
    }


    public static function orderProductBasket($count, $sum_prise, $order_id,):void
    {
        $tg_bot = new TgBot('7659877584:AAF5hg1qtgANYRrhguwIPZFftbViFv_FIPE', '5204778806');
        $user = BuyerUsers::$user;
        $prise = $sum_prise;

        $sum_prise = number_format($sum_prise, 0, ',');
        $sum_prise_payment = number_format($prise + $user->prise_delivery, 0, ',');

        $link_product = 'https://kosolove.ru/users/UsersBasketOrders?order_id=';

        $message_txt = "👏 *Новый заказ*\n\n";

        $message_txt .= "🤳‍ _Покупатель:_\n";
        $message_txt .= "*Номер телефона:* `+996{$user->phone}`\n";
        $message_txt .= "*Регион:* `{$user->regions_name}`\n";
        $message_txt .= "*Район:* `{$user->districts_name}`\n";
        $message_txt .= "*Адрес:* `{$user->address}`\n\n";

        $message_txt .= "🛒 _Корзина:_\n";
        $message_txt .= "*Общая сумма: {$sum_prise}*\n";
        $message_txt .= "*Цена доставки: {$user->prise_delivery}*\n";
        $message_txt .= "*Количество товара: $count*\n";
        $message_txt .= "*Сумма к оплате: $sum_prise_payment*\n\n";

        $link_product .= $order_id;
        $link_product .= "&user_id=$user->id";


        TgManager::sendMessages(
            $tg_bot, [
            'i_buttons' => ['🛒 Страница с корзиной' => $link_product],
            'i_text' => $message_txt,
        ]);
    }


}
