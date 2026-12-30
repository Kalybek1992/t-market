<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreBannerRequest;
use App\Http\Requests\Api\V1\UpdateBannerRequest;
use App\Http\Resources\Api\V1\BannerResource;
use App\Project\Services\BannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function __construct(private readonly BannerService $banners)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'placement' => ['nullable', 'string', 'in:main,inline'],
        ]);
        $placement = (string) ($validated['placement'] ?? '');

        $rows = $this->banners->activeForApi($placement);

        return response()->json([
            'data' => array_map(fn (array $row) => (new BannerResource($row))->toArray($request), $rows),
            'meta' => [
                'count' => count($rows),
                'placement' => $placement !== '' ? $placement : null,
            ],
        ]);
    }

    public function show(int $banner): JsonResponse
    {
        $row = $this->banners->find($banner);
        if (!$row) {
            return response()->json(['message' => 'Баннер не найден.'], 404);
        }
        if (!(new BannerResource($row))->toArray(request())['is_visible']) {
            return response()->json(['message' => 'Баннер не найден.'], 404);
        }

        return response()->json(['data' => new BannerResource($row)]);
    }

    public function manage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'placement' => ['nullable', 'string', 'in:main,inline'],
        ]);
        $rows = $this->banners->all((string) ($validated['placement'] ?? ''));

        return BannerResource::collection($rows)->response();
    }

    public function store(StoreBannerRequest $request): JsonResponse
    {
        $data = $this->withUploads($request, $request->validated());
        $banner = $this->banners->create($data);

        return response()->json([
            'message' => 'Баннер создан.',
            'data' => new BannerResource($banner),
        ], 201);
    }

    public function update(UpdateBannerRequest $request, int $banner): JsonResponse
    {
        $existing = $this->banners->find($banner);
        if (!$existing) {
            return response()->json(['message' => 'Баннер не найден.'], 404);
        }
        $data = $this->withUploads($request, $request->validated(), $existing);
        $updated = $this->banners->update($banner, $data);
        if (!$updated) {
            return response()->json(['message' => 'Баннер не найден.'], 404);
        }

        return response()->json([
            'message' => 'Баннер обновлён.',
            'data' => new BannerResource($updated),
        ]);
    }

    public function destroy(int $banner): JsonResponse
    {
        if (!$this->banners->delete($banner)) {
            return response()->json(['message' => 'Баннер не найден.'], 404);
        }

        return response()->json(['message' => 'Баннер удалён.']);
    }

    private function withUploads(Request $request, array $data, ?array $existing = null): array
    {
        foreach (['image_desktop', 'image_mobile'] as $field) {
            $file = $request->file($field . '_file');
            if ($file) {
                $path = $this->banners->storeUploadedImage($file);
                if ($path !== null) {
                    $data[$field] = $path;
                }
            }
            if ($request->boolean('remove_' . $field)) {
                $data[$field] = null;
            }
        }

        return $data;
    }
}
