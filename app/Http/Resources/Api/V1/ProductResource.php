<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = is_array($this->resource) ? $this->resource : (array) $this->resource;

        $absoluteUrl = static function ($url): ?string {
            if (!is_string($url)) {
                return null;
            }
            $url = trim($url);
            if ($url === '') {
                return null;
            }
            return preg_match('#^https?://#i', $url) ? $url : url($url);
        };

        $images = [];
        foreach ((array) ($data['images'] ?? []) as $image) {
            $absolute = $absoluteUrl($image);
            if ($absolute !== null) {
                $images[] = $absolute;
            }
        }

        $videos = [];
        foreach ((array) ($data['videos'] ?? []) as $video) {
            $absolute = $absoluteUrl($video);
            if ($absolute !== null) {
                $videos[] = $absolute;
            }
        }

        $createdAt = (int) ($data['created_at'] ?? 0);
        $deletedAt = (int) ($data['deleted_at'] ?? 0);
        $status = (int) ($data['status'] ?? 1);

        return [
            'id' => (int) ($data['id'] ?? 0),
            'name' => (string) ($data['name'] ?? ''),
            'slug' => $data['slug'] ?? null,
            'description' => (string) ($data['description'] ?? ''),
            'description_ky' => $data['description_ky'] ?? null,
            'price' => (float) ($data['price'] ?? 0),
            'current_price' => product_current_price($data),
            'sale_price' => isset($data['sale_price']) ? (float) $data['sale_price'] : null,
            'sale_starts_at' => !empty($data['sale_starts_at']) ? gmdate('c', (int) $data['sale_starts_at']) : null,
            'sale_ends_at' => !empty($data['sale_ends_at']) ? gmdate('c', (int) $data['sale_ends_at']) : null,
            'on_sale' => product_has_active_sale($data),
            'processing_days' => isset($data['processing_days']) ? (int) $data['processing_days'] : null,
            'delivery_min_days' => (int) ($data['delivery_min_days'] ?? 2),
            'delivery_max_days' => (int) ($data['delivery_max_days'] ?? 7),
            'quantity' => (int) ($data['quantity'] ?? 0),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'status' => $status === 1 ? 'active' : 'blocked',
            'is_active' => $status === 1 && $deletedAt === 0,
            'deleted' => $deletedAt > 0,
            'deleted_at' => $deletedAt > 0 ? gmdate('c', $deletedAt) : null,
            'shop_id' => (int) ($data['shop_id'] ?? 0),
            'category_id' => isset($data['type_id']) && $data['type_id'] !== null ? (int) $data['type_id'] : null,
            'subcategory_id' => isset($data['subcategories']) && $data['subcategories'] !== null ? (int) $data['subcategories'] : null,
            'type_id' => isset($data['types']) && $data['types'] !== null ? (int) $data['types'] : null,
            'category' => $data['category'] ?? null,
            'subcategory' => $data['subcategory'] ?? null,
            'type' => $data['type'] ?? null,
            'characteristics' => (object) ($data['characteristics'] ?? []),
            'variants' => (object) ($data['variants'] ?? []),
            'images' => $images,
            'videos' => $videos,
            'rating' => (float) ($data['rating'] ?? 0),
            'created_at' => $createdAt > 0 ? gmdate('c', $createdAt) : null,
        ];
    }
}
