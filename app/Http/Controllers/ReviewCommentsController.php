<?php

namespace App\Http\Controllers;

use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewCommentsController extends Controller
{
    private int $perPage = 20;

    public function index(Request $request, int $productId, int $reviewId)
    {
        $this->resolveReview($productId, $reviewId);

        $page = max(1, (int) $request->query('page', 1));

        $all = DB::table('product_review_comments')
            ->where('product_id', $productId)
            ->where('review_id', $reviewId)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $children = [];
        $roots = [];

        foreach ($all as $row) {
            if ($row->parent_id) {
                $children[(int) $row->parent_id][] = $row;
            } else {
                $roots[] = $row;
            }
        }

        // В корневых комментариях новые располагаем выше, ответы внутри ветки — по времени.
        $roots = array_reverse($roots);
        $rootsTotal = count($roots);
        $pageRoots = array_slice($roots, ($page - 1) * $this->perPage, $this->perPage);
        $hasMore = ($page * $this->perPage) < $rootsTotal;

        $comments = array_map(
            fn ($row) => $this->formatComment($row, $children),
            $pageRoots
        );

        return response()->json([
            'review_index' => $reviewId,
            'review_id' => $reviewId,
            'page' => $page,
            'per_page' => $this->perPage,
            'total' => count($all),
            'has_more' => $hasMore,
            'comments' => $comments,
        ]);
    }

    public function store(Request $request, int $productId, int $reviewId)
    {
        $this->resolveReview($productId, $reviewId);

        $user = BuyerUsers::$user ?? null;
        if (!$user) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите или зарегистрируйтесь, чтобы оставить комментарий.',
                'redirect' => '/login',
            ], 401);
        }

        $data = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'integer'],
        ], [
            'text.required' => 'Напишите текст комментария.',
            'text.max' => 'Комментарий не должен превышать 1000 символов.',
            'parent_id.integer' => 'Некорректный комментарий для ответа.',
        ]);

        $text = trim((string) $data['text']);
        if ($text === '') {
            return response()->json([
                'errors' => ['text' => ['Напишите текст комментария.']],
            ], 422);
        }

        $author = $this->formatUserAuthor($user);

        $parentId = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
        if ($parentId) {
            $parent = DB::table('product_review_comments')
                ->where('id', $parentId)
                ->where('product_id', $productId)
                ->where('review_id', $reviewId)
                ->first();

            if (!$parent) {
                return response()->json([
                    'errors' => ['parent_id' => ['Комментарий для ответа не найден.']],
                ], 422);
            }
        }

        $createdAt = time();
        $id = DB::table('product_review_comments')->insertGetId([
            'product_id' => $productId,
            'review_index' => 0,
            'review_id' => $reviewId,
            'parent_id' => $parentId,
            'author_name' => $author,
            'text' => $text,
            'created_at' => $createdAt,
        ]);

        $total = DB::table('product_review_comments')
            ->where('product_id', $productId)
            ->where('review_id', $reviewId)
            ->count();

        return response()->json([
            'comment' => [
                'id' => (int) $id,
                'parent_id' => $parentId,
                'author' => $author,
                'initial' => mb_strtoupper(mb_substr($author, 0, 1)),
                'date' => date('d.m.Y', $createdAt),
                'text' => $text,
                'replies' => [],
            ],
            'total' => (int) $total,
        ], 201);
    }

    public function vote(Request $request, int $productId, int $reviewId)
    {
        $review = $this->resolveReview($productId, $reviewId);

        $user = BuyerUsers::$user ?? null;
        if (!$user || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите или зарегистрируйтесь, чтобы оценивать отзывы.',
                'redirect' => '/login',
            ], 401);
        }

        $data = $request->validate([
            'vote' => ['required', 'integer', 'in:-1,1'],
        ], [
            'vote.required' => 'Не удалось определить оценку.',
            'vote.integer' => 'Некорректная оценка.',
            'vote.in' => 'Некорректная оценка.',
        ]);

        $userId = (int) $user->id;
        $desiredVote = (int) $data['vote'];

        $existing = DB::table('product_review_votes')
            ->where('product_id', $productId)
            ->where('review_id', $reviewId)
            ->where('user_id', $userId)
            ->first();

        $userVote = 0;
        $now = time();

        if ($existing) {
            if ((int) $existing->vote === $desiredVote) {
                DB::table('product_review_votes')->where('id', $existing->id)->delete();
                $userVote = 0;
            } else {
                DB::table('product_review_votes')->where('id', $existing->id)->update([
                    'vote' => $desiredVote,
                    'updated_at' => $now,
                ]);
                $userVote = $desiredVote;
            }
        } else {
            DB::table('product_review_votes')->insert([
                'product_id' => $productId,
                'review_index' => 0,
                'review_id' => $reviewId,
                'user_id' => $userId,
                'vote' => $desiredVote,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $userVote = $desiredVote;
        }

        $stats = DB::table('product_review_votes')
            ->where('product_id', $productId)
            ->where('review_id', $reviewId)
            ->selectRaw('SUM(CASE WHEN vote = 1 THEN 1 ELSE 0 END) AS likes, SUM(CASE WHEN vote = -1 THEN 1 ELSE 0 END) AS dislikes')
            ->first();

        return response()->json([
            'likes' => (int) ($review['likes'] ?? 0) + (int) ($stats->likes ?? 0),
            'dislikes' => (int) ($review['dislikes'] ?? 0) + (int) ($stats->dislikes ?? 0),
            'user_vote' => $userVote,
        ]);
    }

    private function formatUserAuthor(object $user): string
    {
        $name = trim((string) ($user->name ?? ''));
        if ($name !== '') {
            return $name;
        }

        $digits = preg_replace('/\D+/', '', (string) ($user->phone ?? ''));

        if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
            $digits = substr($digits, -9);
        }
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = substr($digits, 1);
        }

        if ($digits !== '') {
            return 'Покупатель ' . substr($digits, -3);
        }

        return 'Покупатель';
    }

    private function resolveReview(int $productId, int $reviewId): array
    {
        if ($reviewId <= 0 || $productId <= 0) {
            abort(404);
        }

        $review = DB::table('product_reviews')
            ->where('id', $reviewId)
            ->where('product_id', $productId)
            ->first();

        if (!$review) {
            abort(404);
        }

        return [
            'id' => (int) $review->id,
            'author' => (string) ($review->author_name ?? 'Покупатель'),
            'rating' => (int) ($review->rating ?? 5),
            'text' => (string) ($review->text ?? ''),
            'likes' => (int) ($review->base_likes ?? 0),
            'dislikes' => (int) ($review->base_dislikes ?? 0),
        ];
    }

    private function formatComment(object $row, array $children): array
    {
        $author = trim((string) $row->author_name);
        if ($author === '') {
            $author = 'Покупатель';
        }

        $replies = [];
        foreach ($children[(int) $row->id] ?? [] as $child) {
            $replies[] = $this->formatComment($child, $children);
        }

        return [
            'id' => (int) $row->id,
            'parent_id' => $row->parent_id ? (int) $row->parent_id : null,
            'author' => $author,
            'initial' => mb_strtoupper(mb_substr($author, 0, 1)),
            'date' => date('d.m.Y', (int) $row->created_at),
            'text' => $row->text,
            'replies' => $replies,
        ];
    }
}
