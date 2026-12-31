<?php

namespace App\Project\LogicManagerTg;

use App\Base\HttpRequests\TgBot;
use App\Project\Models\BuyerUsers;
use App\Project\Services\TelegramMessageData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Формирует подробное уведомление о сообщении покупателя в поддержку и отправляет его в Telegram.
 */
class SupportMassageLM
{
    private static function esc($value): string
    {
        return TelegramMessageData::esc($value);
    }

    private static function money($value): string
    {
        return number_format((float) $value, 0, ',', ' ');
    }

    public static function supportMassage($phone, $massage, array $context = []): ?int
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::info('Сообщение поддержки пропущено: не настроены TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID.');
            return null;
        }

        $user = BuyerUsers::$user;
        $userId = (int) ($context['user_id'] ?? ($user->id ?? 0));
        $buyer = TelegramMessageData::buyer($userId, (string) $phone, is_object($user) ? $user : null);

        $conversationId = (int) ($context['conversation_id'] ?? 0);
        $supportMessageId = (int) ($context['support_message_id'] ?? 0);
        $topicLabel = trim((string) ($context['topic_label'] ?? ''));
        $messageTs = (int) ($context['message_created_at'] ?? 0) ?: time();
        $messageBody = trim((string) $massage);
        if ($messageBody === '') {
            $messageBody = 'Покупатель отправил вложение.';
        }
        $attachmentName = trim((string) ($context['attachment_name'] ?? ''));
        $replyPreview = trim((string) ($context['reply_preview'] ?? ''));

        $product = null;
        $productId = (int) ($context['product_id'] ?? 0);
        if ($productId > 0 || !empty($context['product_name'])) {
            $product = TelegramMessageData::product(
                $productId > 0 ? $productId : null,
                isset($context['product_name']) ? (string) $context['product_name'] : null
            );
            if ($product && !empty($context['product_url'])) {
                $product['url'] = (string) $context['product_url'];
            }
        }

        $orderId = (int) ($context['order_id'] ?? 0);
        $order = $orderId > 0 ? TelegramMessageData::order($orderId) : null;
        $orderLabel = trim((string) ($context['order_label'] ?? ''));
        $orderDateLabel = trim((string) ($context['order_date_label'] ?? ''));

        $lines = [];
        $lines[] = '💬 <b>Новое сообщение в поддержку</b>';
        $lines[] = '';
        $lines[] = '👤 <b>Покупатель</b>';
        $lines[] = 'Имя: <b>' . self::esc($buyer['name']) . '</b>';
        $lines[] = 'Телефон: <code>' . self::esc($buyer['phone']) . '</code>';
        $lines[] = 'ID покупателя: <code>' . ($buyer['id'] > 0 ? (int) $buyer['id'] : '—') . '</code>';
        $lines[] = 'Регион: ' . self::esc($buyer['region']);
        $lines[] = 'Район: ' . self::esc($buyer['district']);
        $lines[] = 'Адрес: ' . self::esc($buyer['address']);
        $lines[] = '';
        $lines[] = '📨 <b>Обращение</b>';
        $lines[] = 'Номер: <b>' . ($conversationId > 0 ? '#' . $conversationId : '—') . '</b>';
        $lines[] = 'Тема: <b>' . self::esc($topicLabel !== '' ? $topicLabel : 'Обращение в поддержку') . '</b>';
        $lines[] = 'Дата и время: <b>' . self::esc(TelegramMessageData::dateTime($messageTs)) . '</b>';

        if ($product) {
            $lines[] = '';
            $lines[] = '🛍 <b>Товар</b>';
            if (!empty($product['id'])) {
                $lines[] = 'ID: <code>' . (int) $product['id'] . '</code>';
            }
            $productName = self::esc($product['name']);
            if (!empty($product['url'])) {
                $lines[] = 'Название: <a href="' . self::esc($product['url']) . '">' . $productName . '</a>';
                $lines[] = 'Ссылка: <a href="' . self::esc($product['url']) . '">открыть товар</a>';
            } else {
                $lines[] = 'Название: <b>' . $productName . '</b>';
            }
            if (isset($product['price']) && (float) $product['price'] > 0) {
                $lines[] = 'Цена: <b>' . self::money($product['price']) . ' KGS</b>';
            }
        }

        if ($order || $orderId > 0) {
            $lines[] = '';
            $lines[] = '🧾 <b>Заказ</b>';
            if ($order) {
                $orderIds = $order['order_ids'] ?: [$order['id']];
                $lines[] = 'Номер: <b>' . implode(', ', array_map(static fn ($id) => '#' . (int) $id, $orderIds)) . '</b>';
                $lines[] = 'Дата и время: <b>' . self::esc(TelegramMessageData::dateTime((int) $order['date_ts'])) . '</b>';
                $lines[] = 'Позиций: <b>' . count($order['items']) . '</b> · Товаров: <b>' . (int) $order['quantity'] . ' шт.</b>';
                $lines[] = 'Сумма: <b>' . self::money($order['total']) . ' KGS</b>';
                if (!empty($order['items'])) {
                    $lines[] = 'Состав:';
                    foreach ($order['items'] as $index => $item) {
                        $label = $item['url'] !== ''
                            ? '<a href="' . self::esc($item['url']) . '">' . self::esc($item['name']) . '</a>'
                            : self::esc($item['name']);
                        $lines[] = ($index + 1) . '. ' . $label
                            . ' (ID <code>' . (int) $item['product_id'] . '</code>) — '
                            . (int) $item['quantity'] . ' шт. · <b>'
                            . self::money($item['total']) . ' KGS</b>';
                    }
                }
            } else {
                $lines[] = 'Номер: <b>#' . self::esc($orderLabel !== '' ? $orderLabel : $orderId) . '</b>';
                if ($orderDateLabel !== '') {
                    $lines[] = 'Дата и время: <b>' . self::esc($orderDateLabel) . '</b>';
                }
                $itemsCount = (int) ($context['order_items_count'] ?? 0);
                $quantity = (int) ($context['order_quantity'] ?? 0);
                if ($itemsCount > 0 || $quantity > 0) {
                    $parts = [];
                    if ($itemsCount > 0) {
                        $parts[] = 'Позиций: <b>' . $itemsCount . '</b>';
                    }
                    if ($quantity > 0) {
                        $parts[] = 'Товаров: <b>' . $quantity . ' шт.</b>';
                    }
                    $lines[] = implode(' · ', $parts);
                }
                if (isset($context['order_total']) && (float) $context['order_total'] > 0) {
                    $lines[] = 'Сумма: <b>' . self::money((float) $context['order_total']) . ' KGS</b>';
                }
                $itemsText = trim((string) ($context['order_items_text'] ?? ''));
                if ($itemsText !== '') {
                    $lines[] = 'Состав: ' . self::esc($itemsText);
                }
            }
        }

        $lines[] = '';
        $lines[] = '💬 <b>Сообщение</b>';
        $lines[] = self::esc($messageBody);
        if ($attachmentName !== '') {
            $lines[] = '📎 Файл: ' . self::esc($attachmentName);
        }
        if ($replyPreview !== '') {
            $lines[] = '↩ В ответ на: ' . self::esc(mb_substr($replyPreview, 0, 240));
        }

        $messageTxt = implode("\n", $lines);

        $buttons = [];
        if ($conversationId > 0) {
            $buttons['Ответить'] = 'support_reply:' . $conversationId . ':' . $supportMessageId;
        }
        $urlRow = [];
        if ($product && !empty($product['url'])) {
            $urlRow['🛍 Открыть товар'] = $product['url'];
        }
        if ($order && !empty($order['id'])) {
            $urlRow['🧾 Открыть заказ'] = TelegramMessageData::sellerOrdersUrl((int) $order['id']);
        }
        if ($conversationId > 0) {
            $urlRow['💬 Открыть чат'] = url('/seller/support/' . $conversationId);
        }
        if ($urlRow !== []) {
            $buttons[] = $urlRow;
        }

        $tg_bot = new TgBot($token, $chatId);
        TgManager::sendMessages($tg_bot, [
            'i_buttons' => $buttons,
            'i_text' => $messageTxt,
        ]);

        $telegramMessageId = $tg_bot->send_message_id ? (int) $tg_bot->send_message_id : null;
        if ($telegramMessageId && $conversationId > 0) {
            try {
                if (Schema::hasTable('support_telegram_links')) {
                    $values = [
                        'conversation_id' => $conversationId,
                        'support_message_id' => $supportMessageId > 0 ? $supportMessageId : null,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ];
                    if (Schema::hasColumn('support_telegram_links', 'is_reply_prompt')) {
                        $values['is_reply_prompt'] = false;
                    }
                    DB::table('support_telegram_links')->updateOrInsert(
                        [
                            'telegram_chat_id' => (string) $chatId,
                            'telegram_message_id' => $telegramMessageId,
                        ],
                        $values
                    );
                }
            } catch (\Throwable $e) {
                Log::warning('Не удалось сохранить связь Telegram-сообщения с обращением: ' . $e->getMessage());
            }
        }

        return $telegramMessageId;
    }
}
