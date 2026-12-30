<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SetProductRatingRequest;
use App\Http\Requests\Api\V1\StoreReviewRequest;
use App\Http\Requests\Api\V1\UpdateReviewRequest;
use App\Project\Services\ReviewApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewApiService $reviews)
    {
    }

    public function index(Request $request, int $product): JsonResponse
    {
        if (!$this->reviews->productExists($product)) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }
        $filters = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'sort' => ['nullable', 'string', 'in:new,oldest,rating_desc,rating_asc,likes_desc'],
        ]);
        $result = $this->reviews->listForProduct($product, $filters);

        return response()->json([
            'data' => $result['items'],
            'meta' => $result['meta'],
            'summary' => $result['summary'],
        ]);
    }

    public function store(StoreReviewRequest $request, int $product): JsonResponse
    {
        $review = $this->reviews->create($product, $request->validated());

        return response()->json([
            'message' => 'Отзыв создан.',
            'data' => $review,
            'summary' => $this->reviews->summary($product),
        ], 201);
    }

    public function update(UpdateReviewRequest $request, int $product, int $review): JsonResponse
    {
        $existing = $this->reviews->find($product, $review);
        if (!$existing) {
            return response()->json(['message' => 'Отзыв не найден.'], 404);
        }
        if ((int) ($existing->user_id ?? 0) > 0) {
            return response()->json([
                'message' => 'Отзыв оставлен покупателем через сайт и не может изменяться через API.',
            ], 403);
        }
        $updated = $this->reviews->update($product, $review, $request->validated());
        if (!$updated) {
            return response()->json(['message' => 'Отзыв не найден.'], 404);
        }

        return response()->json([
            'message' => 'Отзыв обновлён.',
            'data' => $updated,
            'summary' => $this->reviews->summary($product),
        ]);
    }

    public function destroy(int $product, int $review): JsonResponse
    {
        $existing = $this->reviews->find($product, $review);
        if (!$existing) {
            return response()->json(['message' => 'Отзыв не найден.'], 404);
        }
        if ((int) ($existing->user_id ?? 0) > 0) {
            return response()->json([
                'message' => 'Отзыв оставлен покупателем через сайт и не может удаляться через API.',
            ], 403);
        }
        $this->reviews->delete($product, $review);

        return response()->json([
            'message' => 'Отзыв удалён.',
            'summary' => $this->reviews->summary($product),
        ]);
    }

    public function setRating(SetProductRatingRequest $request, int $product): JsonResponse
    {
        $rating = $this->reviews->setProductRating($product, (float) $request->validated()['rating']);

        return response()->json([
            'message' => 'Рейтинг товара обновлён.',
            'data' => [
                'product_id' => $product,
                'rating' => $rating,
            ],
            'summary' => $this->reviews->summary($product),
        ]);
    }
}
