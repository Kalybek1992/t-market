<?php


namespace App\Project\LogicManagerTg;


use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;



/**
 * @DESC Формирует уведомление о вопросе покупателя в поддержку и отправляет его в Telegram.
 */
class SupportMassageLM
{
    private static function esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function supportMassage($phone, $massage, array $context = []): ?int
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            \Illuminate\Support\Facades\Log::info('Сообщение поддержки пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return null;
        }

        $tg_bot = new TgBot($token, $chatId);

        $user = BuyerUsers::$user;
        $user_id = $user->id ?? 'нет';
        $phoneFormatted = function_exists('format_display_phone')
            ? format_display_phone((string) $phone)
            : (string) $phone;

        $message_txt = "🛟 <b>Новое обращение в поддержку</b>\n\n";

        $message_txt .= "👤 <b>Клиент</b>\n";
        $message_txt .= "Телефон: <code>" . self::esc($phoneFormatted) . "</code>\n";
        $message_txt .= "ID клиента: <code>" . self::esc($user_id) . "</code>\n";

        $topicLabel = trim((string) ($context['topic_label'] ?? ''));
        if ($topicLabel !== '' || !empty($context['conversation_id'])) {
            $message_txt .= "Тема: <b>" . self::esc($topicLabel ?: 'Другой вопрос') . "</b>";
            if (!empty($context['conversation_id'])) {
                $message_txt .= " · обращение #" . self::esc($context['conversation_id']);
            }
            $message_txt .= "\n";
        }

        $productName = trim((string) ($context['product_name'] ?? ''));
        if ($productName !== '' || !empty($context['product_id'])) {
            $message_txt .= "\n📦 <b>Товар</b>\n";
            if (!empty($context['product_id'])) {
                $message_txt .= "ID: <code>" . self::esc($context['product_id']) . "</code>\n";
            }
            if ($productName !== '') {
                $message_txt .= "<b>" . self::esc($productName) . "</b>\n";
            }
        }

        $orderLabel = trim((string) ($context['order_label'] ?? ''));
        if ($orderLabel !== '' || !empty($context['order_id'])) {
            $message_txt .= "\n🧾 <b>Заказ</b>\n";
            $orderTitle = '№ ' . ($orderLabel !== '' ? $orderLabel : (string) ($context['order_id'] ?? ''));
            if (!empty($context['order_is_cart'])) {
                $orderTitle .= ' · из корзины';
            }
            $message_txt .= "Номер: <b>" . self::esc($orderTitle) . "</b>\n";

            $orderDate = trim((string) ($context['order_date_label'] ?? ''));
            if ($orderDate !== '') {
                $message_txt .= "Дата: " . self::esc($orderDate) . "\n";
            }

            $itemsCount = (int) ($context['order_items_count'] ?? 0);
            $quantity = (int) ($context['order_quantity'] ?? 0);
            if ($itemsCount > 0 || $quantity > 0) {
                $parts = [];
                if ($itemsCount > 0) {
                    $parts[] = $itemsCount . ' ' . (function_exists('plural_ru') ? plural_ru($itemsCount, 'позиция', 'позиции', 'позиций') : 'поз.');
                }
                if ($quantity > 0) {
                    $parts[] = $quantity . ' шт.';
                }
                $message_txt .= "Состав: " . self::esc(implode(' · ', $parts)) . "\n";
            }

            $orderItemsText = trim((string) ($context['order_items_text'] ?? ''));
            if ($orderItemsText !== '') {
                $message_txt .= "Товары: " . self::esc($orderItemsText) . "\n";
            }

            if (isset($context['order_total']) && (float) $context['order_total'] > 0) {
                $message_txt .= "Сумма заказа: <b>" . self::esc(number_format((float) $context['order_total'], 0, ',', ' ')) . " KGS</b>\n";
            }
        }

        $message_txt .= "\n💬 <b>Сообщение</b>\n";
        $message_txt .= self::esc((string) $massage);
        $attachmentName = trim((string) ($context['attachment_name'] ?? ''));
        if ($attachmentName !== '') {
            $message_txt .= "\n📎 Файл: " . self::esc($attachmentName);
        }
        $replyPreview = trim((string) ($context['reply_preview'] ?? ''));
        if ($replyPreview !== '') {
            $message_txt .= "\n↪ Ответ на: " . self::esc(mb_substr($replyPreview, 0, 240));
        }
        $message_txt .= "\n\n↩ <i>Ответьте на это сообщение в Telegram — ответ появится в чате покупателя.</i>";

        TgManager::sendMessages(
            $tg_bot, [
                'r_text' => $message_txt,
            ]);

        $telegramMessageId = $tg_bot->send_message_id ? (int) $tg_bot->send_message_id : null;
        if ($telegramMessageId && !empty($context['conversation_id'])) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('support_telegram_links')) {
                    \Illuminate\Support\Facades\DB::table('support_telegram_links')->updateOrInsert(
                        [
                            'telegram_chat_id' => (string) $chatId,
                            'telegram_message_id' => $telegramMessageId,
                        ],
                        [
                            'conversation_id' => (int) $context['conversation_id'],
                            'support_message_id' => !empty($context['support_message_id']) ? (int) $context['support_message_id'] : null,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Не удалось сохранить связь Telegram-сообщения с обращением: ' . $e->getMessage());
            }
        }

        return $telegramMessageId;
    }
}
