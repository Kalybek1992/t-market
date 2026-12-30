<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\Orders;
use Illuminate\Support\Facades\DB;

/**
 * @DESC Validates email unique in users table
 */
class OrdersLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setProductOrder(array $data)
    {
        $build = Orders::newQueryBuilder()
            ->insert($data);

      return PdoConnector::execute($build);
    }


    public static function getOrdersBasket($basket_id, $user_id, $time)
    {
        $build = Orders::newQueryBuilder()
            ->select([
                'orders.id as order_id',
                'ct.product_id as product_id',
                'ct.quantity as quantity',
                'ct.product_attributes as product_attributes'
            ])
            ->leftJoin('cart_items ct')
            ->on([
                'ct.basket_id = basket_id'
            ])
            ->where([
                'basket_id = ?' => $basket_id,
                'user_id = ?' => $user_id,
                'created_at = ?' => $time,
            ]);

        return PdoConnector::execute($build);
    }

    public static function getProductsOrder($user_id, int $limit = 30)
    {
        $user_orders = Orders::newQueryBuilder()
            ->select([
                'orders.id as order_id',
                'orders.created_at as order_date',
                'orders.status as order_status',
                'orders.quantity as quantity',
                'orders.total_amount as total_amount',
                'orders.delivery_fee as delivery_fee',
                'orders.product_attributes as product_attributes',
                'p.id as product_id',
                'p.name as product_name',
                'p.price as product_price',
                'p.slug as product_slug',
                'pi.image_urls as product_image',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id',
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = p.id',
            ])
            ->where([
                'user_id = ?' => $user_id,
            ])
            ->orderBy('orders.created_at', 'desc')
            ->limit($limit);


        $orders = PdoConnector::execute($user_orders) ?? [];

        if (!$orders) {
            return [];
        }

        // Помечаем позиции, которые были оформлены из корзины (cart_items_order.orders_id = orders.created_at).
        $cartPairs = [];
        try {
            $orderTimestamps = array_values(array_unique(array_filter(array_map(
                static fn($order) => (string) ($order->order_date ?? ''),
                $orders
            ))));
            if ($orderTimestamps) {
                $cartRows = DB::table('cart_items_order')
                    ->whereIn('orders_id', $orderTimestamps)
                    ->get(['orders_id', 'product_id']);
                foreach ($cartRows as $cartRow) {
                    $cartPairs[(string) $cartRow->orders_id . ':' . (int) $cartRow->product_id] = true;
                }
            }
        } catch (\Throwable $e) {
            $cartPairs = [];
        }

        foreach ($orders as $order) {
            $pairKey = (string) ($order->order_date ?? '') . ':' . (int) ($order->product_id ?? 0);
            $isCart = isset($cartPairs[$pairKey]);
            $order->is_cart_order = $isCart;
            $order->order_source = $isCart ? 'cart' : 'product';
            $order->order_group_key = $isCart
                ? 'cart-' . (int) ($order->order_date ?? 0)
                : 'order-' . (int) ($order->order_id ?? 0);
        }

        return $orders;
    }

    /**
     * Returns one page of buyer order groups while keeping all products from a
     * cart checkout together. Cart rows are stored as individual order rows,
     * linked by their shared created_at value in cart_items_order.
     */
    public static function getProductsOrderPage(int $userId, int $perPage = 20, ?string $status = null, ?int $page = null): array
    {
        $perPage = max(1, min(50, $perPage));
        $cartMatch = 'EXISTS (SELECT 1 FROM cart_items_order AS cio WHERE cio.orders_id = o.created_at AND cio.product_id = o.product_id)';

        $orderRows = DB::table('orders as o')
            ->where('o.user_id', $userId)
            ->select(['o.id', 'o.created_at', 'o.status'])
            ->selectRaw("CASE WHEN {$cartMatch} THEN 1 ELSE 0 END AS group_is_cart")
            ->selectRaw("CASE WHEN {$cartMatch} THEN o.created_at ELSE o.id END AS group_value");

        $makeGroupQuery = static fn ($rows) => DB::query()
            ->fromSub($rows, 'profile_order_rows')
            ->select('group_is_cart', 'group_value')
            ->selectRaw('MAX(created_at) AS group_date')
            ->selectRaw('MAX(id) AS group_order_id')
            ->selectRaw('MAX(status) AS group_status')
            ->groupBy('group_is_cart', 'group_value')
            ->orderByDesc('group_date')
            ->orderByDesc('group_order_id');

        $allGroupsQuery = $makeGroupQuery(clone $orderRows);
        $filteredRows = clone $orderRows;
        if ($status !== null) {
            $filteredRows->where('o.status', (int) $status);
        }
        $groups = $makeGroupQuery($filteredRows);

        $totalGroups = (clone $groups)->getCountForPagination();
        $lastPage = max(1, (int) ceil($totalGroups / $perPage));
        $page = min($lastPage, max(1, $page ?? \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage('page')));
        $paginator = (clone $groups)->paginate($perPage, ['*'], 'page', $page);
        $groupRows = collect($paginator->items());
        $cartDates = $groupRows
            ->filter(static fn ($group) => (int) $group->group_is_cart === 1)
            ->pluck('group_value')->map(static fn ($value) => (int) $value)->all();
        $orderIds = $groupRows
            ->filter(static fn ($group) => (int) $group->group_is_cart !== 1)
            ->pluck('group_value')->map(static fn ($value) => (int) $value)->all();

        $orders = collect();
        if ($orderIds || $cartDates) {
            $query = DB::table('orders as o')
                ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
                ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
                ->where('o.user_id', $userId)
                ->where(static function ($where) use ($orderIds, $cartDates): void {
                    if ($orderIds) {
                        $where->whereIn('o.id', $orderIds);
                    }

                    if ($cartDates) {
                        $cartCondition = static function ($cartRows) use ($cartDates): void {
                            $cartRows->whereIn('o.created_at', $cartDates)
                                ->whereExists(static function ($cartItems): void {
                                    $cartItems->selectRaw('1')
                                        ->from('cart_items_order as cio')
                                        ->whereColumn('cio.orders_id', 'o.created_at')
                                        ->whereColumn('cio.product_id', 'o.product_id');
                                });
                        };

                        if ($orderIds) {
                            $where->orWhere($cartCondition);
                        } else {
                            $where->where($cartCondition);
                        }
                    }
                })
                ->orderByDesc('o.created_at')
                ->orderByDesc('o.id')
                ->select([
                    'o.id as order_id',
                    'o.created_at as order_date',
                    'o.status as order_status',
                    'o.quantity as quantity',
                    'o.total_amount as total_amount',
                    'o.delivery_fee as delivery_fee',
                    'o.product_attributes as product_attributes',
                    'o.product_id as product_id',
                    'p.name as product_name',
                    'p.price as product_price',
                    'p.slug as product_slug',
                    'pi.image_urls as product_image',
                ]);

            $orders = $query->get();
        }

        $cartPairs = [];
        if ($cartDates) {
            $cartRows = DB::table('cart_items_order')
                ->whereIn('orders_id', $cartDates)
                ->get(['orders_id', 'product_id']);
            foreach ($cartRows as $cartRow) {
                $cartPairs[(string) $cartRow->orders_id . ':' . (int) $cartRow->product_id] = true;
            }
        }

        foreach ($orders as $order) {
            $pairKey = (string) ($order->order_date ?? '') . ':' . (int) ($order->product_id ?? 0);
            $isCart = isset($cartPairs[$pairKey]);
            $order->is_cart_order = $isCart;
            $order->order_source = $isCart ? 'cart' : 'product';
            $order->order_group_key = $isCart
                ? 'cart-' . (int) ($order->order_date ?? 0)
                : 'order-' . (int) ($order->order_id ?? 0);
        }

        $allGroups = DB::query()
            ->fromSub((clone $allGroupsQuery)->reorder(), 'profile_order_groups')
            ->select('group_status')
            ->selectRaw('COUNT(*) AS group_count')
            ->groupBy('group_status')
            ->get();

        $statusCounts = ['all' => 0];
        foreach ($allGroups as $group) {
            $groupCount = (int) $group->group_count;
            $class = function_exists('order_status_meta')
                ? (order_status_meta((int) $group->group_status)['class'] ?? 'processing')
                : 'processing';
            $statusCounts[$class] = ($statusCounts[$class] ?? 0) + $groupCount;
            $statusCounts['all'] += $groupCount;
        }

        return [
            'orders' => $orders->all(),
            'paginator' => $paginator,
            'status_counts' => $statusCounts,
        ];
    }


}
