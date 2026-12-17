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

if (!function_exists('product_reviews')) {
    function product_reviews(int $productId): array
    {
        static $cache = [];
        $productId = max(1, $productId);
        if (isset($cache[$productId])) {
            return $cache[$productId];
        }

        $counts = [3, 4, 2, 1];
        $count = $counts[($productId - 1) % count($counts)];

        $authors = [
            'Айбек Т.', 'Алина К.', 'Нурсултан А.', 'Гульнара С.',
            'Эрмек Ж.', 'Мария В.', 'Данияр О.', 'Асель М.',
            'Тимур Б.', 'Жанара К.', 'Руслан И.', 'Назгуль Э.',
        ];

        $texts = [
            'Товар пришёл вовремя, упаковка целая. Качество полностью соответствует описанию.',
            'Заказал в Бишкеке — доставили быстро, всё проверил при получении. Покупкой доволен.',
            'Хорошее соотношение цены и качества. Продавец отвечал быстро, спасибо за помощь.',
            'Пользуюсь уже неделю, впечатления только положительные. Рекомендую к покупке.',
            'Пришло немного позже, чем ожидал, но само качество хорошее, претензий нет.',
            'Все характеристики совпадают с карточкой товара. Оплатил при получении — удобно.',
            'Отличный вариант за свои деньги. Упаковали аккуратно, ничего не повредилось.',
            'Брал в подарок, получатель остался доволен. Спасибо менеджеру за оперативный ответ.',
            'Внешний вид и качество порадовали, буду заказывать здесь ещё.',
            'Доставка заняла пару дней, курьер предупредил заранее. Товар как на фото.',
        ];

        $reviews = [];
        $now = time();
        for ($i = 0; $i < $count; $i++) {
            $author = $authors[($productId * 3 + $i * 5) % count($authors)];
            $text = $texts[($productId * 2 + $i * 3) % count($texts)];
            $rating = (($productId + $i) % 5 === 0) ? 4 : 5;
            $daysAgo = 1 + $i * 4 + (($productId + $i) % 3);

            $reviews[] = [
                'author' => $author,
                'initial' => mb_strtoupper(mb_substr($author, 0, 1)),
                'date' => date('d.m.Y', $now - $daysAgo * 86400),
                'rating' => $rating,
                'text' => $text,
                'likes' => 18 + (($productId * 7 + $i * 11) % 140),
                'dislikes' => ($productId + $i * 3) % 9,
                'comments' => 1 + (($productId + $i * 5) % 4),
            ];
        }

        return $cache[$productId] = $reviews;
    }
}

if (!function_exists('product_rating_breakdown')) {
    function product_rating_breakdown(int $productId, float $rating): array
    {
        $productId = max(1, $productId);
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
                ->get(['review_index', 'user_id', 'vote']);
        } catch (\Throwable $e) {
            return [];
        }

        $state = [];
        foreach ($rows as $row) {
            $index = (int) $row->review_index;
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
                ->selectRaw('review_index, COUNT(*) as aggregate')
                ->where('product_id', $productId)
                ->groupBy('review_index')
                ->pluck('aggregate', 'review_index')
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
