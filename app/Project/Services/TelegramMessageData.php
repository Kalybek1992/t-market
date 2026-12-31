<?php

namespace App\Project\Services;

use Illuminate\Support\Facades\DB;

class TelegramMessageData
{
    public static function esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function phone(?string $phone): string
    {
        if (function_exists('format_display_phone')) {
            return format_display_phone((string) $phone);
        }

        return (string) $phone;
    }

    public static function dateTime(int $timestamp): string
    {
        if (function_exists('format_order_datetime')) {
            return format_order_datetime($timestamp);
        }

        return $timestamp > 0 ? date('d.m.Y, H:i', $timestamp) : '—';
    }

    public static function buyer(?int $userId, ?string $fallbackPhone = null, ?object $fallbackUser = null): array
    {
        $row = null;
        if ($userId && $userId > 0) {
            try {
                $row = DB::table('buyer_users as u')
                    ->leftJoin('regions as r', 'r.id', '=', 'u.region_id')
                    ->leftJoin('districts as d', 'd.id', '=', 'u.district_id')
                    ->where('u.id', $userId)
                    ->first([
                        'u.id',
                        'u.name',
                        'u.phone',
                        'u.address',
                        'r.name as region_name',
                        'd.name as district_name',
                    ]);
            } catch (\Throwable $e) {
                $row = null;
            }
        }

        $name = trim((string) ($row->name ?? ($fallbackUser->name ?? '')));
        $phoneRaw = trim((string) ($row->phone ?? ($fallbackUser->phone ?? $fallbackPhone ?? '')));
        $region = trim((string) ($row->region_name ?? ($fallbackUser->regions_name ?? '')));
        $district = trim((string) ($row->district_name ?? ($fallbackUser->districts_name ?? '')));
        $address = trim((string) ($row->address ?? ($fallbackUser->address ?? '')));

        return [
            'id' => (int) ($userId ?: 0),
            'name' => $name !== '' ? $name : '—',
            'phone' => $phoneRaw !== '' ? self::phone($phoneRaw) : '—',
            'region' => $region !== '' ? $region : '—',
            'district' => $district !== '' ? $district : '—',
            'address' => $address !== '' ? $address : '—',
        ];
    }

    public static function product(?int $productId, ?string $fallbackName = null, ?string $fallbackSlug = null): ?array
    {
        $row = null;
        if ($productId && $productId > 0) {
            try {
                $row = DB::table('products')->where('id', $productId)->first(['id', 'name', 'slug', 'price']);
            } catch (\Throwable $e) {
                $row = null;
            }
        }

        $id = (int) ($row->id ?? $productId ?? 0);
        $name = trim((string) ($row->name ?? $fallbackName ?? ''));
        if ($id <= 0 && $name === '') {
            return null;
        }

        $slug = $row->slug ?? $fallbackSlug ?? null;
        $url = $id > 0 ? \product_url(['id' => $id, 'slug' => $slug]) : '';

        return [
            'id' => $id,
            'name' => $name !== '' ? $name : ('Товар #' . $id),
            'slug' => $slug,
            'url' => $url,
            'price' => isset($row->price) ? (float) $row->price : null,
        ];
    }

    public static function order(?int $orderId): ?array
    {
        if (!$orderId || $orderId <= 0) {
            return null;
        }

        try {
            $row = DB::table('orders')
                ->where('id', $orderId)
                ->first(['id', 'user_id', 'product_id', 'quantity', 'total_amount', 'created_at']);
            if (!$row) {
                return null;
            }

            $isCart = DB::table('cart_items_order')
                ->where('orders_id', $row->created_at)
                ->exists();

            $query = DB::table('orders as o')
                ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
                ->where('o.user_id', $row->user_id);

            if ($isCart) {
                $query->where('o.created_at', $row->created_at);
            } else {
                $query->where('o.id', $row->id);
            }

            $rows = $query->orderBy('o.id')->get([
                'o.id',
                'o.product_id',
                'o.quantity',
                'o.total_amount',
                'p.name as product_name',
                'p.slug as product_slug',
            ]);

            $items = [];
            $orderIds = [];
            $total = 0.0;
            $quantity = 0;
            foreach ($rows as $itemRow) {
                $pid = (int) ($itemRow->product_id ?? 0);
                $name = trim((string) ($itemRow->product_name ?? '')) ?: ('Товар #' . $pid);
                $itemUrl = $pid > 0
                    ? \product_url(['id' => $pid, 'slug' => $itemRow->product_slug ?? null])
                    : '';
                $items[] = [
                    'order_id' => (int) $itemRow->id,
                    'product_id' => $pid,
                    'name' => $name,
                    'url' => $itemUrl,
                    'quantity' => (int) ($itemRow->quantity ?? 1),
                    'total' => (float) ($itemRow->total_amount ?? 0),
                ];
                $orderIds[] = (int) $itemRow->id;
                $total += (float) ($itemRow->total_amount ?? 0);
                $quantity += (int) ($itemRow->quantity ?? 1);
            }

            return [
                'id' => (int) $row->id,
                'order_ids' => $orderIds,
                'is_cart' => $isCart,
                'date_ts' => (int) ($row->created_at ?? 0),
                'items' => $items,
                'quantity' => $quantity,
                'total' => $total,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function sellerOrdersUrl(?int $orderId = null): string
    {
        try {
            return $orderId && $orderId > 0
                ? route('seller.orders', ['q' => $orderId])
                : route('seller.orders');
        } catch (\Throwable $e) {
            return $orderId && $orderId > 0
                ? url('/seller/orders?q=' . $orderId)
                : url('/seller/orders');
        }
    }
}
