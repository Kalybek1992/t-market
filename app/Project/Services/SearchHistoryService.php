<?php

namespace App\Project\Services;

use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

/**
 * История поисковых запросов пользователя в Redis.
 *
 * Ключ строится по id авторизованного пользователя (BuyerUsers::$user),
 * для гостей — по отпечатку User-Agent (как корзина и избранное).
 * Храним только уникальные запросы, последние MAX_ITEMS, свежие — в начале.
 */
class SearchHistoryService
{
    public const MAX_ITEMS = 12;
    private const TTL_SECONDS = 2592000; // 30 дней
    private const KEY_PREFIX = 'tm:search:recent:';

    public static function normalizeQuery(string $query): string
    {
        $query = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $query) ?? $query;
        $query = preg_replace('/\s+/u', ' ', $query) ?? $query;
        $query = trim($query);

        if (mb_strlen($query) > 80) {
            $query = rtrim(mb_substr($query, 0, 80));
        }

        return $query;
    }

    public static function ownerKey(Request $request): string
    {
        $user = BuyerUsers::$user ?? null;
        $userId = 0;

        if (is_object($user)) {
            $userId = (int) ($user->id ?? 0);
        } elseif (is_array($user)) {
            $userId = (int) ($user['id'] ?? 0);
        }

        if ($userId > 0) {
            return 'user:' . $userId;
        }

        $userAgent = (string) $request->userAgent();

        return 'guest:' . sha1($userAgent !== '' ? $userAgent : 'unknown');
    }

    private static function redisKey(Request $request): string
    {
        return self::KEY_PREFIX . self::ownerKey($request);
    }

    /**
     * Последние запросы (от новых к старым), без повторов.
     *
     * @return array<int, string>
     */
    public static function recent(Request $request): array
    {
        try {
            $items = Redis::connection()->lRange(self::redisKey($request), 0, self::MAX_ITEMS - 1);
            if (!is_array($items)) {
                return [];
            }

            $result = [];
            $seen = [];
            foreach ($items as $item) {
                $normalized = self::normalizeQuery((string) $item);
                if ($normalized === '') {
                    continue;
                }
                $lower = mb_strtolower($normalized);
                if (isset($seen[$lower])) {
                    continue;
                }
                $seen[$lower] = true;
                $result[] = $normalized;
                if (count($result) >= self::MAX_ITEMS) {
                    break;
                }
            }

            return $result;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Запоминает запрос: повторный не дублируется, а поднимается в начало.
     */
    public static function remember(Request $request, string $query): void
    {
        $query = self::normalizeQuery($query);
        if ($query === '') {
            return;
        }

        try {
            $key = self::redisKey($request);
            $existing = Redis::connection()->lRange($key, 0, self::MAX_ITEMS - 1);
            $lower = mb_strtolower($query);
            $next = [$query];

            foreach ((array) $existing as $item) {
                $normalized = self::normalizeQuery((string) $item);
                if ($normalized === '' || mb_strtolower($normalized) === $lower) {
                    continue;
                }
                $next[] = $normalized;
                if (count($next) >= self::MAX_ITEMS) {
                    break;
                }
            }

            self::write($request, $next);
        } catch (\Throwable $e) {
            // История поиска не должна ломать поиск, если Redis недоступен.
        }
    }

    /**
     * Удаляет один запрос или всю историю ($query === null).
     */
    public static function forget(Request $request, ?string $query = null): void
    {
        try {
            $key = self::redisKey($request);
            $redis = Redis::connection();

            if ($query === null) {
                $redis->del($key);
                return;
            }

            $query = self::normalizeQuery($query);
            if ($query === '') {
                return;
            }

            $lower = mb_strtolower($query);
            $existing = $redis->lRange($key, 0, self::MAX_ITEMS - 1);
            $next = [];

            foreach ((array) $existing as $item) {
                $normalized = self::normalizeQuery((string) $item);
                if ($normalized === '' || mb_strtolower($normalized) === $lower) {
                    continue;
                }
                $next[] = $normalized;
            }

            self::write($request, $next);
        } catch (\Throwable $e) {
            // Тихий фолбэк: поиск продолжает работать без Redis.
        }
    }

    /**
     * @param array<int, string> $items
     */
    private static function write(Request $request, array $items): void
    {
        $key = self::redisKey($request);
        $redis = Redis::connection();
        $redis->del($key);

        if (!$items) {
            return;
        }

        foreach ($items as $item) {
            $redis->rPush($key, $item);
        }

        $redis->expire($key, self::TTL_SECONDS);
    }
}
