<?php

namespace App\Project\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BannerService
{
    public const PLACEMENTS = ['main', 'inline'];
    public const MAIN_TEMPLATES = ['main', 'cargo', 'order', 'pickup', 'generic'];
    public const THEMES = ['yellow', 'green', 'dark', 'light'];
    public const ICONS = [
        'package', 'truck', 'cart', 'bell', 'support', 'tag', 'wallet',
        'shield-check', 'star', 'heart', 'map-pin', 'phone', 'megaphone',
        'plane', 'clock', 'image', 'send',
    ];

    private ?array $activeCache = null;

    public function activeMainSlides(): array
    {
        $rows = $this->activeRows('main');
        if ($rows === null) {
            return array_map(function ($slide, $index) {
                $slide['db_id'] = 0;
                $slide['template'] = $slide['id'] ?? 'main';
                $slide['image_desktop'] = null;
                $slide['image_mobile'] = null;
                $slide['image_alt'] = null;
                $slide['sort_order'] = $index + 1;
                return $slide;
            }, (array) config('banners.slides', []), array_keys((array) config('banners.slides', [])));
        }

        return array_map(fn ($row) => $this->toMainSlide($row), $rows);
    }

    public function activeInlineBanners(): array
    {
        $rows = $this->activeRows('inline');
        if ($rows === null) {
            return array_values((array) config('inline_banners', []));
        }

        return array_map(fn ($row) => $this->toInlineBanner($row), $rows);
    }

    public function activeForApi(string $placement = ''): array
    {
        if (!$this->hasTable()) {
            return [];
        }
        $now = time();
        $query = DB::table('banners')
            ->where('is_active', 1)
            ->where(function ($sub) use ($now) {
                $sub->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($sub) use ($now) {
                $sub->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
        if ($placement !== '') {
            $query->where('placement', $placement);
        }
        if ($placement === '') {
            $query->orderByRaw("CASE WHEN placement = 'main' THEN 0 ELSE 1 END");
        }
        $query->orderBy('sort_order')->orderBy('id');

        return $query->get()->map(fn ($row) => (array) $row)->all();
    }

    public function all(string $placement = ''): array
    {
        $query = DB::table('banners')->orderByRaw("CASE WHEN placement = 'main' THEN 0 ELSE 1 END")->orderBy('sort_order')->orderBy('id');
        if ($placement !== '') {
            $query->where('placement', $placement);
        }

        return $query->get()->map(fn ($row) => (array) $row)->all();
    }

    public function find(int $id): ?array
    {
        $row = DB::table('banners')->where('id', $id)->first();

        return $row ? (array) $row : null;
    }

    public function create(array $data): array
    {
        $payload = $this->normalizePayload($data, null);
        if (empty($payload['code'])) {
            $payload['code'] = $this->uniqueCode('', (string) $payload['title'], (string) $payload['placement']);
        } else {
            $payload['code'] = $this->uniqueCode($payload['code'], (string) $payload['title'], (string) $payload['placement']);
        }
        if (!array_key_exists('sort_order', $payload) || $payload['sort_order'] === null) {
            $payload['sort_order'] = ((int) DB::table('banners')->max('sort_order')) + 1;
        }
        $payload['created_at'] = now();
        $payload['updated_at'] = now();

        $id = (int) DB::table('banners')->insertGetId($payload);
        $this->flushCache();

        return $this->find($id) ?? [];
    }

    public function update(int $id, array $data): ?array
    {
        $existing = $this->find($id);
        if (!$existing) {
            return null;
        }

        $payload = $this->normalizePayload($data, $existing);
        $placement = (string) ($payload['placement'] ?? $existing['placement'] ?? 'main');
        if (array_key_exists('code', $data) && trim((string) $data['code']) !== '' && $payload['code'] !== $existing['code']) {
            $payload['code'] = $this->uniqueCode((string) $payload['code'], (string) ($payload['title'] ?? $existing['title']), $placement, $id);
        } elseif ($placement !== (string) ($existing['placement'] ?? '')) {
            $payload['code'] = $this->uniqueCode((string) ($existing['code'] ?? ''), (string) ($payload['title'] ?? $existing['title']), $placement, $id);
        } else {
            unset($payload['code']);
        }
        $payload['updated_at'] = now();

        DB::table('banners')->where('id', $id)->update($payload);
        $this->flushCache();

        foreach (['image_desktop', 'image_mobile'] as $field) {
            if (array_key_exists($field, $payload) && ($payload[$field] ?? null) !== ($existing[$field] ?? null)) {
                $this->deleteUploadedImage($existing[$field] ?? null);
            }
        }

        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $existing = $this->find($id);
        if (!$existing) {
            return false;
        }
        $deleted = DB::table('banners')->where('id', $id)->delete() > 0;
        if ($deleted) {
            $this->deleteUploadedImage($existing['image_desktop'] ?? null);
            $this->deleteUploadedImage($existing['image_mobile'] ?? null);
        }
        $this->flushCache();

        return $deleted;
    }

    public function toMainSlide(array $row): array
    {
        $template = (string) ($row['template'] ?? '');
        if (!in_array($template, ['main', 'cargo', 'order', 'pickup'], true)) {
            $template = 'generic';
        }
        $code = trim((string) ($row['code'] ?? '')) ?: ('banner-' . (int) ($row['id'] ?? 0));
        $title = (string) ($row['title'] ?? '');

        return [
            'id' => $code,
            'db_id' => (int) ($row['id'] ?? 0),
            'label' => trim((string) ($row['label'] ?? '')) ?: $title,
            'view' => 'Banners.slides.' . $template,
            'template' => $template,
            'theme' => (string) ($row['theme'] ?? 'light'),
            'kicker' => $row['kicker'] ?? null,
            'title' => $title,
            'accent' => $row['accent'] ?? null,
            'subtitle' => (string) ($row['subtitle'] ?? ''),
            'cta' => (string) (($row['cta_text'] ?? '') ?: 'Подробнее'),
            'url' => (string) (($row['cta_url'] ?? '') ?: '/catalog'),
            'image_desktop' => $row['image_desktop'] ?? null,
            'image_mobile' => $row['image_mobile'] ?? null,
            'image_alt' => $row['image_alt'] ?? null,
            'sort_order' => (int) ($row['sort_order'] ?? 0),
        ];
    }

    public function toInlineBanner(array $row): array
    {
        return [
            'id' => trim((string) ($row['code'] ?? '')) ?: ('banner-' . (int) ($row['id'] ?? 0)),
            'db_id' => (int) ($row['id'] ?? 0),
            'theme' => (string) ($row['theme'] ?? 'light'),
            'span' => max(2, min(3, (int) ($row['span'] ?? 2))),
            'icon' => (string) (($row['icon'] ?? '') ?: 'package'),
            'kicker' => $row['kicker'] ?? null,
            'title' => (string) ($row['title'] ?? ''),
            'accent' => $row['accent'] ?? null,
            'subtitle' => (string) ($row['subtitle'] ?? ''),
            'cta' => (string) (($row['cta_text'] ?? '') ?: 'Подробнее'),
            'url' => (string) (($row['cta_url'] ?? '') ?: '/catalog'),
        ];
    }

    public function normalizePayload(array $data, ?array $existing): array
    {
        $creating = $existing === null;
        $placement = array_key_exists('placement', $data)
            ? (in_array($data['placement'] ?? '', self::PLACEMENTS, true) ? $data['placement'] : ($existing['placement'] ?? 'main'))
            : ($existing['placement'] ?? 'main');
        $payload = [];

        if ($creating || array_key_exists('placement', $data)) {
            $payload['placement'] = $placement;
        }
        if ($creating || array_key_exists('code', $data)) {
            $payload['code'] = $this->normalizeCode((string) ($data['code'] ?? ''));
        }
        if ($creating || array_key_exists('title', $data)) {
            $payload['title'] = trim((string) ($data['title'] ?? ''));
        }

        $nullableStrings = ['template', 'theme', 'label', 'kicker', 'accent', 'subtitle', 'cta_text', 'cta_url', 'icon', 'image_desktop', 'image_mobile', 'image_alt'];
        foreach ($nullableStrings as $field) {
            if (!$creating && !array_key_exists($field, $data)) {
                continue;
            }
            $value = $data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            if ($value === '') {
                $value = null;
            }
            if (in_array($field, ['cta_url', 'image_desktop', 'image_mobile'], true) && is_string($value) && $value !== null) {
                $value = $this->normalizeUrl($value);
            }
            $payload[$field] = $value;
        }

        if ($placement === 'main') {
            $placementChanged = !$creating && ($existing['placement'] ?? '') !== 'main';
            if ((!$creating && array_key_exists('template', $data)) || $creating || $placementChanged) {
                $template = $payload['template'] ?? ($existing['template'] ?? 'main');
                if (!in_array($template, self::MAIN_TEMPLATES, true)) {
                    $template = 'generic';
                }
                $payload['template'] = $template;
            }
            if (!array_key_exists('theme', $payload) && $creating) {
                $payload['theme'] = 'light';
            }
            if (!array_key_exists('cta_url', $payload) && $creating) {
                $payload['cta_url'] = '/catalog';
            }
        } else {
            $payload['template'] = null;
            if (!array_key_exists('theme', $payload) && $creating) {
                $payload['theme'] = 'light';
            }
            if (!$creating && $placement !== ($existing['placement'] ?? '')) {
                $payload['icon'] = $payload['icon'] ?? ($existing['icon'] ?? null) ?: 'package';
            } elseif ($creating) {
                $payload['icon'] = $payload['icon'] ?? 'package';
            }
            $span = array_key_exists('span', $data)
                ? (int) $data['span']
                : (int) ($existing['span'] ?? 2);
            $payload['span'] = max(2, min(3, $span));
            if (!array_key_exists('cta_url', $payload) && $creating) {
                $payload['cta_url'] = '/catalog';
            }
            if (!array_key_exists('cta_text', $payload) && $creating) {
                $payload['cta_text'] = 'Подробнее';
            }
        }

        if (array_key_exists('theme', $payload) && !in_array($payload['theme'], self::THEMES, true)) {
            $payload['theme'] = 'light';
        }
        if (array_key_exists('span', $payload) && $placement === 'main') {
            unset($payload['span']);
        }
        if (array_key_exists('icon', $payload) && $placement === 'main') {
            unset($payload['icon']);
        }

        if ($creating || array_key_exists('is_active', $data)) {
            $payload['is_active'] = filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        }
        if ($creating || array_key_exists('sort_order', $data)) {
            if (array_key_exists('sort_order', $data) && $data['sort_order'] !== null && $data['sort_order'] !== '') {
                $payload['sort_order'] = max(0, (int) $data['sort_order']);
            } elseif ($creating) {
                $payload['sort_order'] = null;
            }
        }
        foreach (['starts_at', 'ends_at'] as $field) {
            if ($creating || array_key_exists($field, $data)) {
                $payload[$field] = $this->toTimestamp($data[$field] ?? null);
            }
        }

        if ($creating) {
            $payload['theme'] = $payload['theme'] ?? 'light';
            $payload['span'] = $payload['span'] ?? 2;
            $payload['is_active'] = $payload['is_active'] ?? 1;
            $payload['sort_order'] = $payload['sort_order'] ?? null;
            $payload['template'] = $payload['template'] ?? ($payload['placement'] === 'inline' ? null : 'generic');
            $payload['icon'] = $payload['icon'] ?? ($payload['placement'] === 'inline' ? 'package' : null);
            $payload['cta_url'] = $payload['cta_url'] ?? '/catalog';
        }

        return $payload;
    }

    public function storeUploadedImage(\Illuminate\Http\UploadedFile $file): ?string
    {
        if (!$file->isValid()) {
            return null;
        }
        $path = $file->store('banners', 'public');

        return is_string($path) && $path !== '' ? '/storage/' . $path : null;
    }

    public function deleteUploadedImage(?string $url): void
    {
        $url = trim((string) $url);
        if (!str_starts_with($url, '/storage/banners/')) {
            return;
        }
        $relative = substr($url, strlen('/storage/'));
        if ($relative === '' || str_contains($relative, '..')) {
            return;
        }
        try {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($relative);
        } catch (\Throwable $e) {
        }
    }

    public function normalizeUrl(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }

        return '/' . ltrim($value, '/');
    }

    private function activeRows(string $placement): ?array
    {
        if (!$this->hasTable()) {
            return null;
        }
        if ($this->activeCache !== null && array_key_exists($placement, $this->activeCache)) {
            return $this->activeCache[$placement];
        }

        $now = time();
        $rows = DB::table('banners')
            ->where('placement', $placement)
            ->where('is_active', 1)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();

        $this->activeCache[$placement] = $rows;

        return $rows;
    }

    private function hasTable(): bool
    {
        try {
            return Schema::hasTable('banners');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function flushCache(): void
    {
        $this->activeCache = null;
    }

    private function normalizeCode(string $code): string
    {
        $code = trim($code);
        if ($code === '') {
            return '';
        }
        $slug = Str::slug($code);
        if ($slug === '') {
            $slug = 'banner';
        }

        return Str::limit($slug, 80, '');
    }

    private function uniqueCode(string $code, string $title, string $placement = 'main', int $excludeId = 0): string
    {
        $base = $this->normalizeCode($code);
        if ($base === '') {
            $base = 'banner';
        }
        if ($base === 'banner') {
            $translit = Str::slug($title);
            if ($translit !== '') {
                $base = Str::limit($translit, 70, '');
            }
        }
        $candidate = $base;
        $suffix = 2;
        while (true) {
            $query = DB::table('banners')->where('placement', $placement)->where('code', $candidate);
            if ($excludeId > 0) {
                $query->where('id', '!=', $excludeId);
            }
            if (!$query->exists()) {
                return $candidate;
            }
            $candidate = Str::limit($base, 70, '') . '-' . $suffix;
            $suffix++;
        }
    }

    private function toTimestamp(mixed $value): ?int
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
