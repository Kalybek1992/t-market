<?php

namespace App\Project\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupportRealtime
{
    public static function channelsFor(?object $user, ?int $conversationId = null): array
    {
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return [];
        }
        $channels = [];
        if ((bool) ($user->support_operator ?? false)) {
            $channels[] = 'support.operators';
        } else {
            $channels[] = 'support.user.' . (int) $user->id;
        }
        if ($conversationId && (int) $conversationId > 0) {
            $channels[] = 'support.conversation.' . (int) $conversationId;
        }

        return array_values(array_unique($channels));
    }

    public static function tokenForUser(?object $user, ?int $conversationId = null): ?string
    {
        $channels = self::channelsFor($user, $conversationId);
        if ($channels === [] || !is_object($user)) {
            return null;
        }
        $appKey = (string) config('app.key', '');
        if ($appKey === '') {
            return null;
        }
        $payload = [
            'uid' => (int) $user->id,
            'channels' => $channels,
            'exp' => time() + 3600,
        ];
        $payloadB64 = self::base64urlEncode(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $secret = hash_hmac('sha256', 'support-ws-token', $appKey, true);
        $signature = hash_hmac('sha256', $payloadB64, $secret);

        return $payloadB64 . '.' . $signature;
    }

    public static function websocketUrl(?object $user, ?int $conversationId = null): ?string
    {
        $token = self::tokenForUser($user, $conversationId);
        if ($token === null) {
            return null;
        }
        $scheme = request()->isSecure() ? 'wss' : 'ws';
        $host = request()->getHost();
        $port = request()->getPort();
        $defaultPort = request()->isSecure() ? 443 : 80;
        $authority = $host . ($port && $port !== $defaultPort ? ':' . $port : '');

        return $scheme . '://' . $authority . '/ws?token=' . rawurlencode($token);
    }

    public static function messageCreated(int $conversationId, array $message): void
    {
        try {
            $thread = DB::table('support_conversations as c')
                ->leftJoin('buyer_users as u', 'u.id', '=', 'c.user_id')
                ->where('c.id', $conversationId)
                ->first([
                    'c.id', 'c.user_id', 'c.topic', 'c.subject', 'c.status',
                    'c.last_message_at', 'u.name as customer_name',
                ]);
            if (!$thread) {
                return;
            }

            $conversation = [
                'id' => (int) $thread->id,
                'topic' => (string) ($thread->topic ?? 'other'),
                'subject' => (string) ($thread->subject ?? ''),
                'status' => (string) ($thread->status ?? 'open'),
                'customer_name' => (string) ($thread->customer_name ?? ''),
                'last_message_at' => $thread->last_message_at,
                'message' => $message,
            ];

            $channels = ['support.conversation.' . $conversationId, 'support.operators'];
            if ((int) $thread->user_id > 0) {
                $channels[] = 'support.user.' . (int) $thread->user_id;
            }

            self::publish($channels, 'support.message.created', [
                'conversation_id' => $conversationId,
                'message' => $message,
                'conversation' => $conversation,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Support realtime publish failed: ' . $e->getMessage());
        }
    }

    public static function publish(array $channels, string $event, array $data): void
    {
        $host = (string) config('services.websocket.host', '127.0.0.1');
        $port = (int) config('services.websocket.port', 8082);
        $appKey = (string) config('app.key', '');
        $secret = (string) config('services.websocket.publish_secret', '');
        if ($secret === '') {
            $secret = hash('sha256', $appKey . '|support-ws-publish');
        }
        $body = json_encode([
            'channels' => array_values($channels),
            'event' => $event,
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        try {
            $ch = curl_init("http://{$host}:{$port}/publish");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'X-WS-Secret: ' . $secret,
                ],
                CURLOPT_CONNECTTIMEOUT_MS => 500,
                CURLOPT_TIMEOUT_MS => 1500,
            ]);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Throwable $e) {
            Log::warning('Support realtime publish request failed: ' . $e->getMessage());
        }
    }

    private static function base64urlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
