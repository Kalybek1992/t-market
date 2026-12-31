<?php

namespace App\Http\Controllers;

use App\Project\LogicManagerTg\OrderSendMassageLM;
use App\Project\LogicPdoModel\CartItemsLM;
use App\Project\LogicPdoModel\CartItemsOrdersLM;
use App\Project\LogicPdoModel\OrdersLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use App\Project\Services\SellerWorkspaceEvents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class ProductsOrderController extends Controller
{
    public function legacyCheckoutRedirect(Request $request)
    {
        $rawProductId = $request->input('product_id');
        if ($rawProductId === null || $rawProductId === '') {
            return redirect('/catalog', 301);
        }

        $queryString = $request->getQueryString();

        return redirect('/checkout/product' . ($queryString ? '?' . $queryString : ''), 301);
    }

    public function productsOrder(Request $request)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $attributes = $request->input('attributes');

        $check_user = BuyerUsers::$user;
        $product = Products::$product;

        if ($attributes) {
            $selected_attributes = is_string($attributes)
                ? json_decode($attributes, true)
                : $attributes;
            $product_attributes = json_decode($product->attributes ?? '{}', true);

            if (is_array($selected_attributes) && is_array($product_attributes)) {
                foreach ($selected_attributes as $key => $value) {
                    if (array_key_exists($key, $product_attributes)) {
                        $product_attributes[$key] = $value;
                    }
                }
                $product->attributes = json_encode($product_attributes, JSON_UNESCAPED_UNICODE);
            }
        }

        return view('Order.order_buy_user', [
            'product' => $product,
            'total_amount' => product_current_price($product) * $quantity,
            'products_count' => $quantity,
            'user' => $check_user,
        ]);
    }

    public function confirmOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = (int) $request->input('quantity');
        $productId = (int) $request->input('product_id');
        $attributes = $request->input('properties') ?? null;

        $check_user = BuyerUsers::$user;
        $product = Products::$product;

        $outcome = null;
        try {
            $outcome = DB::transaction(function () use ($productId, $quantity, $attributes, $check_user) {
                $productRow = DB::table('products')
                    ->where('id', $productId)
                    ->where('status', 1)
                    ->where('deleted_at', 0)
                    ->lockForUpdate()
                    ->first();
                if (!$productRow) {
                    return ['error' => response()->json([
                        'error' => 'product_not_found',
                        'message' => 'Товар не найден.',
                    ], 404)];
                }

                $available = max(0, (int) ($productRow->quantity ?? 0));
                if ($quantity > $available) {
                    $message = $available > 0
                        ? 'В наличии только ' . $available . ' шт. Уменьшите количество.'
                        : 'Этого товара нет в наличии.';

                    return ['error' => response()->json([
                        'error' => 'stock_exceeded',
                        'message' => $message,
                        'available' => $available,
                    ], 422)];
                }

                $decremented = DB::table('products')
                    ->where('id', $productId)
                    ->where('quantity', '>=', $quantity)
                    ->decrement('quantity', $quantity);

                if ($decremented !== 1) {
                    return ['error' => response()->json([
                        'error' => 'stock_exceeded',
                        'message' => 'Недостаточно товара на складе. Обновите страницу и попробуйте ещё раз.',
                    ], 409)];
                }

                $now = time();
                $shop = !empty($productRow->shop_id)
                    ? DB::table('user_shop')->where('id', (int) $productRow->shop_id)->first(['processing_days', 'delivery_days'])
                    : null;
                $processingDays = max(1, (int) ($productRow->processing_days ?: ($shop->processing_days ?? 2)));
                $deliveryDays = max(1, (int) ($shop->delivery_days ?? 7));
                $orderId = DB::table('orders')->insertGetId([
                    'user_id' => $check_user->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'status' => 0,
                    // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не сохраняем.
                    // 'delivery_fee' => $check_user->prise_delivery,
                    'delivery_fee' => 0,
                    'total_amount' => product_current_price($productRow) * $quantity,
                    'product_attributes' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'seller_status' => 0,
                    'seller_promised_ship_at' => $now + $processingDays * 86400,
                    'seller_promised_delivery_at' => $now + ($processingDays + $deliveryDays) * 86400,
                    'seller_status_updated_at' => $now,
                ]);

                try {
                    DB::table('order_status_history')->insert([
                        'order_id' => (int) $orderId,
                        'user_id' => (int) $check_user->id,
                        'status' => 0,
                        'changed_at' => $now,
                    ]);
                } catch (\Throwable $e) {
                }

                return ['ok' => true, 'order_id' => (int) $orderId];
            }, 3);
        } catch (\Throwable $e) {
            Log::error('confirmOrder failed: ' . $e->getMessage());
            return response()->json([
                'error' => 'order_failed',
                'message' => 'Не удалось оформить заказ. Попробуйте ещё раз.',
            ], 500);
        }

        if (isset($outcome['error'])) {
            return $outcome['error'];
        }

        try {
            OrderSendMassageLM::orderProduct($quantity, $attributes, (int) $outcome['order_id']);
        } catch (\Throwable $e) {
            Log::error('confirmOrder telegram failed: ' . $e->getMessage());
        }
        try {
            SellerWorkspaceEvents::orderCreated((int) $outcome['order_id']);
        } catch (\Throwable $e) {
            Log::warning('Seller order notification failed: ' . $e->getMessage());
        }

        //Log:
        //info('token:', [$check_user->prise_delivery]);

        return response()->json(['success' => 'ок']);
    }

    public function confirmOrderBasket(Request $request)
    {
        $check_user = BuyerUsers::$user;
        if (!$check_user || empty($check_user->id)) {
            return response()->json(['error' => 'auth_required'], 401);
        }
        $basket = Baskets::$bascet;
        $time = time();

        $basketId = is_object($basket)
            ? (int) ($basket->id ?? 0)
            : (int) (is_array($basket) ? ($basket['id'] ?? 0) : 0);

        if ($basketId <= 0) {
            return response()->json(['error' => 'no_products']);
        }

        $outcome = null;
        try {
            $outcome = DB::transaction(function () use ($basketId, $check_user, $time) {
                $cartItems = DB::table('cart_items')
                    ->where('basket_id', $basketId)
                    ->orderBy('product_id')
                    ->orderBy('id')
                    ->get();

                if ($cartItems->isEmpty()) {
                    return ['error' => response()->json(['error' => 'no_products'])];
                }

                $productIds = $cartItems
                    ->pluck('product_id')
                    ->map(static fn ($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                $products = DB::table('products')
                    ->whereIn('id', $productIds)
                    ->where('status', 1)
                    ->where('deleted_at', 0)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $needByProduct = [];
                foreach ($cartItems as $item) {
                    $pid = (int) $item->product_id;
                    $need = (int) $item->quantity;
                    $product = $products->get($pid);

                    if (!$product) {
                        return ['error' => response()->json([
                            'error' => 'product_not_found',
                            'message' => 'Один из товаров в корзине больше недоступен. Обновите корзину.',
                        ], 422)];
                    }

                    $available = max(0, (int) ($product->quantity ?? 0));
                    if ($need > $available) {
                        $message = $available > 0
                            ? 'Товар «' . $product->name . '»: в наличии ' . $available . ' шт., в корзине ' . $need . ' шт. Уменьшите количество.'
                            : 'Товара «' . $product->name . '» нет в наличии.';

                        return ['error' => response()->json([
                            'error' => 'stock_exceeded',
                            'message' => $message,
                            'product_id' => $pid,
                            'available' => $available,
                        ], 422)];
                    }

                    $needByProduct[$pid] = ($needByProduct[$pid] ?? 0) + $need;
                    if ($needByProduct[$pid] > $available) {
                        $message = 'Товар «' . $product->name . '»: в наличии ' . $available . ' шт. Уменьшите количество в корзине.';

                        return ['error' => response()->json([
                            'error' => 'stock_exceeded',
                            'message' => $message,
                            'product_id' => $pid,
                            'available' => $available,
                        ], 422)];
                    }
                }

                foreach ($needByProduct as $pid => $needQty) {
                    $decremented = DB::table('products')
                        ->where('id', $pid)
                        ->where('quantity', '>=', $needQty)
                        ->decrement('quantity', $needQty);

                    if ($decremented !== 1) {
                        throw new \RuntimeException('stock_changed');
                    }
                }

                $cart_items_insert = [];
                $createdOrderIds = [];
                $total_amount = 0;
                $quantity = 0;

                foreach ($cartItems as $item) {
                    $pid = (int) $item->product_id;
                    $itemQty = (int) $item->quantity;
                    $product = $products->get($pid);
                    $itemPrice = product_current_price($product);
                    $shop = !empty($product->shop_id)
                        ? DB::table('user_shop')->where('id', (int) $product->shop_id)->first(['processing_days', 'delivery_days'])
                        : null;
                    $processingDays = max(1, (int) ($product->processing_days ?: ($shop->processing_days ?? 2)));
                    $deliveryDays = max(1, (int) ($shop->delivery_days ?? 7));

                    $cart_items_insert[] = [
                        'orders_id' => $time,
                        'basket_id' => $basketId,
                        'product_id' => $pid,
                        'quantity' => $itemQty,
                        'product_attributes' => $item->product_attributes,
                        'created_at' => $time,
                    ];

                    $orderId = DB::table('orders')->insertGetId([
                        'user_id' => $check_user->id,
                        'product_id' => $pid,
                        'quantity' => $itemQty,
                        'status' => 0,
                        // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не сохраняем.
                        // 'delivery_fee' => $check_user->prise_delivery,
                        'delivery_fee' => 0,
                        'product_attributes' => $item->product_attributes,
                        'total_amount' => $itemQty * $itemPrice,
                        'created_at' => $time,
                        'seller_status' => 0,
                        'seller_promised_ship_at' => $time + $processingDays * 86400,
                        'seller_promised_delivery_at' => $time + ($processingDays + $deliveryDays) * 86400,
                        'seller_status_updated_at' => $time,
                    ]);
                    $createdOrderIds[] = (int) $orderId;

                    try {
                        DB::table('order_status_history')->insert([
                            'order_id' => (int) $orderId,
                            'user_id' => (int) $check_user->id,
                            'status' => 0,
                            'changed_at' => $time,
                        ]);
                    } catch (\Throwable $e) {
                    }

                    $quantity += $itemQty;
                    $total_amount += $itemQty * $itemPrice;
                }

                DB::table('cart_items_order')->insert($cart_items_insert);
                DB::table('cart_items')->where('basket_id', $basketId)->delete();

                return [
                    'ok' => true,
                    'quantity' => $quantity,
                    'total_amount' => $total_amount,
                    'order_ids' => $createdOrderIds,
                ];
            }, 3);
        } catch (\Throwable $e) {
            Log::error('confirmOrderBasket failed: ' . $e->getMessage());

            return response()->json([
                'error' => 'order_failed',
                'message' => 'Не удалось оформить заказ. Обновите корзину и попробуйте ещё раз.',
            ], 500);
        }

        if (isset($outcome['error'])) {
            return $outcome['error'];
        }

        try {
            OrderSendMassageLM::orderProductBasket(
                $outcome['quantity'],
                $outcome['total_amount'],
                $time,
                array_map('intval', $outcome['order_ids'] ?? [])
            );
        } catch (\Throwable $e) {
            Log::error('confirmOrderBasket telegram failed: ' . $e->getMessage());
        }
        foreach (($outcome['order_ids'] ?? []) as $orderId) {
            try {
                SellerWorkspaceEvents::orderCreated((int) $orderId);
            } catch (\Throwable $e) {
                Log::warning('Seller order notification failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => 'ок'
        ]);
    }
}

