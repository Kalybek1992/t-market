<?php

namespace App\Http\Controllers;

use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Создать или обновить отзыв покупателя к товару из заказа,
     * поступившего в пункт выдачи (статус 3 и выше).
     */
    public function store(Request $request)
    {
        $user = BuyerUsers::$user ?? null;
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите в аккаунт, чтобы оставить отзыв.',
                'redirect' => '/login',
            ], 401);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'order_id' => ['required', 'integer', 'min:1'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'product_id.required' => 'Не удалось определить товар.',
            'order_id.required' => 'Не удалось определить заказ.',
            'rating.required' => 'Поставьте оценку от 1 до 5 звёзд.',
            'rating.min' => 'Поставьте оценку от 1 до 5 звёзд.',
            'rating.max' => 'Поставьте оценку от 1 до 5 звёзд.',
            'text.required' => 'Напишите комментарий к отзыву.',
            'text.min' => 'Комментарий должен содержать минимум 5 символов.',
            'text.max' => 'Комментарий не должен превышать 1000 символов.',
        ]);

        $userId = (int) $user->id;
        $productId = (int) $data['product_id'];
        $orderId = (int) $data['order_id'];
        $rating = (int) $data['rating'];
        $text = trim((string) $data['text']);

        if (mb_strlen($text) < 5) {
            return response()->json([
                'message' => 'Комментарий должен содержать минимум 5 символов.',
                'errors' => ['text' => ['Комментарий должен содержать минимум 5 символов.']],
            ], 422);
        }

        $productExists = DB::table('products')->where('id', $productId)->exists();
        if (!$productExists) {
            return response()->json([
                'error' => 'product_not_found',
                'message' => 'Товар не найден.',
            ], 404);
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$order) {
            return response()->json([
                'error' => 'order_not_found',
                'message' => 'Заказ с этим товаром не найден в вашей истории покупок.',
            ], 422);
        }

        if (!in_array((int) ($order->status ?? 0), [4, 5], true)) {
            return response()->json([
                'error' => 'order_not_pickup',
                'message' => 'Отзыв можно оставить, когда заказ поступит в пункт выдачи или будет получен.',
            ], 422);
        }

        $author = $this->formatUserAuthor($user);
        $now = time();

        $outcome = DB::transaction(function () use ($userId, $productId, $orderId, $rating, $text, $author, $now) {
            $existing = DB::table('product_reviews')
                ->where('product_id', $productId)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                DB::table('product_reviews')
                    ->where('id', $existing->id)
                    ->update([
                        'order_id' => $orderId,
                        'author_name' => $author,
                        'rating' => $rating,
                        'text' => $text,
                        'updated_at' => $now,
                    ]);

                $reviewId = (int) $existing->id;
                $created = false;
            } else {
                $reviewId = (int) DB::table('product_reviews')->insertGetId([
                    'product_id' => $productId,
                    'user_id' => $userId,
                    'order_id' => $orderId,
                    'author_name' => $author,
                    'rating' => $rating,
                    'text' => $text,
                    'base_likes' => 0,
                    'base_dislikes' => 0,
                    'is_demo' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $created = true;
            }

            $average = DB::table('product_reviews')
                ->where('product_id', $productId)
                ->avg('rating');
            $productRating = $average !== null ? round((float) $average, 2) : null;

            if ($productRating !== null) {
                $hasRating = DB::table('product_ratings')->where('product_id', $productId)->exists();
                if ($hasRating) {
                    DB::table('product_ratings')
                        ->where('product_id', $productId)
                        ->update(['rating' => $productRating]);
                } else {
                    DB::table('product_ratings')->insert([
                        'product_id' => $productId,
                        'rating' => $productRating,
                    ]);
                }
            }

            return [
                'id' => $reviewId,
                'created' => $created,
                'product_rating' => $productRating,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => $outcome['created'] ? 'Спасибо! Ваш отзыв опубликован.' : 'Отзыв обновлён.',
            'review' => [
                'id' => $outcome['id'],
                'product_id' => $productId,
                'rating' => $rating,
                'text' => $text,
                'author' => $author,
                'date' => date('d.m.Y', $now),
                'product_rating' => $outcome['product_rating'],
            ],
        ], $outcome['created'] ? 201 : 200);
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
}
