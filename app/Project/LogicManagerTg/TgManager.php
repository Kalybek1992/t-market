<?php

namespace App\Project\LogicManagerTg;

use App\Base\HttpRequests\TgBot;

class TgManager
{

    /**
     * @param App\Base\HttpRequests\TgBot $tg_bot
     * @param array|null $answer_buttons
     * @param bool $edit
     * @return void
     */
    public static function sendMessages(TgBot $tg_bot, ?array $answer_buttons, bool $edit = false): void
    {
        try {
            if ($edit) {
                if ($answer_buttons['r_text'] ?? false) {
                    $tg_bot->RButtons($answer_buttons['r_buttons'] ?? []);
                    $tg_bot->editMessageText($answer_buttons['r_text']);
                }

                if ($answer_buttons['i_text'] ?? false) {
                    $tg_bot->IButtons($answer_buttons['i_buttons'] ?? []);
                    $tg_bot->editMessageText($answer_buttons['i_text']);
                }

            } else {
                if ($answer_buttons['r_text'] ?? false) {
                    $tg_bot->RButtons($answer_buttons['r_buttons'] ?? []);
                    $tg_bot->sendMessage($answer_buttons['r_text']);
                }

                if ($answer_buttons['i_text'] ?? false) {
                    $tg_bot->IButtons($answer_buttons['i_buttons'] ?? []);
                    $tg_bot->sendMessage($answer_buttons['i_text']);
                }

                if ($answer_buttons['photo_text'] ?? false) {
                    $tg_bot->IButtons($answer_buttons['i_buttons'] ?? []);
                    $tg_bot->sendPhoto($answer_buttons['photo'], $answer_buttons['photo_text']);
                }
                if ($answer_buttons['video_text'] ?? false) {
                    $tg_bot->IButtons($answer_buttons['i_buttons'] ?? []);
                    $tg_bot->sendVideo($answer_buttons['video'], $answer_buttons['video_text']);
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Telegram notification failed: ' . $e->getMessage());
        }
    }

}
