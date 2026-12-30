<?php

use App\Project\LogicPdoModel\FavoritesLM;

if (!function_exists('product_path')) {
    function product_path(mixed $product, ?string $slug = null): string
    {
        if (is_object($product)) {
            $id = $product->id ?? null;
            $slug = $slug ?? ($product->slug ?? null);
        } elseif (is_array($product)) {
            $id = $product['id'] ?? null;
            $slug = $slug ?? ($product['slug'] ?? null);
        } else {
            $id = $product;
        }

        if (!$id) {
            return '/catalog';
        }

        return '/product/' . (int) $id . ($slug ? '/' . rawurlencode((string) $slug) : '');
    }
}

if (!function_exists('product_url')) {
    function product_url(mixed $product, ?string $slug = null): string
    {
        return url(product_path($product, $slug));
    }
}

if (!function_exists('product_reviews_path')) {
    function product_reviews_path(mixed $product): string
    {
        if (is_object($product)) {
            $id = $product->id ?? null;
            $slug = $product->slug ?? null;
        } elseif (is_array($product)) {
            $id = $product['id'] ?? null;
            $slug = $product['slug'] ?? null;
        } else {
            $id = $product;
            $slug = null;
        }

        if (!$id) {
            return '/catalog';
        }

        $slug = $slug ? rawurlencode((string) $slug) : '';
        if ($slug !== '') {
            return '/product/' . (int) $id . '/' . $slug . '/reviews';
        }

        return '/product/' . (int) $id . '/reviews-page';
    }
}

if (!function_exists('product_reviews_url')) {
    function product_reviews_url(mixed $product): string
    {
        return url(product_reviews_path($product));
    }
}

if (!function_exists('catalog_path')) {
    function catalog_path(mixed $category = null, mixed $subcategory = null, mixed $type = null): string
    {
        $slugOf = static function ($value): ?string {
            if (is_object($value)) {
                return $value->slug ?? null;
            }
            if (is_array($value)) {
                return $value['slug'] ?? null;
            }
            return is_string($value) ? $value : null;
        };

        $categorySlug = $slugOf($category);
        $subcategorySlug = $slugOf($subcategory);
        $typeSlug = $slugOf($type);

        if (!$categorySlug) {
            return '/catalog';
        }

        $path = '/catalog/' . rawurlencode($categorySlug);

        if ($subcategorySlug) {
            $path .= '/' . rawurlencode($subcategorySlug);
            if ($typeSlug) {
                $path .= '/' . rawurlencode($typeSlug);
            }
        }

        return $path;
    }
}

if (!function_exists('shop_data')) {
    function shop_data(?int $shopId): array
    {
        static $shops = null;
        if ($shops === null) {
            $shops = \Illuminate\Support\Facades\DB::table('user_shop')->pluck('shop_name', 'id')->all();
        }

        if ($shopId && isset($shops[$shopId])) {
            return ['id' => $shopId, 'name' => $shops[$shopId]];
        }

        $firstId = array_key_first($shops);

        return [
            'id' => $firstId ?? 1,
            'name' => $firstId !== null ? $shops[$firstId] : 'T-MARKET',
        ];
    }
}

if (!function_exists('t')) {
    function t(string $key, array $replace = []): string
    {
        return \App\Project\Services\Translator::get($key, $replace);
    }
}

if (!function_exists('tr')) {
    function tr(?string $text): string
    {
        return \App\Project\Services\Translator::translate((string) $text);
    }
}

if (!function_exists('product_description')) {
    function product_description($product): string
    {
        if (!$product) {
            return '';
        }
        if (\App\Project\Services\Translator::isKyrgyz()) {
            $ky = trim((string) ($product->description_ky ?? ''));
            if ($ky !== '') {
                return $ky;
            }
        }
        return (string) ($product->description ?? '');
    }
}

if (!function_exists('shop_description')) {
    function shop_description($shop): string
    {
        if (!$shop) {
            return '';
        }
        if (\App\Project\Services\Translator::isKyrgyz()) {
            $ky = trim((string) ($shop->description_ky ?? ''));
            if ($ky !== '') {
                return $ky;
            }
        }
        return (string) ($shop->description ?? '');
    }
}

if (!function_exists('plural_ru')) {
    function plural_ru(int $number, string $one, string $few, string $many): string
    {
        $number = abs($number) % 100;
        if ($number >= 11 && $number <= 14) {
            return $many;
        }
        $number %= 10;
        if ($number === 1) {
            return $one;
        }
        if ($number >= 2 && $number <= 4) {
            return $few;
        }
        return $many;
    }
}

if (!function_exists('product_reviews_format_rows')) {
    function product_reviews_format_rows(array $rows): array
    {
        $reviews = [];
        foreach ($rows as $row) {
            $author = trim((string) ($row->author_name ?? '')) ?: 'Покупатель';
            $reviews[] = [
                'id' => (int) $row->id,
                'author' => $author,
                'initial' => mb_strtoupper(mb_substr($author, 0, 1)),
                'date' => date('d.m.Y', (int) ($row->created_at ?? time())),
                'rating' => max(1, min(5, (int) ($row->rating ?? 5))),
                'text' => (string) ($row->text ?? ''),
                'likes' => (int) ($row->base_likes ?? 0),
                'dislikes' => (int) ($row->base_dislikes ?? 0),
                'is_demo' => (bool) ($row->is_demo ?? false),
            ];
        }
        return $reviews;
    }
}

if (!function_exists('product_reviews')) {
    /**
     * Отзывы товара из БД (реальные + перенесённые демо-отзывы),
     * новые отзывы показываются первыми.
     */
    function product_reviews(int $productId): array
    {
        static $cache = [];
        $productId = max(1, $productId);
        if (isset($cache[$productId])) {
            return $cache[$productId];
        }

        $rows = [];
        try {
            $rows = \Illuminate\Support\Facades\DB::table('product_reviews')
                ->where('product_id', $productId)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
                ->all();
        } catch (\Throwable $e) {
            $rows = [];
        }

        return $cache[$productId] = product_reviews_format_rows($rows);
    }
}

if (!function_exists('product_reviews_count')) {
    function product_reviews_count(int $productId): int
    {
        $productId = max(1, $productId);
        try {
            return (int) \Illuminate\Support\Facades\DB::table('product_reviews')
                ->where('product_id', $productId)
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('product_reviews_page')) {
    function product_reviews_page(int $productId, int $offset = 0, int $limit = 10): array
    {
        $productId = max(1, $productId);
        $offset = max(0, $offset);
        $limit = max(1, min(50, $limit));

        $rows = [];
        try {
            $rows = \Illuminate\Support\Facades\DB::table('product_reviews')
                ->where('product_id', $productId)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->all();
        } catch (\Throwable $e) {
            $rows = [];
        }

        return product_reviews_format_rows($rows);
    }
}

if (!function_exists('product_rating_breakdown')) {
    function product_rating_breakdown(int $productId, float $rating): array
    {
        $productId = max(1, $productId);

        $counts = [];
        $total = 0;
        try {
            $rows = \Illuminate\Support\Facades\DB::table('product_reviews')
                ->where('product_id', $productId)
                ->selectRaw('rating, COUNT(*) as aggregate')
                ->groupBy('rating')
                ->pluck('aggregate', 'rating')
                ->all();

            foreach ($rows as $star => $count) {
                $star = max(1, min(5, (int) $star));
                $counts[$star] = ($counts[$star] ?? 0) + (int) $count;
                $total += (int) $count;
            }
        } catch (\Throwable $e) {
            $total = 0;
        }

        if ($total > 0) {
            $percentages = [];
            foreach ([4, 3, 2, 1] as $star) {
                $percentages[$star] = (int) round((($counts[$star] ?? 0) * 100) / $total);
            }
            $others = $percentages[4] + $percentages[3] + $percentages[2] + $percentages[1];
            $percentages[5] = max(0, 100 - $others);

            return [5 => $percentages[5], 4 => $percentages[4], 3 => $percentages[3], 2 => $percentages[2], 1 => $percentages[1]];
        }

        // Fallback, если у товара ещё нет записей отзывов.
        $rating = max(0, min(5, $rating));
        $weights = [
            5 => 26 + (int) round($rating * 10) + ($productId % 4),
            4 => 18 + (($productId * 3) % 7),
            3 => 6 + (($productId * 5) % 4),
            2 => 2 + (($productId * 2) % 3),
            1 => 1 + ($productId % 2),
        ];
        $total = array_sum($weights);
        $percentages = [];
        foreach ($weights as $star => $weight) {
            $percentages[$star] = (int) round($weight * 100 / $total);
        }
        $others = $percentages[4] + $percentages[3] + $percentages[2] + $percentages[1];
        $percentages[5] = max(0, 100 - $others);

        return $percentages;
    }
}

if (!function_exists('product_review_votes')) {
    function product_review_votes(int $productId, ?int $userId = null): array
    {
        $productId = max(1, $productId);

        try {
            $rows = \Illuminate\Support\Facades\DB::table('product_review_votes')
                ->where('product_id', $productId)
                ->whereNotNull('review_id')
                ->get(['review_id', 'user_id', 'vote']);
        } catch (\Throwable $e) {
            return [];
        }

        $state = [];
        foreach ($rows as $row) {
            $index = (int) $row->review_id;
            if (!isset($state[$index])) {
                $state[$index] = ['likes' => 0, 'dislikes' => 0, 'user_vote' => 0];
            }

            $vote = (int) $row->vote;
            if ($vote === 1) {
                $state[$index]['likes']++;
            } elseif ($vote === -1) {
                $state[$index]['dislikes']++;
            }

            if ($userId !== null && $userId > 0 && (int) $row->user_id === $userId) {
                $state[$index]['user_vote'] = $vote;
            }
        }

        return $state;
    }
}

if (!function_exists('notifications_unread_count')) {
    function notifications_unread_count(?int $userId = null): int
    {
        if ($userId === null) {
            $user = \App\Project\Models\BuyerUsers::$user;
            if (is_object($user)) {
                $userId = (int) $user->id;
            } elseif (is_array($user)) {
                $userId = (int) ($user['id'] ?? 0);
            } else {
                return 0;
            }
        }

        if (!$userId || $userId < 1) {
            return 0;
        }

        try {
            return (int) \Illuminate\Support\Facades\DB::table('user_notifications')
                ->where('user_id', $userId)
                ->where('type', '<>', 'support_reply')
                ->where('is_read', 0)
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('unread_order_status_count')) {
    function unread_order_status_count(?int $userId = null): int
    {
        if ($userId === null) {
            $user = \App\Project\Models\BuyerUsers::$user;
            if (is_object($user)) {
                $userId = (int) $user->id;
            } elseif (is_array($user)) {
                $userId = (int) ($user['id'] ?? 0);
            } else {
                return 0;
            }
        }

        if ($userId < 1) {
            return 0;
        }

        try {
            return (int) \Illuminate\Support\Facades\DB::table('user_notifications')
                ->where('user_id', $userId)
                ->where('type', 'order_status')
                ->where('is_read', 0)
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('product_review_comment_counts')) {
    function product_review_comment_counts(int $productId): array
    {
        static $cache = [];
        $productId = max(1, $productId);
        if (isset($cache[$productId])) {
            return $cache[$productId];
        }

        try {
            $rows = \Illuminate\Support\Facades\DB::table('product_review_comments')
                ->selectRaw('review_id, COUNT(*) as aggregate')
                ->where('product_id', $productId)
                ->whereNotNull('review_id')
                ->groupBy('review_id')
                ->pluck('aggregate', 'review_id')
                ->all();
        } catch (\Throwable $e) {
            $rows = [];
        }

        $counts = [];
        foreach ($rows as $index => $count) {
            $counts[(int) $index] = (int) $count;
        }

        return $cache[$productId] = $counts;
    }
}

if (!function_exists('group_user_orders')) {
    /**
     * Группирует позиции заказов: заказы из корзины (общий created_at + записи cart_items_order)
     * показываются одним заказом, обычные заказы — отдельными карточками.
     *
     * @param iterable<int, mixed> $orders
     * @return array<int, array<string, mixed>>
     */
    function group_user_orders(iterable $orders): array
    {
        $groups = [];

        foreach ($orders as $order) {
            if (!is_object($order)) {
                $order = (object) $order;
            }

            $isCart = (bool) $order->is_cart_order;
            $dateTs = (int) ($order->order_date ?? 0);
            $orderId = (int) ($order->order_id ?? 0);
            $key = $isCart ? 'cart-' . $dateTs : 'order-' . $orderId;

            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'is_cart' => $isCart,
                    'anchor' => $orderId,
                    'date_ts' => $dateTs,
                    'status' => (int) ($order->order_status ?? 0),
                    'items' => [],
                    'total' => 0.0,
                    'quantity' => 0,
                ];
            }

            $itemTotal = (float) ($order->total_amount ?? (($order->product_price ?? 0) * ($order->quantity ?? 1)));
            $groups[$key]['items'][] = $order;
            $groups[$key]['total'] += $itemTotal;
            $groups[$key]['quantity'] += (int) ($order->quantity ?? 1);
        }

        return array_values($groups);
    }
}

if (!function_exists('support_question_url')) {
    /**
     * Открывает новое обращение с контекстом товара или заказа.
     */
    function support_question_url(mixed $product, ?int $orderId = null): string
    {
        $productId = 0;
        if (is_object($product)) {
            $productId = (int) ($product->product_id ?? $product->id ?? 0);
        } elseif (is_array($product)) {
            $productId = (int) ($product['product_id'] ?? $product['id'] ?? 0);
        } elseif (is_numeric($product)) {
            $productId = (int) $product;
        }

        $params = [];
        if ($productId > 0) {
            $params['product_id'] = $productId;
        }
        if ($orderId !== null && $orderId > 0) {
            $params['order_id'] = $orderId;
        }
        if ($params) {
            $params['new'] = 1;
        }

        return url('/support') . ($params ? '?' . http_build_query($params) : '');
    }
}

if (!function_exists('format_order_datetime')) {
    /**
     * Дата/время заказа в часовом поясе Кыргызстана (метки времени в БД хранятся в UTC).
     */
    function format_order_datetime(?int $timestamp, string $format = 'd.m.Y, H:i'): string
    {
        if (!$timestamp || $timestamp <= 0) {
            return '—';
        }

        try {
            return (new DateTimeImmutable('@' . $timestamp))
                ->setTimezone(new DateTimeZone('Asia/Bishkek'))
                ->format($format);
        } catch (Throwable $e) {
            return date($format, $timestamp);
        }
    }
}

if (!function_exists('format_display_phone')) {
    /**
     * Телефон в формате +996 (XXX) XX-XX-XX для уведомлений и подсказок.
     */
    function format_display_phone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
            $digits = substr($digits, -9);
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }
        $digits = substr($digits, 0, 9);

        if ($digits === '') {
            return (string) $phone;
        }

        $out = '+996';
        $out .= ' (' . substr($digits, 0, 3);
        if (strlen($digits) >= 3) {
            $out .= ')';
        }
        if (strlen($digits) > 3) {
            $out .= ' ' . substr($digits, 3, 2);
        }
        if (strlen($digits) > 5) {
            $out .= '-' . substr($digits, 5, 2);
        }
        if (strlen($digits) > 7) {
            $out .= '-' . substr($digits, 7, 2);
        }

        return $out;
    }
}

if (!function_exists('auth_token_key')) {
    /**
     * 16-байтовый ключ для AES-128-ECB шифрования cookie auth_token.
     * Берётся из AUTH_TOKEN_KEY (.env); если переменная не задана —
     * детерминированно выводится из APP_KEY.
     */
    function auth_token_key(): string
    {
        $configured = (string) config('app.auth_token_key', '');
        if ($configured !== '') {
            return substr($configured, 0, 16);
        }

        $appKey = (string) config('app.key', '');
        if (str_starts_with($appKey, 'base64:')) {
            $decoded = base64_decode(substr($appKey, 7), true);
            if ($decoded !== false) {
                $appKey = $decoded;
            }
        }

        return substr(hash('sha256', $appKey, true), 0, 16);
    }
}

if (!function_exists('auth_token_encrypt')) {
    function auth_token_encrypt(string $token): string
    {
        $encrypted = openssl_encrypt($token, 'AES-128-ECB', auth_token_key());

        return is_string($encrypted) ? $encrypted : '';
    }
}

if (!function_exists('auth_token_decrypt')) {
    function auth_token_decrypt(?string $payload): string
    {
        if ($payload === null || $payload === '') {
            return '';
        }

        $decrypted = openssl_decrypt($payload, 'AES-128-ECB', auth_token_key());

        return is_string($decrypted) ? $decrypted : '';
    }
}

if (!function_exists('order_status_meta')) {
    /**
     * Статусы заказа: в обработке → обработан → оплачен → в пути → пункт выдачи → выдан.
     *
     * @return array{class:string,label:string,icon:string,note:string}
     */
    function order_status_meta(int $status): array
    {
        $map = [
            0 => [
                'class' => 'processing',
                'label' => 'Заказ в обработке',
                'icon' => 'clock',
                'note' => 'Заказ ожидает обработки продавцом',
            ],
            1 => [
                'class' => 'processed',
                'label' => 'Заказ обработан',
                'icon' => 'check',
                'note' => 'Заказ обработан продавцом и ожидает оплаты',
            ],
            2 => [
                'class' => 'paid',
                'label' => 'Заказ оплачен',
                'icon' => 'wallet',
                'note' => 'Оплата подтверждена, заказ готовится к отправке',
            ],
            3 => [
                'class' => 'transit',
                'label' => 'Заказ в пути',
                'icon' => 'plane',
                'note' => 'Заказ в пути в пункт выдачи',
            ],
            4 => [
                'class' => 'pickup',
                'label' => 'Заказ в пункте выдачи',
                'icon' => 'package',
                'note' => 'Заказ ожидает вас в пункте выдачи',
            ],
            5 => [
                'class' => 'done',
                'label' => 'Заказ выдан',
                'icon' => 'check-circle',
                'note' => 'Покупатель получил заказ.',
            ],
            6 => [
                'class' => 'cancelled',
                'label' => 'Заказ отменён',
                'icon' => 'close',
                'note' => 'Заказ отменён. Товары возвращены на склад, вы можете повторить заказ.',
            ],
        ];

        return $map[$status] ?? $map[0];
    }
}

if (!function_exists('product_has_active_sale')) {
    function product_has_active_sale($product, ?int $now = null): bool
    {
        $salePrice = (float) (is_array($product) ? ($product['sale_price'] ?? 0) : ($product->sale_price ?? 0));
        $price = (float) (is_array($product) ? ($product['price'] ?? 0) : ($product->price ?? 0));
        if ($salePrice <= 0 || $salePrice >= $price) {
            return false;
        }

        $now ??= time();
        $startsAt = (int) (is_array($product) ? ($product['sale_starts_at'] ?? 0) : ($product->sale_starts_at ?? 0));
        $endsAt = (int) (is_array($product) ? ($product['sale_ends_at'] ?? 0) : ($product->sale_ends_at ?? 0));

        return ($startsAt <= 0 || $startsAt <= $now) && ($endsAt <= 0 || $endsAt >= $now);
    }
}

if (!function_exists('product_current_price')) {
    function product_current_price($product): float
    {
        if (product_has_active_sale($product)) {
            return (float) (is_array($product) ? $product['sale_price'] : $product->sale_price);
        }

        return (float) (is_array($product) ? ($product['price'] ?? 0) : ($product->price ?? 0));
    }
}

if (!function_exists('product_delivery_period')) {
    function product_delivery_period($product): array
    {
        $min = (int) (is_array($product) ? ($product['delivery_min_days'] ?? 0) : ($product->delivery_min_days ?? 0));
        $max = (int) (is_array($product) ? ($product['delivery_max_days'] ?? 0) : ($product->delivery_max_days ?? 0));

        if ($min < 1) {
            $min = 2;
        }
        if ($max < 1) {
            $max = 7;
        }
        if ($max < $min) {
            $max = $min;
        }

        return [$min, $max];
    }
}

if (!function_exists('product_delivery_period_label')) {
    function product_delivery_period_label($product): string
    {
        [$min, $max] = product_delivery_period($product);
        if ($min === $max) {
            return $min . ' ' . plural_ru($min, 'рабочий день', 'рабочих дня', 'рабочих дней');
        }

        return $min . '–' . $max . ' рабочих дней';
    }
}

if (!function_exists('order_status_history_map')) {
    function order_status_history_map(array $orderIds): array
    {
        $orderIds = array_values(array_filter(array_map('intval', $orderIds), static fn ($id) => $id > 0));
        if (!$orderIds) {
            return [];
        }

        try {
            $rows = \Illuminate\Support\Facades\DB::table('order_status_history')
                ->whereIn('order_id', $orderIds)
                ->orderBy('changed_at')
                ->orderBy('id')
                ->get(['order_id', 'status', 'changed_at'])
                ->all();
        } catch (\Throwable $e) {
            return [];
        }

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->order_id][] = [
                'status' => (int) $row->status,
                'changed_at' => (int) $row->changed_at,
            ];
        }

        return $map;
    }
}

if (!function_exists('order_status_timeline')) {
    function order_status_timeline(int $orderAnchor, int $currentStatus, int $createdAt, array $historyMap = []): array
    {
        $labels = [
            0 => 'В обработке',
            1 => 'Обработан',
            2 => 'Оплачен',
            3 => 'В пути',
            4 => 'В пункте выдачи',
            5 => 'Выдан',
            6 => 'Отменён',
        ];

        if (!in_array($currentStatus, [0, 1, 2, 3, 4, 5, 6], true)) {
            $currentStatus = 0;
        }

        $dates = [];
        foreach (($historyMap[$orderAnchor] ?? []) as $row) {
            $status = (int) ($row['status'] ?? 0);
            if (isset($labels[$status]) && !isset($dates[$status])) {
                $dates[$status] = (int) ($row['changed_at'] ?? 0);
            }
        }

        $formatDate = static function (?int $timestamp): ?string {
            $timestamp = (int) $timestamp;
            if ($timestamp <= 0) {
                return null;
            }
            try {
                return (new DateTimeImmutable('@' . $timestamp))
                    ->setTimezone(new DateTimeZone('Asia/Bishkek'))
                    ->format('d.m.Y, H:i');
            } catch (Throwable $e) {
                return date('d.m.Y, H:i', $timestamp);
            }
        };

        if ($currentStatus === 6) {
            $maxReached = 0;
            foreach (($historyMap[$orderAnchor] ?? []) as $row) {
                $status = (int) ($row['status'] ?? 0);
                if ($status >= 0 && $status <= 5 && $status > $maxReached) {
                    $maxReached = $status;
                }
            }

            $cancelledSteps = [];
            for ($status = 0; $status <= $maxReached; $status++) {
                $cancelledSteps[] = [
                    'status' => $status,
                    'label' => $labels[$status],
                    'state' => 'done',
                    'date' => $formatDate($status === 0 ? ($dates[0] ?? $createdAt) : ($dates[$status] ?? null)),
                ];
            }
            $cancelledSteps[] = [
                'status' => 6,
                'label' => $labels[6],
                'state' => 'cancelled',
                'date' => $formatDate($dates[6] ?? null),
            ];

            return $cancelledSteps;
        }

        $steps = [];
        foreach ([0, 1, 2, 3, 4, 5] as $status) {
            if ($status < $currentStatus) {
                $state = 'done';
            } elseif ($status === $currentStatus) {
                $state = 'current';
            } else {
                $state = 'upcoming';
            }

            $dateTs = null;
            if ($state !== 'upcoming') {
                $dateTs = $status === 0
                    ? ($dates[0] ?? $createdAt)
                    : ($dates[$status] ?? null);
            }

            $steps[] = [
                'status' => $status,
                'label' => $labels[$status],
                'state' => $state,
                'date' => $formatDate($dateTs),
            ];
        }

        return $steps;
    }
}

if (!function_exists('pickup_points')) {
    /**
     * Демонстрационный список пунктов выдачи (до подключения реальной базы ПВЗ).
     *
     * @return array<int, array<string, mixed>>
     */
    function pickup_points(): array
    {
        $points = config('pickup_points', []);

        return is_array($points) ? $points : [];
    }
}

if (!function_exists('pickup_point_for_user')) {
    /**
     * Подбирает демонстрационный пункт выдачи по району/области пользователя.
     *
     * @return array<string, mixed>|null
     */
    function pickup_point_for_user(mixed $user): ?array
    {
        if (!is_object($user)) {
            return null;
        }

        $points = pickup_points();
        if (!$points) {
            return null;
        }

        $districtId = (int) ($user->district_id ?? 0);
        if (!$districtId) {
            $districtId = (int) ($user->districts_id ?? 0);
        }
        $regionId = (int) ($user->region_id ?? 0);
        if (!$regionId) {
            $regionId = (int) ($user->regions_id ?? 0);
        }

        if ($districtId > 0) {
            foreach ($points as $point) {
                if ((int) ($point['district_id'] ?? 0) === $districtId) {
                    return $point;
                }
            }
        }

        if ($regionId > 0) {
            foreach ($points as $point) {
                if ((int) ($point['region_id'] ?? 0) === $regionId) {
                    return $point;
                }
            }
        }

        return null;
    }
}
