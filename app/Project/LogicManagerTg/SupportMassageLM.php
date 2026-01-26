<?php


namespace App\Project\LogicManagerTg;


use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;



/**
 * @DESC Validates email unique in users table
 */
class SupportMassageLM
{


    public static function supportMassage($phone, $massage):void
    {
        $tg_bot = new TgBot('7659877584:AAF5hg1qtgANYRrhguwIPZFftbViFv_FIPE', '5204778806');

        $user = BuyerUsers::$user;
        $user_id = $user->id ?? "нет";

        $message_txt = "🤳 *Сообщение к поддержке*\n\n";

        $message_txt .= "*Номер телефона клиента:* `$phone`\n";
        $message_txt .= "*ID клиента:* `$user_id`\n\n";

        $message_txt .= "_Сообщение от клиента:_ \n`$massage`";



        TgManager::sendMessages(
            $tg_bot, [
            'r_text' => $message_txt,
        ]);
    }


}
