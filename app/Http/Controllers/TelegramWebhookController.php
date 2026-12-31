<?php

namespace App\Http\Controllers;

use App\Project\Services\SupportRealtime;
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
                . "Чтобы ответить покупателю, ответьте (Reply) на уведомление о его сообщении в этом чате — текст ответа появится в чате поддержки на сайте.\n"
                . "Также можно использовать команду: <code>/reply НОМЕР_ОБРАЩЕНИЯ текст ответа</code>";
            $this->sendTelegramMessage($chatId, $help);
            return response()->json(['ok' => true]);
        }

        if (!$this->hasSupportTables()) {
            return response()->json(['ok' => true]);
        }

        $conversationId = 0;
        $replyToMessageId = null;
        $body = $text;

        if ($replyTo > 0) {
            $link = DB::table('support_telegram_links')
                ->where('telegram_chat_id', $chatId)
                ->where('telegram_message_id', $replyTo)
                ->first();
            if ($link) {
                $conversationId = (int) $link->conversation_id;
                $replyToMessageId = $link->support_message_id ? (int) $link->support_message_id : null;
            }
        }

        if ($conversationId <= 0 && preg_match('/^\/reply\s+(\d+)\s+([\s\S]+)$/u', $text, $matches)) {
            $conversationId = (int) $matches[1];
            $body = trim($matches[2]);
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

    private function sendTelegramMessage(string $chatId, string $text): void
    {
        $token = (string) config('services.telegram.bot_token', '');
        if ($token === '') {
            return;
        }
        try {
            $ch = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query([
                    'chat_id' => $chatId,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                ]),
                CURLOPT_CONNECTTIMEOUT_MS => 3000,
                CURLOPT_TIMEOUT_MS => 7000,
            ]);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Throwable $e) {
            Log::warning('Telegram webhook reply send failed: ' . $e->getMessage());
        }
    }
}
