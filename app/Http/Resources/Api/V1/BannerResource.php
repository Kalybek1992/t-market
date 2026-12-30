<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = is_array($this->resource) ? $this->resource : (array) $this->resource;
        $startsAt = !empty($data['starts_at']) ? (int) $data['starts_at'] : null;
        $endsAt = !empty($data['ends_at']) ? (int) $data['ends_at'] : null;
        $now = time();
        $active = filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $visible = $active
            && ($startsAt === null || $startsAt <= $now)
            && ($endsAt === null || $endsAt >= $now);
        $createdAt = $data['created_at'] ?? null;
        $updatedAt = $data['updated_at'] ?? null;

        return [
            'id' => (int) ($data['id'] ?? 0),
            'placement' => (string) ($data['placement'] ?? 'main'),
            'code' => (string) ($data['code'] ?? ''),
            'template' => $data['template'] ?? null,
            'theme' => (string) ($data['theme'] ?? 'light'),
            'label' => $data['label'] ?? null,
            'kicker' => $data['kicker'] ?? null,
            'title' => (string) ($data['title'] ?? ''),
            'accent' => $data['accent'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'cta_text' => $data['cta_text'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'icon' => $data['icon'] ?? null,
            'span' => (int) ($data['span'] ?? 2),
            'image_desktop' => $data['image_desktop'] ?? null,
            'image_mobile' => $data['image_mobile'] ?? null,
            'image_alt' => $data['image_alt'] ?? null,
            'is_active' => $active,
            'is_visible' => $visible,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'starts_at' => $startsAt !== null ? gmdate('c', $startsAt) : null,
            'ends_at' => $endsAt !== null ? gmdate('c', $endsAt) : null,
            'created_at' => $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->toIso8601String() : null,
            'updated_at' => $updatedAt ? \Illuminate\Support\Carbon::parse($updatedAt)->toIso8601String() : null,
        ];
    }
}
