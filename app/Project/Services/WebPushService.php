<?php

namespace App\Project\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    public static function isConfigured(): bool
    {
        return self::publicKey() !== '' && self::privateKey() !== '';
    }

    public static function publicKey(): string
    {
        return trim((string) config('services.webpush.public_key', ''));
    }

    public static function privateKey(): string
    {
        return trim((string) config('services.webpush.private_key', ''));
    }

    public static function sendToUser(int $userId, string $title, string $body, ?string $url = null, array $options = []): void
    {
        if ($userId < 1 || !self::isConfigured()) {
            return;
        }

        try {
            if (!Schema::hasTable('push_subscriptions')) {
                return;
            }
            $subscriptions = DB::table('push_subscriptions')->where('user_id', $userId)->get();
            if ($subscriptions->isEmpty()) {
                return;
            }

            $payload = json_encode([
                'title' => mb_substr(trim($title), 0, 180),
                'body' => mb_substr(trim($body), 0, 500),
                'url' => $url ?: '/',
                'icon' => '/icons/icon-192.png',
                'badge' => '/icons/badge-96.png',
                'tag' => (string) ($options['tag'] ?? ('tm-' . $userId . '-' . time())),
                'type' => (string) ($options['type'] ?? 'notification'),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            if (!is_string($payload)) {
                return;
            }

            $webPush = self::client();
            foreach ($subscriptions as $row) {
                $endpoint = trim((string) ($row->endpoint ?? ''));
                $p256dh = trim((string) ($row->p256dh ?? ''));
                $auth = trim((string) ($row->auth ?? ''));
                if ($endpoint === '' || $p256dh === '' || $auth === '') {
                    continue;
                }
                try {
                    $subscription = Subscription::create([
                        'endpoint' => $endpoint,
                        'publicKey' => $p256dh,
                        'authToken' => $auth,
                        'contentEncoding' => $row->content_encoding ?: 'aesgcm',
                    ]);
                    $webPush->queueNotification($subscription, $payload, [
                        'TTL' => 86400,
                        'urgency' => 'normal',
                    ]);
                } catch (\Throwable $e) {
                    self::markError($endpoint, $e->getMessage());
                }
            }

            foreach ($webPush->flush() as $report) {
                $endpoint = $report->getEndpoint();
                if ($report->isSuccess()) {
                    self::markSuccess($endpoint);
                    continue;
                }
                if ($report->isSubscriptionExpired()) {
                    DB::table('push_subscriptions')->where('endpoint_hash', hash('sha256', $endpoint))->delete();
                    continue;
                }
                self::markError($endpoint, $report->getReason());
            }
        } catch (\Throwable $e) {
            Log::warning('WebPush send failed: ' . $e->getMessage());
        }
    }

    public static function sendToSupportOperators(string $title, string $body, ?string $url = null, array $options = []): void
    {
        if (!self::isConfigured()) {
            return;
        }
        try {
            $ids = DB::table('buyer_users')
                ->where('support_operator', 1)
                ->pluck('id')
                ->map(static fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->values()
                ->all();
            if ($ids === []) {
                $shopOwnerIds = DB::table('user_shop')->pluck('user_id')->map(static fn ($id) => (int) $id)->filter()->unique()->all();
                $ids = $shopOwnerIds;
            }
            foreach ($ids as $id) {
                self::sendToUser($id, $title, $body, $url, $options);
            }
        } catch (\Throwable $e) {
            Log::warning('WebPush operator send failed: ' . $e->getMessage());
        }
    }

    public static function notifySupportMessage(int $conversationId, string $senderType, string $body, ?int $messageId = null): void
    {
        if (!self::isConfigured() || $conversationId < 1) {
            return;
        }
        try {
            $thread = DB::table('support_conversations')->where('id', $conversationId)->first();
            if (!$thread) {
                return;
            }
            $text = trim($body);
            if ($text === '') {
                $text = 'Новое вложение в чате поддержки';
            }
            $preview = mb_substr(preg_replace('/\s+/u', ' ', $text), 0, 240);
            if ($senderType === 'customer') {
                self::sendToSupportOperators(
                    'Новое сообщение в поддержку',
                    $preview,
                    url('/seller/support/' . $conversationId),
                    ['type' => 'support', 'tag' => 'support-op-' . $conversationId]
                );
            } else {
                $customerId = (int) ($thread->user_id ?? 0);
                if ($customerId > 0) {
                    self::sendToUser(
                        $customerId,
                        'Ответ поддержки T-MARKET',
                        $preview,
                        url('/support?conversation=' . $conversationId),
                        ['type' => 'support', 'tag' => 'support-' . $conversationId]
                    );
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WebPush support notification failed: ' . $e->getMessage());
        }
    }

    private static function client(): WebPush
    {
        $httpClient = null;
        if (class_exists(\GuzzleHttp\Client::class)) {
            $httpClient = new \GuzzleHttp\Client([
                'timeout' => 8,
                'connect_timeout' => 4,
                'http_errors' => false,
            ]);
        }

        return new WebPush([
            'VAPID' => [
                'subject' => (string) config('services.webpush.subject', 'mailto:support@tmarket.kg'),
                'publicKey' => self::publicKey(),
                'privateKey' => self::privateKey(),
            ],
        ], [
            'TTL' => 86400,
            'urgency' => 'normal',
        ], $httpClient);
    }

    private static function markSuccess(string $endpoint): void
    {
        try {
            DB::table('push_subscriptions')
                ->where('endpoint_hash', hash('sha256', $endpoint))
                ->update([
                    'last_success_at' => now(),
                    'last_error' => null,
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
        }
    }

    private static function markError(string $endpoint, string $error): void
    {
        try {
            DB::table('push_subscriptions')
                ->where('endpoint_hash', hash('sha256', $endpoint))
                ->update([
                    'last_error' => mb_substr($error, 0, 1000),
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
        }
    }
}
