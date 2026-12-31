<?php

namespace App\Http\Controllers;

use App\Project\Models\BuyerUsers;
use App\Project\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PushSubscriptionController extends Controller
{
    public function status(): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user) && (int) ($user->id ?? 0) > 0, 401);
        $count = 0;
        if (Schema::hasTable('push_subscriptions')) {
            $count = (int) DB::table('push_subscriptions')->where('user_id', (int) $user->id)->count();
        }

        return response()->json([
            'configured' => WebPushService::isConfigured(),
            'public_key' => WebPushService::publicKey(),
            'subscriptions' => $count,
        ]);
    }

    public function subscribe(Request $request): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user) && (int) ($user->id ?? 0) > 0, 401);
        abort_unless(WebPushService::isConfigured(), 503, 'Push notifications are not configured.');

        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        $endpoint = trim((string) $data['endpoint']);
        if (!preg_match('#^https://#i', $endpoint)) {
            return response()->json(['ok' => false, 'message' => 'Некорректный push endpoint.'], 422);
        }
        $hash = hash('sha256', $endpoint);
        $now = now();
        $exists = DB::table('push_subscriptions')->where('endpoint_hash', $hash)->exists();
        $payload = [
            'user_id' => (int) $user->id,
            'endpoint' => $endpoint,
            'p256dh' => trim((string) $data['keys']['p256dh']),
            'auth' => trim((string) $data['keys']['auth']),
            'content_encoding' => (string) ($data['contentEncoding'] ?? 'aesgcm'),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'last_error' => null,
            'updated_at' => $now,
        ];
        if ($exists) {
            DB::table('push_subscriptions')->where('endpoint_hash', $hash)->update($payload);
        } else {
            DB::table('push_subscriptions')->insert($payload + [
                'endpoint_hash' => $hash,
                'created_at' => $now,
            ]);
        }

        return response()->json(['ok' => true, 'message' => 'Уведомления включены.']);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user) && (int) ($user->id ?? 0) > 0, 401);

        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
        ]);
        $hash = hash('sha256', trim((string) $data['endpoint']));
        DB::table('push_subscriptions')
            ->where('endpoint_hash', $hash)
            ->where('user_id', (int) $user->id)
            ->delete();

        return response()->json(['ok' => true, 'message' => 'Уведомления отключены.']);
    }
}
