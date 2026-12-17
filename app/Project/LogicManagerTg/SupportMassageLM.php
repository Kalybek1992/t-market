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


    public static function supportMassage($phone, $massage): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            \Illuminate\Support\Facades\Log::info('Сообщение поддержки пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return;
        }

        $tg_bot = new TgBot($token, $chatId);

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
