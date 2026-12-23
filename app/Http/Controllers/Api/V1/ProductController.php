<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\DeleteProductMediaRequest;
use App\Http\Requests\Api\V1\ListProductsRequest;
use App\Http\Requests\Api\V1\ProductImagesRequest;
use App\Http\Requests\Api\V1\ProductVideosRequest;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use App\Http\Resources\Api\V1\ProductResource;
use App\Project\Services\ProductApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductApiService $service)
    {
    }

    public function index(ListProductsRequest $request): JsonResponse
    {
        $result = $this->service->list($this->shopId($request), $request->validated());

        return ProductResource::collection($result['items'])
            ->additional(['meta' => $result['meta']])
            ->response();
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->service->create($this->shopId($request), $request->validated(), $request);

        return response()->json([
            'message' => 'Товар создан.',
            'data' => new ProductResource($product),
        ], 201);
    }

    public function show(Request $request): JsonResponse
    {
        $product = $this->service->findOwn($this->shopId($request), (int) $request->route('product'));
        if (!$product) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }

        return response()->json(['data' => new ProductResource($product)]);
    }

    public function update(UpdateProductRequest $request): JsonResponse
    {
        $product = $this->service->update(
            $this->shopId($request),
            (int) $request->route('product'),
            $request->validated()
        );

        return response()->json([
            'message' => 'Товар обновлён.',
            'data' => new ProductResource($product),
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $product = $this->service->softDelete($this->shopId($request), (int) $request->route('product'));
        if (!$product) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }

        return response()->json([
            'message' => 'Товар удалён (архивирован).',
            'data' => new ProductResource($product),
        ]);
    }

    public function block(Request $request): JsonResponse
    {
        $product = $this->service->setStatus($this->shopId($request), (int) $request->route('product'), false);
        if (!$product) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }

        return response()->json([
            'message' => 'Товар заблокирован.',
            'data' => new ProductResource($product),
        ]);
    }

    public function unblock(Request $request): JsonResponse
    {
        $product = $this->service->setStatus($this->shopId($request), (int) $request->route('product'), true);
        if (!$product) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }

        return response()->json([
            'message' => 'Товар разблокирован.',
            'data' => new ProductResource($product),
        ]);
    }

    public function restore(Request $request): JsonResponse
    {
        $product = $this->service->restore($this->shopId($request), (int) $request->route('product'));
        if (!$product) {
            return response()->json(['message' => 'Товар не найден.'], 404);
        }

        return response()->json([
            'message' => 'Товар восстановлен.',
            'data' => new ProductResource($product),
        ]);
    }

    public function addImages(ProductImagesRequest $request): JsonResponse
    {
        $product = $this->service->addImages(
            $this->shopId($request),
            (int) $request->route('product'),
            $request
        );

        return response()->json([
            'message' => 'Изображения добавлены.',
            'data' => new ProductResource($product),
        ]);
    }

    public function replaceImages(ProductImagesRequest $request): JsonResponse
    {
        $product = $this->service->replaceImages(
            $this->shopId($request),
            (int) $request->route('product'),
            $request
        );

        return response()->json([
            'message' => 'Изображения обновлены.',
            'data' => new ProductResource($product),
        ]);
    }

    public function deleteImage(DeleteProductMediaRequest $request): JsonResponse
    {
        $product = $this->service->deleteImage(
            $this->shopId($request),
            (int) $request->route('product'),
            (string) $request->validated()['url']
        );

        return response()->json([
            'message' => 'Изображение удалено.',
            'data' => new ProductResource($product),
        ]);
    }

    public function addVideos(ProductVideosRequest $request): JsonResponse
    {
        $product = $this->service->addVideos(
            $this->shopId($request),
            (int) $request->route('product'),
            $request
        );

        return response()->json([
            'message' => 'Видео добавлено.',
            'data' => new ProductResource($product),
        ]);
    }

    public function replaceVideos(ProductVideosRequest $request): JsonResponse
    {
        $product = $this->service->replaceVideos(
            $this->shopId($request),
            (int) $request->route('product'),
            $request
        );

        return response()->json([
            'message' => 'Видео обновлено.',
            'data' => new ProductResource($product),
        ]);
    }

    public function deleteVideo(DeleteProductMediaRequest $request): JsonResponse
    {
        $product = $this->service->deleteVideo(
            $this->shopId($request),
            (int) $request->route('product'),
            (string) $request->validated()['url']
        );

        return response()->json([
            'message' => 'Видео удалено.',
            'data' => new ProductResource($product),
        ]);
    }

    private function shopId(Request $request): int
    {
        $shop = $request->attributes->get('api_shop');

        return is_object($shop) ? (int) ($shop->id ?? 0) : 0;
    }
}
