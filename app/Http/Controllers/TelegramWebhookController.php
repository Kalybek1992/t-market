<?php

namespace App\Http\Controllers;

use App\Project\Services\SupportRealtime;
use App\Project\Services\TelegramMessageData;
use App\Project\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $secret = (string) config('services.telegram.webhook_secret', '');
        if ($secret !== '') {
            $provided = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
            if ($provided === '' || !hash_equals($secret, $provided)) {
                return response()->json(['ok' => false, 'message' => 'Forbidden'], 403);
            }
        }

        $update = $request->json()->all();

        if (!empty($update['callback_query']) && is_array($update['callback_query'])) {
            return $this->handleCallbackQuery($update['callback_query']);
        }

        $message = $update['message'] ?? null;
        if (!is_array($message)) {
            return response()->json(['ok' => true]);
        }
        if (!empty($message['from']['is_bot'])) {
            return response()->json(['ok' => true]);
        }

        $chatId = (string) ($message['chat']['id'] ?? '');
        $text = trim((string) ($message['text'] ?? $message['caption'] ?? ''));
        $replyTo = (int) ($message['reply_to_message']['message_id'] ?? 0);
        if ($chatId === '' || $text === '') {
            return response()->json(['ok' => true]);
        }

        if (str_starts_with($text, '/start') || str_starts_with($text, '/help') || str_starts_with($text, '/chatid')) {
            $help = "ID этого чата: <code>" . htmlspecialchars($chatId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</code>\n\n"
                . "Чтобы ответить покупателю, нажмите кнопку <b>«Ответить»</b> под сообщением поддержки и напишите ответ следующим сообщением "
                . "или ответьте (Reply) прямо на уведомление о сообщении покупателя.\n"
                . "Также можно использовать команду: <code>/reply НОМЕР_ОБРАЩЕНИЯ текст ответа</code>";
            $this->sendTelegramMessage($chatId, $help);
            return response()->json(['ok' => true]);
        }

        if (!$this->hasSupportTables()) {
            return response()->json(['ok' => true]);
        }

        $conversationId = 0;
        $replyToMessageId = null;
        $isReplyPrompt = false;
        $body = $text;

        if ($replyTo > 0) {
            $link = DB::table('support_telegram_links')
                ->where('telegram_chat_id', $chatId)
                ->where('telegram_message_id', $replyTo)
                ->first();
            if ($link) {
                $conversationId = (int) $link->conversation_id;
                $replyToMessageId = $link->support_message_id ? (int) $link->support_message_id : null;
                $isReplyPrompt = !empty($link->is_reply_prompt);
            }
        }

        if ($conversationId <= 0 && preg_match('/^\/reply\s+(\d+)\s+([\s\S]+)$/u', $text, $matches)) {
            $conversationId = (int) $matches[1];
            $body = trim($matches[2]);
            $isReplyPrompt = false;
        }

        if ($conversationId <= 0) {
            return response()->json(['ok' => true]);
        }

        $thread = DB::table('support_conversations')->where('id', $conversationId)->first();
        if (!$thread) {
            $this->sendTelegramMessage($chatId, 'Обращение #' . $conversationId . ' не найдено.');
            return response()->json(['ok' => true]);
        }

        $body = trim($body);
        if ($body === '') {
            return response()->json(['ok' => true]);
        }
        $body = mb_substr($body, 0, 4000);
        $operatorId = $this->operatorUserId();

        $now = now();
        $messageId = (int) DB::transaction(function () use ($conversationId, $operatorId, $replyToMessageId, $body, $now) {
            $messageId = (int) DB::table('support_messages')->insertGetId([
                'conversation_id' => $conversationId,
                'user_id' => $operatorId,
                'sender_type' => 'support',
                'reply_to_id' => $replyToMessageId ?: null,
                'body' => $body,
                'attachment_path' => null,
                'attachment_name' => null,
                'attachment_mime' => null,
                'attachment_size' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('support_conversations')->where('id', $conversationId)->update([
                'status' => 'open',
                'last_message_at' => $now,
                'updated_at' => $now,
            ]);

            return $messageId;
        });

        try {
            $presenter = app(SupportChatController::class);
            SupportRealtime::messageCreated($conversationId, $presenter->presentMessage($messageId));
            WebPushService::notifySupportMessage($conversationId, 'support', $body, $messageId);
        } catch (\Throwable $e) {
            Log::warning('Telegram support reply realtime/broadcast error: ' . $e->getMessage());
        }

        if ($isReplyPrompt && $replyTo > 0) {
            try {
                $this->telegramApi('editMessageText', [
                    'chat_id' => $chatId,
                    'message_id' => $replyTo,
                    'text' => "✅ <b>Ответ отправлен покупателю</b>\nОбращение #{$conversationId}",
                    'parse_mode' => 'HTML',
                ]);
            } catch (\Throwable $e) {
                Log::warning('Telegram reply prompt confirmation failed: ' . $e->getMessage());
            }
        }

        return response()->json(['ok' => true]);
    }

    private function handleCallbackQuery(array $callback): JsonResponse
    {
        $callbackId = (string) ($callback['id'] ?? '');
        if ($callbackId === '') {
            return response()->json(['ok' => true]);
        }

        $data = (string) ($callback['data'] ?? '');
        $message = $callback['message'] ?? null;
        if (!is_array($message) || !preg_match('/^support_reply:(\d+)(?::(\d+))?$/', $data, $matches)) {
            $this->answerCallbackQuery($callbackId, 'Кнопка устарела', true);
            return response()->json(['ok' => true]);
        }

        $chatId = (string) ($message['chat']['id'] ?? '');
        $messageId = (int) ($message['message_id'] ?? 0);
        $conversationId = (int) $matches[1];
        $payloadSupportMessageId = (int) ($matches[2] ?? 0);

        if ($chatId === '' || $conversationId <= 0 || !$this->hasSupportTables()) {
            $this->answerCallbackQuery($callbackId, 'Обращение не найдено', true);
            return response()->json(['ok' => true]);
        }

        $link = null;
        if ($messageId > 0) {
            $link = DB::table('support_telegram_links')
                ->where('telegram_chat_id', $chatId)
                ->where('telegram_message_id', $messageId)
                ->first();
        }

        $operatorChatId = trim((string) config('services.telegram.chat_id', ''));
        $linkedConversationId = $link ? (int) $link->conversation_id : 0;
        $thread = DB::table('support_conversations')
            ->where('id', $conversationId)
            ->first(['id', 'user_id']);

        $isLinked = $linkedConversationId === $conversationId;
        $isOperatorChat = $operatorChatId !== '' && $chatId === $operatorChatId;
        if (!$thread || (!$isLinked && !$isOperatorChat)) {
            $this->answerCallbackQuery($callbackId, 'Обращение не найдено или недоступно', true);
            return response()->json(['ok' => true]);
        }

        $supportMessageId = $isLinked && !empty($link->support_message_id)
            ? (int) $link->support_message_id
            : $payloadSupportMessageId;

        $this->answerCallbackQuery($callbackId, 'Напишите ответ следующим сообщением');

        $buyer = TelegramMessageData::buyer((int) $thread->user_id);
        $buyerSuffix = $buyer['name'] !== '—' ? ' · ' . TelegramMessageData::esc($buyer['name']) : '';
        $promptText = "✍️ <b>Ответ покупателю</b>\n"
            . "Обращение #{$conversationId}{$buyerSuffix}\n"
            . "Напишите текст ответа следующим сообщением — он уйдёт покупателю в чат T-MARKET.";

        $replyMarkup = [
            'force_reply' => true,
            'selective' => true,
            'input_field_placeholder' => 'Текст ответа покупателю…',
        ];
        $response = $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => $promptText,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($replyMarkup, JSON_UNESCAPED_UNICODE),
        ]);

        $promptMessageId = (int) ($response['result']['message_id'] ?? 0);
        if ($promptMessageId > 0) {
            try {
                $values = [
                    'conversation_id' => $conversationId,
                    'support_message_id' => $supportMessageId > 0 ? $supportMessageId : null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ];
                if (Schema::hasColumn('support_telegram_links', 'is_reply_prompt')) {
                    $values['is_reply_prompt'] = true;
                }
                DB::table('support_telegram_links')->updateOrInsert(
                    [
                        'telegram_chat_id' => $chatId,
                        'telegram_message_id' => $promptMessageId,
                    ],
                    $values
                );
            } catch (\Throwable $e) {
                Log::warning('Не удалось сохранить Telegram prompt ответа: ' . $e->getMessage());
            }
        }

        return response()->json(['ok' => true]);
    }

    private function hasSupportTables(): bool
    {
        try {
            return Schema::hasTable('support_conversations')
                && Schema::hasTable('support_messages')
                && Schema::hasTable('support_telegram_links');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function operatorUserId(): ?int
    {
        try {
            if (Schema::hasColumn('buyer_users', 'support_operator')) {
                $id = DB::table('buyer_users')->where('support_operator', 1)->orderBy('id')->value('id');
                if ($id) {
                    return (int) $id;
                }
            }
            $id = DB::table('user_shop')->orderBy('id')->value('user_id');
            return $id ? (int) $id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function answerCallbackQuery(string $callbackId, string $text = '', bool $showAlert = false): void
    {
        if ($callbackId === '') {
            return;
        }
        $params = ['callback_query_id' => $callbackId];
        if ($text !== '') {
            $params['text'] = mb_substr($text, 0, 200);
        }
        if ($showAlert) {
            $params['show_alert'] = 'true';
        }
        $this->telegramApi('answerCallbackQuery', $params);
    }

    private function sendTelegramMessage(string $chatId, string $text): void
    {
        $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ]);
    }

    private function telegramApi(string $method, array $params = []): array
    {
        $token = trim((string) config('services.telegram.bot_token', ''));
        if ($token === '') {
            return [];
        }

        try {
            $ch = curl_init('https://api.telegram.org/bot' . $token . '/' . $method);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($params),
                CURLOPT_CONNECTTIMEOUT_MS => 3000,
                CURLOPT_TIMEOUT_MS => 8000,
            ]);
            $raw = curl_exec($ch);
            $curlError = curl_error($ch);
            curl_close($ch);

            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (!is_array($decoded) || empty($decoded['ok'])) {
                Log::warning('Telegram API request failed: ' . $method, [
                    'curl_error' => $curlError,
                    'response' => is_string($raw) ? mb_substr($raw, 0, 300) : null,
                ]);
                return is_array($decoded) ? $decoded : [];
            }

            return $decoded;
        } catch (\Throwable $e) {
            Log::warning('Telegram API exception: ' . $method . ': ' . $e->getMessage());
            return [];
        }
    }
}
