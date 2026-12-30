<?php

namespace App\Project\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProductApiService
{
    private const MAX_IMAGES = 10;
    private const MAX_VIDEOS = 5;

    public function list(int $shopId, array $filters): array
    {
        $query = DB::table('products')->where('shop_id', $shopId);

        $includeDeleted = filter_var($filters['include_deleted'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $status = (string) ($filters['status'] ?? 'all');
        if ($status === 'archived') {
            $query->where('deleted_at', '>', 0);
        } elseif (!$includeDeleted) {
            $query->where('deleted_at', 0);
        }

        if ($status !== 'archived' && $status === 'active') {
            $query->where('status', 1);
        } elseif ($status !== 'archived' && $status === 'blocked') {
            $query->where('status', 0);
        }

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
            $query->where(function ($subQuery) use ($like) {
                $subQuery->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('type_id', (int) $filters['category_id']);
        }

        $perPage = max(1, min(100, (int) ($filters['per_page'] ?? 20)));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $total = (int) (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        if ($page > $lastPage) {
            $page = $lastPage;
        }

        $rows = $query
            ->orderByDesc('id')
            ->forPage($page, $perPage)
            ->get()
            ->all();

        $from = $total > 0 ? (($page - 1) * $perPage) + 1 : null;
        $to = $total > 0 ? min($total, $page * $perPage) : null;

        return [
            'items' => $this->enrichRows($rows),
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
                'from' => $from,
                'to' => $to,
            ],
        ];
    }

    public function findOwn(int $shopId, int $productId, bool $includeDeleted = false): ?array
    {
        $query = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId);

        if (!$includeDeleted) {
            $query->where('deleted_at', 0);
        }

        $row = $query->first();
        if (!$row) {
            return null;
        }

        $rows = $this->enrichRows([$row]);

        return $rows[0] ?? null;
    }

    public function create(int $shopId, array $data, Request $request): array
    {
        $storedImageUrls = $this->storeUploadedFiles($this->filesFromRequest($request, 'images'));
        $incomingImageUrls = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) ($data['image_urls'] ?? $request->input('image_urls', []))
        )));
        $imageUrls = array_values(array_unique(array_merge($storedImageUrls, $incomingImageUrls)));
        if (count($imageUrls) > self::MAX_IMAGES) {
            $this->deleteUploadedFiles($storedImageUrls);
            throw ValidationException::withMessages(['images' => ['У товара может быть не более 10 изображений.']]);
        }

        $storedVideoUrls = $this->storeUploadedFiles($this->filesFromRequest($request, 'videos'));
        $singleVideo = $this->filesFromRequest($request, 'video');
        if ($singleVideo !== []) {
            $storedVideoUrls = array_merge($storedVideoUrls, $this->storeUploadedFiles($singleVideo));
        }
        $incomingVideoUrls = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) $request->input('video_urls', [])
        )));
        $videoUrls = array_values(array_unique(array_merge($storedVideoUrls, $incomingVideoUrls)));
        if (count($videoUrls) > self::MAX_VIDEOS) {
            $this->deleteUploadedFiles(array_merge($storedImageUrls, $storedVideoUrls));
            throw ValidationException::withMessages(['videos' => ['У товара может быть не более 5 видео.']]);
        }

        [$characteristics, $variants] = $this->extractAttributesInput($data);
        $attributesJson = $this->encodeMergedAttributes($characteristics, $variants);
        $rating = array_key_exists('rating', $data) && $data['rating'] !== null
            ? (float) $data['rating']
            : 0.0;
        $deliveryMinDays = array_key_exists('delivery_min_days', $data) && $data['delivery_min_days'] !== null && $data['delivery_min_days'] !== ''
            ? (int) $data['delivery_min_days']
            : 2;
        $deliveryMaxDays = array_key_exists('delivery_max_days', $data) && $data['delivery_max_days'] !== null && $data['delivery_max_days'] !== ''
            ? (int) $data['delivery_max_days']
            : 7;

        try {
            $productId = DB::transaction(function () use ($shopId, $data, $imageUrls, $videoUrls, $attributesJson, $rating, $deliveryMinDays, $deliveryMaxDays) {
                $now = time();
                $name = trim((string) $data['name']);
                $categoryId = (int) $data['category_id'];
                $subcategoryId = (int) $data['subcategory_id'];
                $typeId = (int) ($data['type_id'] ?? 0);

                $id = DB::table('products')->insertGetId([
                    'name' => $name,
                    'slug' => $this->uniqueSlug($name),
                    'description' => trim((string) $data['description']),
                    'description_ky' => array_key_exists('description_ky', $data) && $data['description_ky'] !== null
                        ? trim((string) $data['description_ky'])
                        : null,
                    'price' => number_format((float) $data['price'], 2, '.', ''),
                    'processing_days' => isset($data['processing_days']) && $data['processing_days'] !== '' ? (int) $data['processing_days'] : null,
                    'sale_price' => isset($data['sale_price']) && $data['sale_price'] !== '' ? number_format((float) $data['sale_price'], 2, '.', '') : null,
                    'sale_starts_at' => isset($data['sale_starts_at']) && $data['sale_starts_at'] !== '' ? (int) $data['sale_starts_at'] : null,
                    'sale_ends_at' => isset($data['sale_ends_at']) && $data['sale_ends_at'] !== '' ? (int) $data['sale_ends_at'] : null,
                    'quantity' => (int) $data['quantity'],
                    'status' => ($data['status'] ?? 'active') === 'blocked' ? 0 : 1,
                    'deleted_at' => 0,
                    'shop_id' => $shopId,
                    'type_id' => $categoryId,
                    'subcategories' => $subcategoryId,
                    'types' => $typeId,
                    'sort_order' => isset($data['sort_order']) && $data['sort_order'] !== null ? (int) $data['sort_order'] : 0,
                    'created_at' => $now,
                ]);

                if (!isset($data['sort_order']) || $data['sort_order'] === null) {
                    DB::table('products')->where('id', $id)->update(['sort_order' => $id]);
                }
                $this->saveDeliveryPeriod((int) $id, $deliveryMinDays, $deliveryMaxDays);
                DB::table('product_images')->updateOrInsert(
                    ['product_id' => $id],
                    ['image_urls' => json_encode($imageUrls, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
                );

                foreach ($videoUrls as $videoUrl) {
                    DB::table('product_videos')->insert([
                        'product_id' => $id,
                        'video_url' => $videoUrl,
                    ]);
                }

                if ($attributesJson !== null) {
                    DB::table('product_attributes')->updateOrInsert(
                        ['product_id' => $id],
                        ['attributes' => $attributesJson]
                    );
                }

                DB::table('product_ratings')->updateOrInsert(
                    ['product_id' => $id],
                    ['rating' => number_format($rating, 2, '.', '')]
                );

                return $id;
            });
        } catch (\Throwable $e) {
            $this->deleteUploadedFiles(array_merge($storedImageUrls, $storedVideoUrls));
            throw $e;
        }

        $product = $this->findOwn($shopId, $productId, true);
        if (!$product) {
            throw new RuntimeException('Не удалось получить созданный товар.');
        }

        return $product;
    }

    public function update(int $shopId, int $productId, array $data): array
    {
        $existing = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId)
            ->where('deleted_at', 0)
            ->first();

        if (!$existing) {
            throw new RuntimeException('Товар не найден.');
        }

        DB::transaction(function () use ($shopId, $productId, $data, $existing) {
            $updates = [];

            if (array_key_exists('name', $data) && $data['name'] !== null) {
                $newName = trim((string) $data['name']);
                $updates['name'] = $newName;
                if ($newName !== (string) $existing->name) {
                    $updates['slug'] = $this->uniqueSlug($newName, $productId);
                }
            }
            if (array_key_exists('description', $data) && $data['description'] !== null) {
                $updates['description'] = trim((string) $data['description']);
            }
            if (array_key_exists('description_ky', $data)) {
                $updates['description_ky'] = $data['description_ky'] !== null
                    ? trim((string) $data['description_ky'])
                    : null;
            }
            if (array_key_exists('price', $data) && $data['price'] !== null) {
                $updates['price'] = number_format((float) $data['price'], 2, '.', '');
            }
            if (array_key_exists('quantity', $data) && $data['quantity'] !== null) {
                $updates['quantity'] = (int) $data['quantity'];
            }
            if (array_key_exists('status', $data) && $data['status'] !== null) {
                $updates['status'] = $data['status'] === 'blocked' ? 0 : 1;
            }
            if (array_key_exists('sort_order', $data)) {
                $updates['sort_order'] = $data['sort_order'] !== null ? max(0, (int) $data['sort_order']) : (int) $existing->id;
            }
            foreach (['processing_days', 'sale_starts_at', 'sale_ends_at'] as $field) {
                if (array_key_exists($field, $data)) {
                    $updates[$field] = $data[$field] !== null && $data[$field] !== '' ? (int) $data[$field] : null;
                }
            }
            if (array_key_exists('sale_price', $data)) {
                $updates['sale_price'] = $data['sale_price'] !== null && $data['sale_price'] !== ''
                    ? number_format((float) $data['sale_price'], 2, '.', '')
                    : null;
            }

            $parentChanged = array_key_exists('category_id', $data) || array_key_exists('subcategory_id', $data);
            if (array_key_exists('category_id', $data)) {
                $updates['type_id'] = (int) $data['category_id'];
            }
            if (array_key_exists('subcategory_id', $data)) {
                $updates['subcategories'] = (int) $data['subcategory_id'];
            }
            if (array_key_exists('type_id', $data)) {
                $updates['types'] = (int) ($data['type_id'] ?? 0);
            } elseif ($parentChanged) {
                $updates['types'] = 0;
            }

            if ($updates !== []) {
                DB::table('products')
                    ->where('id', $productId)
                    ->where('shop_id', $shopId)
                    ->update($updates);
            }

            if (array_key_exists('delivery_min_days', $data) || array_key_exists('delivery_max_days', $data)) {
                $currentDelivery = DB::table('product_delivery_periods')->where('product_id', $productId)->first();
                $deliveryMinDays = array_key_exists('delivery_min_days', $data) && $data['delivery_min_days'] !== null && $data['delivery_min_days'] !== ''
                    ? (int) $data['delivery_min_days']
                    : (int) ($currentDelivery->min_days ?? 2);
                $deliveryMaxDays = array_key_exists('delivery_max_days', $data) && $data['delivery_max_days'] !== null && $data['delivery_max_days'] !== ''
                    ? (int) $data['delivery_max_days']
                    : (int) ($currentDelivery->max_days ?? 7);
                $this->saveDeliveryPeriod($productId, $deliveryMinDays, $deliveryMaxDays);
            }

            $attributesTouched = array_key_exists('characteristics', $data)
                || array_key_exists('variants', $data)
                || array_key_exists('attributes', $data);

            if ($attributesTouched) {
                [$currentCharacteristics, $currentVariants] = $this->storedAttributes($productId);

                if (array_key_exists('attributes', $data) && $data['attributes'] !== null) {
                    [$currentCharacteristics, $currentVariants] = $this->splitLegacyAttributes($data['attributes']);
                }
                if (array_key_exists('characteristics', $data) && $data['characteristics'] !== null) {
                    $currentCharacteristics = $this->normalizeCharacteristics($data['characteristics']);
                }
                if (array_key_exists('variants', $data) && $data['variants'] !== null) {
                    $currentVariants = $this->normalizeVariants($data['variants']);
                }

                $attributesJson = $this->encodeMergedAttributes($currentCharacteristics, $currentVariants);
                if ($attributesJson === null) {
                    DB::table('product_attributes')->where('product_id', $productId)->delete();
                } else {
                    DB::table('product_attributes')->updateOrInsert(
                        ['product_id' => $productId],
                        ['attributes' => $attributesJson]
                    );
                }
            }

            if (array_key_exists('rating', $data) && $data['rating'] !== null) {
                DB::table('product_ratings')->updateOrInsert(
                    ['product_id' => $productId],
                    ['rating' => number_format((float) $data['rating'], 2, '.', '')]
                );
            }
        });

        $product = $this->findOwn($shopId, $productId);
        if (!$product) {
            throw new RuntimeException('Товар не найден.');
        }

        return $product;
    }

    public function setStatus(int $shopId, int $productId, bool $active): ?array
    {
        $updated = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId)
            ->where('deleted_at', 0)
            ->update(['status' => $active ? 1 : 0]);

        if (!$updated && !DB::table('products')->where('id', $productId)->where('shop_id', $shopId)->where('deleted_at', 0)->exists()) {
            return null;
        }

        return $this->findOwn($shopId, $productId);
    }

    public function softDelete(int $shopId, int $productId): ?array
    {
        $updated = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId)
            ->where('deleted_at', 0)
            ->update([
                'status' => 0,
                'deleted_at' => time(),
            ]);

        if (!$updated) {
            return null;
        }

        return $this->findOwn($shopId, $productId, true);
    }

    public function restore(int $shopId, int $productId): ?array
    {
        $row = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId)
            ->first();

        if (!$row) {
            return null;
        }

        if ((int) $row->deleted_at === 0) {
            return $this->findOwn($shopId, $productId);
        }

        DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', $shopId)
            ->update([
                'status' => 1,
                'deleted_at' => 0,
            ]);

        return $this->findOwn($shopId, $productId);
    }

    public function addImages(int $shopId, int $productId, Request $request): array
    {
        $existing = $this->imageUrls($productId);
        $stored = $this->storeUploadedFiles($this->filesFromRequest($request, 'images'));
        $incoming = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) $request->input('image_urls', [])
        )));
        $merged = array_values(array_unique(array_merge($existing, $stored, $incoming)));

        if (count($merged) > self::MAX_IMAGES) {
            $this->deleteUploadedFiles($stored);
            throw ValidationException::withMessages(['images' => ['У товара может быть не более 10 изображений.']]);
        }

        $this->saveImageUrls($productId, $merged);

        return $this->findOwn($shopId, $productId) ?? [];
    }

    public function replaceImages(int $shopId, int $productId, Request $request): array
    {
        $old = $this->imageUrls($productId);
        $stored = $this->storeUploadedFiles($this->filesFromRequest($request, 'images'));
        $incoming = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) $request->input('image_urls', [])
        )));
        $new = array_values(array_unique(array_merge($stored, $incoming)));
        if ($new === []) {
            throw ValidationException::withMessages(['images' => ['Нужно передать хотя бы одно изображение.']]);
        }
        if (count($new) > self::MAX_IMAGES) {
            $this->deleteUploadedFiles($stored);
            throw ValidationException::withMessages(['images' => ['У товара может быть не более 10 изображений.']]);
        }

        $this->saveImageUrls($productId, $new);
        foreach (array_diff($old, $new) as $removed) {
            $this->deleteUploadedFile($removed);
        }

        return $this->findOwn($shopId, $productId) ?? [];
    }

    public function deleteImage(int $shopId, int $productId, string $inputUrl): array
    {
        $target = $this->normalizeIncomingMediaUrl($inputUrl);
        $images = $this->imageUrls($productId);
        $index = $this->findMediaIndex($images, $target);
        if ($index === null) {
            throw ValidationException::withMessages(['url' => ['Указанное изображение не найдено у товара.']]);
        }

        $removed = $images[$index];
        array_splice($images, $index, 1);
        $this->saveImageUrls($productId, $images);
        $this->deleteUploadedFile($removed);

        return $this->findOwn($shopId, $productId) ?? [];
    }

    public function addVideos(int $shopId, int $productId, Request $request): array
    {
        $existing = $this->videoUrls($productId);
        $stored = $this->storeUploadedFiles($this->videoFilesFromRequest($request));
        $incoming = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) $request->input('video_urls', [])
        )));
        $merged = array_values(array_unique(array_merge($existing, $stored, $incoming)));

        if (count($merged) > self::MAX_VIDEOS) {
            $this->deleteUploadedFiles($stored);
            throw ValidationException::withMessages(['videos' => ['У товара может быть не более 5 видео.']]);
        }

        $old = $existing;
        foreach (array_values(array_diff($merged, $old)) as $url) {
            DB::table('product_videos')->insert([
                'product_id' => $productId,
                'video_url' => $url,
            ]);
        }

        return $this->findOwn($shopId, $productId) ?? [];
    }

    public function replaceVideos(int $shopId, int $productId, Request $request): array
    {
        $old = $this->videoUrls($productId);
        $stored = $this->storeUploadedFiles($this->videoFilesFromRequest($request));
        $incoming = array_values(array_filter(array_map(
            fn ($url) => $this->normalizeIncomingMediaUrl((string) $url),
            (array) $request->input('video_urls', [])
        )));
        $new = array_values(array_unique(array_merge($stored, $incoming)));
        if ($new === []) {
            throw ValidationException::withMessages(['videos' => ['Нужно передать хотя бы одно видео.']]);
        }
        if (count($new) > self::MAX_VIDEOS) {
            $this->deleteUploadedFiles($stored);
            throw ValidationException::withMessages(['videos' => ['У товара может быть не более 5 видео.']]);
        }

        DB::transaction(function () use ($productId, $new) {
            DB::table('product_videos')->where('product_id', $productId)->delete();
            foreach ($new as $url) {
                DB::table('product_videos')->insert([
                    'product_id' => $productId,
                    'video_url' => $url,
                ]);
            }
        });

        foreach (array_diff($old, $new) as $removed) {
            $this->deleteUploadedFile($removed);
        }

        return $this->findOwn($shopId, $productId) ?? [];
    }

    public function deleteVideo(int $shopId, int $productId, string $inputUrl): array
    {
        $target = $this->normalizeIncomingMediaUrl($inputUrl);
        $rows = DB::table('product_videos')->where('product_id', $productId)->orderBy('id')->get();
        $matched = null;
        foreach ($rows as $row) {
            $stored = trim((string) ($row->video_url ?? ''));
            if ($stored !== '' && ($this->normalizeIncomingMediaUrl($stored) === $target || $stored === trim($inputUrl))) {
                $matched = $row;
                break;
            }
        }

        if (!$matched) {
            throw ValidationException::withMessages(['url' => ['Указанное видео не найдено у товара.']]);
        }

        DB::table('product_videos')->where('id', (int) $matched->id)->delete();
        $this->deleteUploadedFile((string) $matched->video_url);

        return $this->findOwn($shopId, $productId) ?? [];
    }

    private function saveDeliveryPeriod(int $productId, int $minDays, int $maxDays): void
    {
        $now = now();
        $exists = DB::table('product_delivery_periods')->where('product_id', $productId)->exists();
        if ($exists) {
            DB::table('product_delivery_periods')->where('product_id', $productId)->update([
                'min_days' => $minDays,
                'max_days' => $maxDays,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('product_delivery_periods')->insert([
                'product_id' => $productId,
                'min_days' => $minDays,
                'max_days' => $maxDays,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function enrichRows(array $rows): array
    {
        if ($rows === []) {
            return [];
        }

        $ids = array_values(array_unique(array_map(static fn ($row) => (int) $row->id, $rows)));

        $imageRows = DB::table('product_images')->whereIn('product_id', $ids)->get()->keyBy('product_id');
        $deliveryRows = DB::table('product_delivery_periods')->whereIn('product_id', $ids)->get()->keyBy('product_id');
        $attributeRows = DB::table('product_attributes')->whereIn('product_id', $ids)->get()->keyBy('product_id');
        $ratingRows = DB::table('product_ratings')->whereIn('product_id', $ids)->get()->keyBy('product_id');
        $videoRows = DB::table('product_videos')->whereIn('product_id', $ids)->orderBy('id')->get()->groupBy('product_id');

        $categoryIds = array_values(array_unique(array_filter(array_map(static fn ($row) => (int) ($row->type_id ?? 0), $rows))));
        $subcategoryIds = array_values(array_unique(array_filter(array_map(static fn ($row) => (int) ($row->subcategories ?? 0), $rows))));
        $typeIds = array_values(array_unique(array_filter(array_map(static fn ($row) => (int) ($row->types ?? 0), $rows))));

        $categories = $categoryIds ? DB::table('product_categories')->whereIn('id', $categoryIds)->get()->keyBy('id') : collect();
        $subcategories = $subcategoryIds ? DB::table('subcategories')->whereIn('id', $subcategoryIds)->get()->keyBy('id') : collect();
        $types = $typeIds ? DB::table('product_types')->whereIn('id', $typeIds)->get()->keyBy('id') : collect();

        $result = [];
        foreach ($rows as $row) {
            $id = (int) $row->id;
            $data = (array) $row;
            $data['id'] = $id;
            $data['delivery_min_days'] = (int) ($deliveryRows[$id]->min_days ?? 2);
            $data['delivery_max_days'] = (int) ($deliveryRows[$id]->max_days ?? 7);
            $data['images'] = $this->decodeJsonList($imageRows[$id]->image_urls ?? null);
            $data['videos'] = [];
            foreach (($videoRows[$id] ?? collect()) as $videoRow) {
                $url = trim((string) ($videoRow->video_url ?? ''));
                if ($url !== '') {
                    $data['videos'][] = $url;
                }
            }
            $data['videos'] = array_values(array_unique($data['videos']));
            [$data['characteristics'], $data['variants']] = $this->decodeStoredAttributes($attributeRows[$id]->attributes ?? null);
            $data['rating'] = (float) ($ratingRows[$id]->rating ?? 0);

            $category = $categories->get((int) ($row->type_id ?? 0));
            $subcategory = $subcategories->get((int) ($row->subcategories ?? 0));
            $type = $types->get((int) ($row->types ?? 0));

            $data['category'] = $category ? [
                'id' => (int) $category->id,
                'name' => (string) $category->name,
                'name_ky' => $category->name_ky ?? null,
                'slug' => $category->slug ?? null,
            ] : null;
            $data['subcategory'] = $subcategory ? [
                'id' => (int) $subcategory->id,
                'name' => (string) $subcategory->name,
                'name_ky' => $subcategory->name_ky ?? null,
                'slug' => $subcategory->slug ?? null,
            ] : null;
            $data['type'] = $type ? [
                'id' => (int) $type->id,
                'name' => (string) $type->name,
                'name_ky' => $type->name_ky ?? null,
                'slug' => $type->slug ?? null,
            ] : null;

            $result[] = $data;
        }

        return $result;
    }

    private function decodeJsonList(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return [];
        }
        $urls = [];
        foreach ($decoded as $url) {
            if (is_string($url) && trim($url) !== '') {
                $urls[] = trim($url);
            }
        }

        return array_values(array_unique($urls));
    }

    private function decodeStoredAttributes(?string $json): array
    {
        $characteristics = [];
        $variants = [];
        if ($json === null || trim($json) === '') {
            return [$characteristics, $variants];
        }
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return [$characteristics, $variants];
        }
        foreach ($decoded as $key => $value) {
            $keyString = trim((string) $key);
            if ($keyString === '') {
                continue;
            }
            if (is_array($value)) {
                $options = [];
                foreach ($value as $option) {
                    if (is_scalar($option) && trim((string) $option) !== '') {
                        $options[] = trim((string) $option);
                    }
                }
                if ($options !== []) {
                    $variants[$keyString] = array_values(array_unique($options));
                }
            } elseif (is_scalar($value) && trim((string) $value) !== '') {
                $characteristics[$keyString] = trim((string) $value);
            }
        }

        return [$characteristics, $variants];
    }

    private function storedAttributes(int $productId): array
    {
        $json = DB::table('product_attributes')->where('product_id', $productId)->value('attributes');

        return $this->decodeStoredAttributes(is_string($json) ? $json : null);
    }

    private function extractAttributesInput(array $data): array
    {
        $characteristics = [];
        $variants = [];

        if (array_key_exists('attributes', $data) && is_array($data['attributes'])) {
            [$characteristics, $variants] = $this->splitLegacyAttributes($data['attributes']);
        }
        if (array_key_exists('characteristics', $data) && is_array($data['characteristics'])) {
            $characteristics = $this->normalizeCharacteristics($data['characteristics']);
        }
        if (array_key_exists('variants', $data) && is_array($data['variants'])) {
            $variants = $this->normalizeVariants($data['variants']);
        }

        return [$characteristics, $variants];
    }

    private function splitLegacyAttributes(array $attributes): array
    {
        $characteristics = [];
        $variants = [];
        foreach ($attributes as $key => $value) {
            if (is_array($value)) {
                $variants[$key] = $value;
            } else {
                $characteristics[$key] = $value;
            }
        }

        return [$this->normalizeCharacteristics($characteristics), $this->normalizeVariants($variants)];
    }

    private function normalizeCharacteristics(array $input): array
    {
        $result = [];
        foreach ($input as $key => $value) {
            $keyString = trim((string) $key);
            if ($keyString === '' || !is_scalar($value)) {
                continue;
            }
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            } else {
                $value = trim((string) $value);
            }
            if ($value === '') {
                continue;
            }
            $result[$keyString] = $value;
        }

        return $result;
    }

    private function normalizeVariants(array $input): array
    {
        $result = [];
        foreach ($input as $key => $options) {
            $keyString = trim((string) $key);
            if ($keyString === '' || !is_array($options)) {
                continue;
            }
            $normalized = [];
            foreach ($options as $option) {
                if (!is_scalar($option)) {
                    continue;
                }
                $optionString = is_bool($option) ? ($option ? 'true' : 'false') : trim((string) $option);
                if ($optionString !== '') {
                    $normalized[] = $optionString;
                }
            }
            $normalized = array_values(array_unique($normalized));
            if ($normalized !== []) {
                $result[$keyString] = $normalized;
            }
        }

        return $result;
    }

    private function encodeMergedAttributes(array $characteristics, array $variants): ?string
    {
        $merged = [];
        foreach ($characteristics as $key => $value) {
            $merged[$key] = $value;
        }
        foreach ($variants as $key => $value) {
            $merged[$key] = $value;
        }
        if ($merged === []) {
            return null;
        }

        return json_encode($merged, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function imageUrls(int $productId): array
    {
        $json = DB::table('product_images')->where('product_id', $productId)->value('image_urls');

        return $this->decodeJsonList(is_string($json) ? $json : null);
    }

    private function videoUrls(int $productId): array
    {
        return DB::table('product_videos')
            ->where('product_id', $productId)
            ->orderBy('id')
            ->pluck('video_url')
            ->map(static fn ($url) => trim((string) $url))
            ->filter(static fn ($url) => $url !== '')
            ->values()
            ->all();
    }

    private function saveImageUrls(int $productId, array $urls): void
    {
        DB::table('product_images')->updateOrInsert(
            ['product_id' => $productId],
            ['image_urls' => json_encode(array_values($urls), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
        );
    }

    private function uniqueSlug(string $name, int $excludeId = 0): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'product';
        }
        $slug = $base;
        $suffix = 2;
        while (true) {
            $query = DB::table('products')->where('slug', $slug);
            if ($excludeId > 0) {
                $query->where('id', '!=', $excludeId);
            }
            if (!$query->exists()) {
                return $slug;
            }
            $slug = $base . '-' . $suffix;
            $suffix++;
        }
    }

    private function normalizeIncomingMediaUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        $base = rtrim(url('/'), '/');
        if ($base !== '' && str_starts_with($url, $base . '/')) {
            $url = substr($url, strlen($base));
        } elseif ($base !== '' && $url === $base) {
            $url = '/';
        }
        if (!str_starts_with($url, '/') && !preg_match('#^https?://#i', $url)) {
            $url = '/' . $url;
        }

        return $url;
    }

    private function findMediaIndex(array $urls, string $target): ?int
    {
        foreach ($urls as $index => $stored) {
            if ($this->normalizeIncomingMediaUrl($stored) === $target || $stored === $target) {
                return $index;
            }
        }

        return null;
    }

    private function filesFromRequest(Request $request, string $field): array
    {
        $file = $request->file($field);
        if (!$file) {
            return [];
        }
        if (is_array($file)) {
            return array_values(array_filter($file, static fn ($item) => $item instanceof UploadedFile && $item->isValid()));
        }

        return $file instanceof UploadedFile && $file->isValid() ? [$file] : [];
    }

    private function videoFilesFromRequest(Request $request): array
    {
        $files = $this->filesFromRequest($request, 'videos');
        $single = $this->filesFromRequest($request, 'video');
        if ($single !== []) {
            $files = array_merge($files, $single);
        }

        return $files;
    }

    private function storeUploadedFiles(array $files): array
    {
        $urls = [];
        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                continue;
            }
            $path = $file->store('file-products', 'public');
            if (is_string($path) && $path !== '') {
                $urls[] = '/storage/' . $path;
            }
        }

        return $urls;
    }

    private function deleteUploadedFiles(array $urls): void
    {
        foreach ($urls as $url) {
            $this->deleteUploadedFile((string) $url);
        }
    }

    private function deleteUploadedFile(string $url): void
    {
        $url = trim($url);
        if (!str_starts_with($url, '/storage/')) {
            return;
        }
        $relative = substr($url, strlen('/storage/'));
        if ($relative === '' || str_contains($relative, '..')) {
            return;
        }
        try {
            Storage::disk('public')->delete($relative);
        } catch (\Throwable $e) {
        }
    }
}
