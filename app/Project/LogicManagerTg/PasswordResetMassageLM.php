<?php

namespace App\Project\LogicManagerTg;

use App\Base\HttpRequests\TgBot;

class PasswordResetMassageLM
{
    private static function esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Отправляет код восстановления пароля менеджеру в Telegram.
     */
    public static function sendCode(string $phone, string $code): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            \Illuminate\Support\Facades\Log::info('Password reset code skipped: TELEGRAM_BOT_TOKEN/TELEGRAM_CHAT_ID not configured.');
            return;
        }

        $tg_bot = new TgBot($token, $chatId);
        $phoneFormatted = function_exists('format_display_phone')
            ? format_display_phone($phone)
            : $phone;

        $message_txt = "🔐 <b>Восстановление пароля</b>\n\n";
        $message_txt .= "Телефон: <code>" . self::esc($phoneFormatted) . "</code>\n";
        $message_txt .= "Код подтверждения: <code>" . self::esc($code) . "</code>\n\n";
        $message_txt .= "Код действует 15 минут. Передайте его покупателю после проверки номера.";

        TgManager::sendMessages(
            $tg_bot,
            ['r_text' => $message_txt]
        );
    }
}
