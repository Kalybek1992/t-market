<?php

namespace App\Http\Controllers;

use App\Project\Services\SellerWorkspaceEvents;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerWorkspaceController extends Controller
{
    private const STATES = [
        0 => 'В обработке',
        1 => 'Обработан',
        2 => 'Оплачен',
        3 => 'В пути',
        4 => 'В пункте выдачи',
        5 => 'Выдан покупателю',
        6 => 'Отменён',
    ];

    public function dashboard(Request $request): View
    {
        $shop = $this->shop($request);
        $shopId = (int) $shop->id;
        $productBase = DB::table('products')->where('shop_id', $shopId);
        $orderBase = DB::table('orders as o')->join('products as p', 'p.id', '=', 'o.product_id')
            ->leftJoin('user_shop as s', 's.id', '=', 'p.shop_id')->where('p.shop_id', $shopId);
        $now = time();
        $newOrders = (clone $orderBase)->where('o.seller_status', 0)->count();
        $shipDeadline = 'COALESCE(o.seller_promised_ship_at, o.created_at + (COALESCE(p.processing_days, s.processing_days, 2) * 86400))';
        $deliveryDeadline = 'COALESCE(o.seller_promised_delivery_at, o.created_at + ((COALESCE(p.processing_days, s.processing_days, 2) + COALESCE(s.delivery_days, 7)) * 86400))';
        $overdueOrders = (clone $orderBase)->where(function ($query) use ($now, $shipDeadline, $deliveryDeadline) {
            $query->where(function ($sub) use ($now, $shipDeadline) {
                $sub->whereIn('o.seller_status', [0, 1, 2])->whereRaw($shipDeadline . ' < ?', [$now]);
            })->orWhere(function ($sub) use ($now, $deliveryDeadline) {
                $sub->where('o.seller_status', 3)->whereRaw($deliveryDeadline . ' < ?', [$now]);
            });
        })->count();
        $latestOrders = (clone $orderBase)
            ->leftJoin('buyer_users as u', 'u.id', '=', 'o.user_id')
            ->orderByDesc('o.created_at')->orderByDesc('o.id')
            ->limit(6)
            ->get(['o.id', 'o.quantity', 'o.total_amount', 'o.status', 'o.seller_status', 'o.created_at', 'o.seller_promised_ship_at', 'o.seller_promised_delivery_at', 'p.name as product_name', 'p.processing_days as product_processing_days', 'u.phone', 'u.name as buyer_name']);
        foreach ($latestOrders as $order) {
            $this->hydrateDeadlines($order, $shop);
            $order->overdue_days = $this->overdueDays($order);
        }
        $unread = DB::table('seller_notifications')->where('seller_user_id', (int) $this->seller($request)->id)->where('is_read', 0)->count();

        return view('Seller.dashboard', [
            'shop' => $shop,
            'stats' => [
                'products' => (clone $productBase)->where('deleted_at', 0)->count(),
                'active_products' => (clone $productBase)->where('deleted_at', 0)->where('status', 1)->count(),
                'low_stock' => (clone $productBase)->where('deleted_at', 0)->where('status', 1)->where('quantity', '<=', 5)->count(),
                'new_orders' => $newOrders,
                'overdue_orders' => $overdueOrders,
                'sales_30d' => (float) (clone $orderBase)->where('o.status', '!=', 6)->where('o.created_at', '>=', $now - 30 * 86400)->sum('o.total_amount'),
                'pickup' => (clone $orderBase)->where('o.seller_status', 4)->count(),
                'unread' => $unread,
            ],
            'latestOrders' => $latestOrders,
        ]);
    }

    public function orders(Request $request): View
    {
        $shop = $this->shop($request);
        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:all,new,processing,processed,paid,delivery,pickup,completed,cancelled,overdue'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $filter = $filters['status'] ?? 'all';
        $query = DB::table('orders as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->leftJoin('user_shop as s', 's.id', '=', 'p.shop_id')
            ->leftJoin('buyer_users as u', 'u.id', '=', 'o.user_id')
            ->where('p.shop_id', (int) $shop->id)
            ->select(['o.id', 'o.product_id', 'o.user_id', 'o.quantity', 'o.status', 'o.seller_status', 'o.total_amount', 'o.product_attributes', 'o.created_at', 'o.seller_promised_ship_at', 'o.seller_promised_delivery_at', 'o.seller_status_updated_at', 'p.name as product_name', 'p.processing_days as product_processing_days', 'u.phone', 'u.name as buyer_name']);

        if ($filter === 'new') {
            $query->where('o.seller_status', 0);
        } elseif ($filter === 'processing') {
            $query->whereIn('o.seller_status', [0, 1]);
        } elseif ($filter === 'processed') {
            $query->where('o.seller_status', 1);
        } elseif ($filter === 'paid') {
            $query->where('o.seller_status', 2);
        } elseif ($filter === 'delivery') {
            $query->where('o.seller_status', 3);
        } elseif ($filter === 'pickup') {
            $query->where('o.seller_status', 4);
        } elseif ($filter === 'completed') {
            $query->where('o.seller_status', 5);
        } elseif ($filter === 'cancelled') {
            $query->where('o.seller_status', 6);
        } elseif ($filter === 'overdue') {
            $now = time();
            $query->where(function ($sub) use ($now) {
                $sub->where(function ($due) use ($now) {
                    $due->whereIn('o.seller_status', [0, 1, 2])->whereRaw('COALESCE(o.seller_promised_ship_at, o.created_at + (COALESCE(p.processing_days, s.processing_days, 2) * 86400)) < ?', [$now]);
                })->orWhere(function ($due) use ($now) {
                    $due->where('o.seller_status', 3)->whereRaw('COALESCE(o.seller_promised_delivery_at, o.created_at + ((COALESCE(p.processing_days, s.processing_days, 2) + COALESCE(s.delivery_days, 7)) * 86400)) < ?', [$now]);
                });
            });
        }
        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('p.name', 'like', '%' . addcslashes($search, '%_\\') . '%')
                    ->orWhere('u.phone', 'like', '%' . addcslashes($search, '%_\\') . '%')
                    ->orWhere('u.name', 'like', '%' . addcslashes($search, '%_\\') . '%');
            });
        }

        $orders = $query->orderByDesc('o.created_at')->orderByDesc('o.id')->paginate(20)->withQueryString();
        foreach ($orders as $order) {
            $this->hydrateDeadlines($order, $shop);
            $order->seller_status_label = self::STATES[(int) $order->seller_status] ?? self::STATES[0];
            $order->overdue_days = $this->overdueDays($order);
        }

        return view('Seller.orders', ['shop' => $shop, 'orders' => $orders, 'filter' => $filter, 'search' => $search, 'states' => self::STATES]);
    }

    public function updateOrderStatus(Request $request, int $order): RedirectResponse
    {
        $data = $request->validate(['seller_status' => ['required', 'integer', 'in:1,2,3,4,5,6']]);
        $seller = $this->seller($request);
        $shop = $this->shop($request);
        $next = (int) $data['seller_status'];

        $updated = DB::transaction(function () use ($order, $shop, $seller, $next) {
            $row = DB::table('orders as o')
                ->join('products as p', 'p.id', '=', 'o.product_id')
                ->where('p.shop_id', (int) $shop->id)
                ->where('o.id', $order)
                ->lockForUpdate()
                ->first(['o.id', 'o.user_id', 'o.status', 'o.seller_status', 'o.product_id', 'o.quantity']);
            if (!$row) {
                abort(404);
            }
            $current = (int) $row->seller_status;
            $allowed = $next === 6 ? in_array($current, [0, 1, 2], true) : $next === $current + 1;
            if (!$allowed || (int) $row->status === 6) {
                return false;
            }

            $now = time();
            $coreStatus = $next;
            DB::table('orders')->where('id', $order)->update([
                'seller_status' => $next,
                'seller_status_updated_at' => $now,
                'status' => $coreStatus,
            ]);

            if (in_array($next, [1, 2, 3, 4, 5, 6], true)) {
                DB::table('order_status_history')->insert([
                    'order_id' => $order,
                    'user_id' => (int) $seller->id,
                    'status' => $coreStatus,
                    'changed_at' => $now,
                ]);
            }
            if ($next === 6) {
                DB::table('products')->where('id', (int) $row->product_id)->increment('quantity', max(1, (int) $row->quantity));
            }
            return true;
        });

        if (!$updated) {
            return back()->with('seller_error', 'Этот переход статуса недоступен. Обновите список заказов.');
        }

        SellerWorkspaceEvents::statusChanged($order, $next);
        return back()->with('seller_success', 'Статус заказа обновлён.');
    }

    public function storeSettings(Request $request): View
    {
        return view('Seller.store', ['shop' => $this->shop($request)]);
    }

    public function updateStoreSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:4000'],
            'description_ky' => ['nullable', 'string', 'max:4000'],
            'shop_phone' => ['nullable', 'string', 'max:32'],
            'telegram_chat_id' => ['nullable', 'string', 'max:64', 'regex:/^-?\d+$/'],
            'processing_days' => ['required', 'integer', 'between:1,30'],
            'delivery_days' => ['required', 'integer', 'between:1,60'],
        ], [
            'telegram_chat_id.regex' => 'Укажите числовой ID Telegram-чата, например -100…',
        ]);
        $data['shop_phone'] = trim((string) ($data['shop_phone'] ?? '')) ?: null;
        $data['telegram_chat_id'] = trim((string) ($data['telegram_chat_id'] ?? '')) ?: null;
        $data['description'] = trim((string) ($data['description'] ?? '')) ?: null;
        $data['description_ky'] = trim((string) ($data['description_ky'] ?? '')) ?: null;
        $data['updated_at'] = time();
        DB::table('user_shop')->where('id', (int) $this->shop($request)->id)->update($data);

        return redirect()->route('seller.store.edit')->with('seller_success', 'Настройки магазина сохранены.');
    }

    public function analytics(Request $request): View
    {
        $shop = $this->shop($request);
        $shopId = (int) $shop->id;
        $orderStats = DB::table('orders as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->where('p.shop_id', $shopId)->where('o.status', '!=', 6)
            ->groupBy('o.product_id')
            ->select('o.product_id', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(o.quantity) as sold_quantity'), DB::raw('SUM(o.total_amount) as order_total'));
        $cartStats = DB::table('cart_items as ci')
            ->join('products as p', 'p.id', '=', 'ci.product_id')
            ->where('p.shop_id', $shopId)
            ->groupBy('ci.product_id')
            ->select('ci.product_id', DB::raw('COUNT(DISTINCT ci.basket_id) as cart_baskets'), DB::raw('SUM(ci.quantity) as cart_quantity'));
        $favoriteStats = DB::table('favorites as f')
            ->join('products as p', 'p.id', '=', 'f.product_id')
            ->where('p.shop_id', $shopId)
            ->groupBy('f.product_id')
            ->select('f.product_id', DB::raw('COUNT(*) as favorite_count'));
        $products = DB::table('products as p')
            ->where('p.shop_id', $shopId)
            ->where('p.deleted_at', 0)
            ->leftJoinSub($orderStats, 'os', fn ($join) => $join->on('os.product_id', '=', 'p.id'))
            ->leftJoinSub($cartStats, 'cs', fn ($join) => $join->on('cs.product_id', '=', 'p.id'))
            ->leftJoinSub($favoriteStats, 'fs', fn ($join) => $join->on('fs.product_id', '=', 'p.id'))
            ->orderByRaw('COALESCE(os.sold_quantity, 0) DESC')
            ->get([
                'p.id', 'p.name', 'p.price', 'p.quantity', 'p.sale_price',
                DB::raw('COALESCE(os.order_count, 0) as order_count'),
                DB::raw('COALESCE(os.sold_quantity, 0) as sold_quantity'),
                DB::raw('COALESCE(os.order_total, 0) as order_total'),
                DB::raw('COALESCE(cs.cart_baskets, 0) as cart_baskets'),
                DB::raw('COALESCE(cs.cart_quantity, 0) as cart_quantity'),
                DB::raw('COALESCE(fs.favorite_count, 0) as favorite_count'),
            ]);

        $totals = [
            'orders' => (int) $products->sum('order_count'),
            'units' => (int) $products->sum('sold_quantity'),
            'cart_baskets' => (int) $products->sum('cart_baskets'),
            'favorites' => (int) $products->sum('favorite_count'),
            'promoted' => (int) $products->filter(fn ($product) => (float) ($product->sale_price ?? 0) > 0)->count(),
        ];

        return view('Seller.analytics', ['shop' => $shop, 'products' => $products, 'totals' => $totals]);
    }

    public function promotions(Request $request): View
    {
        $shop = $this->shop($request);
        $promotions = DB::table('products')
            ->where('shop_id', (int) $shop->id)
            ->where('deleted_at', 0)
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->orderBy('sale_ends_at')
            ->get(['id', 'name', 'price', 'sale_price', 'sale_starts_at', 'sale_ends_at', 'status', 'quantity']);

        return view('Seller.promotions', ['shop' => $shop, 'promotions' => $promotions]);
    }

    public function notifications(Request $request): View
    {
        $sellerId = (int) $this->seller($request)->id;
        $notifications = DB::table('seller_notifications')
            ->where('seller_user_id', $sellerId)
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('Seller.notifications', ['shop' => $this->shop($request), 'notifications' => $notifications]);
    }

    public function markNotificationRead(Request $request, int $notification): RedirectResponse
    {
        DB::table('seller_notifications')
            ->where('id', $notification)
            ->where('seller_user_id', (int) $this->seller($request)->id)
            ->where('is_read', 0)
            ->update(['is_read' => 1, 'read_at' => time()]);

        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        DB::table('seller_notifications')
            ->where('seller_user_id', (int) $this->seller($request)->id)
            ->where('is_read', 0)
            ->update(['is_read' => 1, 'read_at' => time()]);

        return back()->with('seller_success', 'Уведомления отмечены как прочитанные.');
    }

    private function hydrateDeadlines(object $order, object $shop): void
    {
        $createdAt = (int) ($order->created_at ?? time());
        $processingDays = (int) ($order->product_processing_days ?: ($order->shop_processing_days ?? $shop->processing_days ?? 2));
        $deliveryDays = (int) ($order->shop_delivery_days ?? $shop->delivery_days ?? 7);
        $order->seller_promised_ship_at = (int) ($order->seller_promised_ship_at ?: $createdAt + $processingDays * 86400);
        $order->seller_promised_delivery_at = (int) ($order->seller_promised_delivery_at ?: $order->seller_promised_ship_at + $deliveryDays * 86400);
    }

    private function overdueDays(object $order): int
    {
        $status = (int) ($order->seller_status ?? 0);
        $deadline = $status === 3 ? (int) $order->seller_promised_delivery_at : (int) $order->seller_promised_ship_at;
        return in_array($status, [0, 1, 2, 3], true) && $deadline < time() ? (int) ceil((time() - $deadline) / 86400) : 0;
    }

    private function seller(Request $request): object
    {
        return $request->attributes->get('seller_user');
    }

    private function shop(Request $request): object
    {
        return $request->attributes->get('seller_shop');
    }
}
