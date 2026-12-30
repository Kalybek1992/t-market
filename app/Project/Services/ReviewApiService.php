<?php

namespace App\Project\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReviewApiService
{
    public function productExists(int $productId, bool $onlyActive = false): bool
    {
        $query = DB::table('products')->where('id', $productId)->where('deleted_at', 0);
        if ($onlyActive) {
            $query->where('status', 1);
        }

        return $query->exists();
    }

    public function listForProduct(int $productId, array $filters = []): array
    {
        $perPage = max(1, min(100, (int) ($filters['per_page'] ?? 20)));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $rating = isset($filters['rating']) && $filters['rating'] !== '' ? (int) $filters['rating'] : 0;
        $sort = (string) ($filters['sort'] ?? 'new');

        $base = DB::table('product_reviews')->where('product_id', $productId);
        if ($rating >= 1 && $rating <= 5) {
            $base->where('rating', $rating);
        }

        $total = (int) (clone $base)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        if ($page > $lastPage) {
            $page = $lastPage;
        }

        $query = clone $base;
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at')->orderBy('id');
                break;
            case 'rating_desc':
                $query->orderByDesc('rating')->orderByDesc('created_at')->orderByDesc('id');
                break;
            case 'rating_asc':
                $query->orderBy('rating')->orderByDesc('created_at')->orderByDesc('id');
                break;
            case 'likes_desc':
                $query->orderByDesc('base_likes')->orderByDesc('created_at')->orderByDesc('id');
                break;
            case 'new':
            default:
                $query->orderByDesc('created_at')->orderByDesc('id');
                break;
        }

        $rows = $query->offset(($page - 1) * $perPage)->limit($perPage)->get();
        $voteStats = $this->voteStatsForReviews($rows->pluck('id')->map(fn ($id) => (int) $id)->all());
        $items = $rows->map(fn ($row) => $this->formatReview($row, $voteStats[(int) $row->id] ?? null))->values()->all();

        return [
            'items' => $items,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
                'from' => $total > 0 ? (($page - 1) * $perPage) + 1 : null,
                'to' => $total > 0 ? min($total, $page * $perPage) : null,
            ],
            'summary' => $this->summary($productId),
        ];
    }

    public function find(int $productId, int $reviewId): ?object
    {
        return DB::table('product_reviews')
            ->where('product_id', $productId)
            ->where('id', $reviewId)
            ->first();
    }

    public function create(int $productId, array $data): array
    {
        $now = time();
        $createdAt = $this->parseTimestamp($data['created_at'] ?? null) ?? $now;
        $text = trim((string) $data['text']);
        $author = trim((string) ($data['author_name'] ?? '')) ?: 'Покупатель';

        $reviewId = DB::transaction(function () use ($productId, $data, $now, $createdAt, $text, $author) {
            $id = (int) DB::table('product_reviews')->insertGetId([
                'product_id' => $productId,
                'user_id' => null,
                'order_id' => null,
                'author_name' => mb_substr($author, 0, 100),
                'rating' => max(1, min(5, (int) $data['rating'])),
                'text' => $text,
                'base_likes' => max(0, (int) ($data['base_likes'] ?? 0)),
                'base_dislikes' => max(0, (int) ($data['base_dislikes'] ?? 0)),
                'is_demo' => 0,
                'legacy_review_index' => null,
                'created_at' => $createdAt,
                'updated_at' => $now,
            ]);
            $this->syncProductRating($productId);

            return $id;
        });

        $row = $this->find($productId, $reviewId);

        return $this->formatReview($row, null);
    }

    public function update(int $productId, int $reviewId, array $data): ?array
    {
        $existing = $this->find($productId, $reviewId);
        if (!$existing) {
            return null;
        }

        $now = time();
        $updates = ['updated_at' => $now];
        if (array_key_exists('author_name', $data)) {
            $author = trim((string) $data['author_name']);
            $updates['author_name'] = mb_substr($author !== '' ? $author : 'Покупатель', 0, 100);
        }
        if (array_key_exists('rating', $data) && $data['rating'] !== null) {
            $updates['rating'] = max(1, min(5, (int) $data['rating']));
        }
        if (array_key_exists('text', $data) && $data['text'] !== null) {
            $updates['text'] = trim((string) $data['text']);
        }
        if (array_key_exists('base_likes', $data) && $data['base_likes'] !== null) {
            $updates['base_likes'] = max(0, (int) $data['base_likes']);
        }
        if (array_key_exists('base_dislikes', $data) && $data['base_dislikes'] !== null) {
            $updates['base_dislikes'] = max(0, (int) $data['base_dislikes']);
        }
        if (array_key_exists('created_at', $data)) {
            $updates['created_at'] = $this->parseTimestamp($data['created_at']) ?? (int) $existing->created_at;
        }

        DB::transaction(function () use ($productId, $reviewId, $updates) {
            DB::table('product_reviews')->where('id', $reviewId)->where('product_id', $productId)->update($updates);
            $this->syncProductRating($productId);
        });

        $row = $this->find($productId, $reviewId);

        return $row ? $this->formatReview($row, null) : null;
    }

    public function delete(int $productId, int $reviewId): bool
    {
        $existing = $this->find($productId, $reviewId);
        if (!$existing) {
            return false;
        }

        DB::transaction(function () use ($productId, $reviewId) {
            DB::table('product_review_comments')->where('review_id', $reviewId)->delete();
            DB::table('product_review_votes')->where('review_id', $reviewId)->delete();
            DB::table('product_reviews')->where('id', $reviewId)->where('product_id', $productId)->delete();
            $this->syncProductRating($productId);
        });

        return true;
    }

    public function setProductRating(int $productId, float $rating): float
    {
        $rating = max(0, min(5, round($rating, 2)));
        $exists = DB::table('product_ratings')->where('product_id', $productId)->exists();
        if ($exists) {
            DB::table('product_ratings')->where('product_id', $productId)->update(['rating' => number_format($rating, 2, '.', '')]);
        } else {
            DB::table('product_ratings')->insert([
                'product_id' => $productId,
                'rating' => number_format($rating, 2, '.', ''),
            ]);
        }

        return $rating;
    }

    public function syncProductRating(int $productId): float
    {
        $average = DB::table('product_reviews')->where('product_id', $productId)->avg('rating');
        $rating = $average !== null ? round((float) $average, 2) : 0.0;
        $this->setProductRating($productId, $rating);

        return $rating;
    }

    public function summary(int $productId): array
    {
        $counts = [];
        $total = 0;
        $sum = 0.0;
        $grouped = DB::table('product_reviews')
            ->where('product_id', $productId)
            ->selectRaw('rating, COUNT(*) as aggregate')
            ->groupBy('rating')
            ->get();
        foreach ($grouped as $row) {
            $star = max(1, min(5, (int) $row->rating));
            $count = (int) $row->aggregate;
            $counts[$star] = ($counts[$star] ?? 0) + $count;
            $total += $count;
            $sum += $star * $count;
        }
        $average = $total > 0 ? round($sum / $total, 2) : 0.0;
        $breakdown = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $breakdown[(string) $star] = [
                'count' => (int) ($counts[$star] ?? 0),
                'percent' => $total > 0 ? (int) round((($counts[$star] ?? 0) * 100) / $total) : 0,
            ];
        }
        $stored = DB::table('product_ratings')->where('product_id', $productId)->value('rating');

        return [
            'reviews_count' => $total,
            'average' => $average,
            'rating' => $total > 0 ? $average : (float) ($stored ?? 0),
            'breakdown' => $breakdown,
        ];
    }

    public function formatReview(object $row, ?array $voteStats = null): array
    {
        if ($voteStats === null) {
            $stats = $this->voteStatsForReviews([(int) $row->id]);
            $votes = $stats[(int) $row->id] ?? ['likes' => 0, 'dislikes' => 0];
        } else {
            $votes = $voteStats;
        }
        $baseLikes = (int) ($row->base_likes ?? 0);
        $baseDislikes = (int) ($row->base_dislikes ?? 0);

        return [
            'id' => (int) $row->id,
            'product_id' => (int) $row->product_id,
            'user_id' => $row->user_id !== null ? (int) $row->user_id : null,
            'order_id' => $row->order_id !== null ? (int) $row->order_id : null,
            'author_name' => (string) ($row->author_name ?? 'Покупатель'),
            'rating' => max(1, min(5, (int) ($row->rating ?? 5))),
            'text' => (string) ($row->text ?? ''),
            'base_likes' => $baseLikes,
            'base_dislikes' => $baseDislikes,
            'likes' => $baseLikes + (int) ($votes['likes'] ?? 0),
            'dislikes' => $baseDislikes + (int) ($votes['dislikes'] ?? 0),
            'is_demo' => (bool) ($row->is_demo ?? false),
            'seeded' => $row->user_id === null,
            'created_at' => !empty($row->created_at) ? gmdate('c', (int) $row->created_at) : null,
            'updated_at' => !empty($row->updated_at) ? gmdate('c', (int) $row->updated_at) : null,
        ];
    }

    private function voteStatsForReviews(array $reviewIds): array
    {
        if ($reviewIds === []) {
            return [];
        }
        $rows = DB::table('product_review_votes')
            ->whereIn('review_id', $reviewIds)
            ->selectRaw('review_id, SUM(CASE WHEN vote = 1 THEN 1 ELSE 0 END) as likes, SUM(CASE WHEN vote = -1 THEN 1 ELSE 0 END) as dislikes')
            ->groupBy('review_id')
            ->get();
        $stats = [];
        foreach ($rows as $row) {
            $stats[(int) $row->review_id] = [
                'likes' => (int) $row->likes,
                'dislikes' => (int) $row->dislikes,
            ];
        }

        return $stats;
    }

    private function parseTimestamp(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            $int = (int) $value;

            return $int > 0 ? $int : null;
        }
        try {
            return Carbon::parse((string) $value)->timestamp;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
