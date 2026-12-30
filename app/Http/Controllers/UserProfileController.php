<?php

namespace App\Http\Controllers;


use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use App\Project\Services\SellerWorkspaceEvents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserProfileController extends Controller
{
    public function userProfile(Request $request)
    {
        return app(CabinetController::class)->renderCabinet($request, 'settings');
    }

    public function orders(Request $request)
    {
        return app(CabinetController::class)->renderCabinet($request, 'orders');
    }

    public function updateUserData(Request $request)
    {
        $request->validate([
            'action' => 'required|string|in:name,phone,address',
            'newData' => 'required|string|max:255',
        ]);

        $action = $request->input('action');
        $new_data = trim((string) $request->input('newData'));

        if ($action === 'name') {
            if (mb_strlen($new_data) < 2) {
                return response()->json([
                    'error' => 'invalid_name',
                    'message' => 'Имя должно содержать минимум 2 символа.',
                ], 422);
            }
            if (mb_strlen($new_data) > 120) {
                return response()->json([
                    'error' => 'invalid_name',
                    'message' => 'Имя не должно превышать 120 символов.',
                ], 422);
            }
        }

        if ($action === 'address') {
            if (mb_strlen($new_data) < 5) {
                return response()->json([
                    'error' => 'invalid_address',
                    'message' => 'Укажите улицу, дом и квартиру.',
                ], 422);
            }
        }

        if ($action === 'phone') {
            $new_data = BuyerUsersLM::normalizePhone($new_data);
            if (strlen($new_data) < 9) {
                return response()->json(['error' => 'incorrect_phone'], 422);
            }
            $duplicate = BuyerUsersLM::getDuplicateUsers($new_data);
            if ($duplicate && $duplicate->phone == $new_data && BuyerUsers::$user->phone != $new_data) {
                return response()->json(['error' => 'this_phone_is_already_registered']);
            }
        }

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            $action => $new_data,
        ]);

        return response()->json(['success' => 'ок']);
    }

    public function updatePassword(Request $request)
    {
        $user = BuyerUsers::$user ?? null;
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите в аккаунт, чтобы изменить пароль.',
            ], 401);
        }

        $data = $request->validate([
            'current_password' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'max:100'],
        ], [
            'current_password.required' => 'Введите текущий пароль.',
            'password.required' => 'Придумайте новый пароль.',
            'password.min' => 'Новый пароль должен содержать минимум 6 символов.',
            'password.max' => 'Новый пароль не должен превышать 100 символов.',
            'password.confirmed' => 'Новый пароль и подтверждение не совпадают.',
            'password_confirmation.required' => 'Повторите новый пароль.',
        ]);

        $row = DB::table('buyer_users')
            ->where('id', (int) $user->id)
            ->first(['id', 'phone', 'password']);

        if (!$row || !is_string($row->password) || $row->password === '') {
            return response()->json([
                'error' => 'user_not_found',
                'message' => 'Не удалось найти аккаунт. Войдите ещё раз.',
            ], 404);
        }

        $current = (string) $data['current_password'];
        $new = (string) $data['password'];
        $stored = (string) $row->password;
        $info = password_get_info($stored);
        $isHashed = ($info['algoName'] ?? 'unknown') !== 'unknown';
        $validCurrent = $isHashed ? password_verify($current, $stored) : hash_equals($stored, $current);

        if (!$validCurrent) {
            return response()->json([
                'error' => 'invalid_current_password',
                'message' => 'Текущий пароль указан неверно.',
                'errors' => ['current_password' => ['Текущий пароль указан неверно.']],
            ], 422);
        }

        if (hash_equals($current, $new)) {
            return response()->json([
                'error' => 'same_password',
                'message' => 'Новый пароль должен отличаться от текущего.',
                'errors' => ['password' => ['Новый пароль должен отличаться от текущего.']],
            ], 422);
        }

        DB::table('buyer_users')
            ->where('id', (int) $row->id)
            ->update(['password' => password_hash($new, PASSWORD_DEFAULT)]);

        try {
            DB::table('password_reset_codes')->where('phone', (string) $row->phone)->delete();
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => 'Пароль изменён.',
        ]);
    }

    public function updateUserRegions(Request $request)
    {
        $request->validate([
            'region_id' => 'required|integer|min:1',
            'district_id' => 'required|integer|min:1',
        ]);

        $region_id = (int) $request->input('region_id');
        $district_id = (int) $request->input('district_id');

        $regionExists = DB::table('regions')
            ->where('id', $region_id)
            ->where('status', 1)
            ->exists();
        $districtExists = DB::table('districts')
            ->where('id', $district_id)
            ->where('region_id', $region_id)
            ->where('status', 1)
            ->exists();

        if (!$regionExists || !$districtExists) {
            return response()->json([
                'error' => 'invalid_region_district',
                'message' => 'Выберите область и район из списка.',
            ], 422);
        }

        // TODO: расчёт стоимости доставки по районам/городам (prise_delivery) остаётся отключённым.
        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            'region_id' => $region_id,
            'district_id' => $district_id,
        ]);

        return response()->json(['success' => 'ок']);
    }

    public function cancelOrder(Request $request)
    {
        $user = BuyerUsers::$user ?? null;
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите в аккаунт, чтобы отменить заказ.',
            ], 401);
        }

        $data = $request->validate([
            'order_id' => ['required', 'integer', 'min:1'],
        ], [
            'order_id.required' => 'Не удалось определить заказ.',
            'order_id.integer' => 'Не удалось определить заказ.',
            'order_id.min' => 'Не удалось определить заказ.',
        ]);

        $userId = (int) $user->id;
        $orderId = (int) $data['order_id'];

        try {
            $outcome = DB::transaction(function () use ($userId, $orderId) {
                $order = DB::table('orders')
                    ->where('id', $orderId)
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return ['error' => response()->json([
                        'error' => 'order_not_found',
                        'message' => 'Заказ не найден.',
                    ], 404)];
                }

                $rows = $this->orderRowsForUser($userId, $order, true);
                if (!$rows) {
                    return ['error' => response()->json([
                        'error' => 'order_not_found',
                        'message' => 'Заказ не найден.',
                    ], 404)];
                }

                $statuses = array_map(static fn ($row) => (int) ($row->status ?? 0), $rows);
                if (in_array(6, $statuses, true)) {
                    return ['error' => response()->json([
                        'error' => 'already_cancelled',
                        'message' => 'Этот заказ уже отменён.',
                    ], 409)];
                }

                if (array_filter($statuses, static fn ($status) => $status > 1 || $status < 0)) {
                    return ['error' => response()->json([
                        'error' => 'order_cannot_be_cancelled',
                        'message' => 'Заказ уже передан в доставку и не может быть отменён. Напишите в поддержку.',
                    ], 422)];
                }

                $now = time();
                $cancelledOrderIds = [];
                foreach ($rows as $row) {
                    DB::table('orders')
                        ->where('id', (int) $row->id)
                        ->update([
                            'status' => 6,
                            'seller_status' => 6,
                            'seller_status_updated_at' => $now,
                        ]);
                    $cancelledOrderIds[] = (int) $row->id;

                    // Возвращаем товар на склад.
                    DB::table('products')
                        ->where('id', (int) $row->product_id)
                        ->increment('quantity', max(1, (int) ($row->quantity ?? 1)));

                    try {
                        DB::table('order_status_history')->insert([
                            'order_id' => (int) $row->id,
                            'user_id' => $userId,
                            'status' => 6,
                            'changed_at' => $now,
                        ]);
                    } catch (\Throwable $e) {
                    }
                }

                return ['ok' => true, 'order_ids' => $cancelledOrderIds];
            }, 3);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'order_cancel_failed',
                'message' => 'Не удалось отменить заказ. Попробуйте ещё раз.',
            ], 500);
        }

        if (isset($outcome['error'])) {
            return $outcome['error'];
        }

        foreach (($outcome['order_ids'] ?? []) as $cancelledOrderId) {
            try {
                SellerWorkspaceEvents::statusChanged((int) $cancelledOrderId, 6);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Seller cancellation notification failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'ok' => true,
            'status' => 6,
            'message' => 'Заказ отменён.',
        ]);
    }

    public function repeatOrder(Request $request)
    {
        $user = BuyerUsers::$user ?? null;
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите в аккаунт, чтобы повторить заказ.',
            ], 401);
        }

        $data = $request->validate([
            'order_id' => ['required', 'integer', 'min:1'],
        ], [
            'order_id.required' => 'Не удалось определить заказ.',
            'order_id.integer' => 'Не удалось определить заказ.',
            'order_id.min' => 'Не удалось определить заказ.',
        ]);

        $userId = (int) $user->id;
        $orderId = (int) $data['order_id'];

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('user_id', $userId)
            ->first();

        if (!$order) {
            return response()->json([
                'error' => 'order_not_found',
                'message' => 'Заказ не найден.',
            ], 404);
        }

        $rows = $this->orderRowsForUser($userId, $order, false);
        if (!$rows) {
            return response()->json([
                'error' => 'order_not_found',
                'message' => 'Заказ не найден.',
            ], 404);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $basket = BasketsLM::getOrCreateUserBasket($userId, $fingerprint);
        if (!$basket || !(int) ($basket->id ?? 0)) {
            return response()->json([
                'error' => 'basket_failed',
                'message' => 'Не удалось открыть корзину. Попробуйте ещё раз.',
            ], 500);
        }

        $basketId = (int) $basket->id;

        try {
            $outcome = DB::transaction(function () use ($rows, $basketId) {
                $productIds = array_values(array_unique(array_map(
                    static fn ($row) => (int) $row->product_id,
                    $rows
                )));

                $products = DB::table('products')
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $existingRows = DB::table('cart_items')
                    ->where('basket_id', $basketId)
                    ->lockForUpdate()
                    ->get();

                $existingByProduct = [];
                foreach ($existingRows as $existing) {
                    $existingByProduct[(int) $existing->product_id] = $existing;
                }

                $addedPositions = 0;
                $addedQuantity = 0;
                $skipped = [];
                $partial = [];
                $now = time();

                foreach ($rows as $row) {
                    $productId = (int) $row->product_id;
                    $requested = max(1, (int) ($row->quantity ?? 1));
                    $product = $products->get($productId);

                    if (!$product) {
                        $skipped[] = [
                            'product_id' => $productId,
                            'name' => 'Товар #' . $productId,
                            'reason' => 'unavailable',
                        ];
                        continue;
                    }

                    $name = (string) ($product->name ?? ('Товар #' . $productId));
                    $available = max(0, (int) ($product->quantity ?? 0));
                    $existing = $existingByProduct[$productId] ?? null;
                    $existingQty = $existing ? max(0, (int) ($existing->quantity ?? 0)) : 0;
                    $canAdd = min($requested, max(0, $available - $existingQty));

                    if ($canAdd <= 0) {
                        $skipped[] = [
                            'product_id' => $productId,
                            'name' => $name,
                            'reason' => $available <= 0 ? 'out_of_stock' : 'stock_limit',
                            'available' => $available,
                            'in_cart' => $existingQty,
                        ];
                        continue;
                    }

                    if ($existing) {
                        DB::table('cart_items')
                            ->where('id', (int) $existing->id)
                            ->update(['quantity' => $existingQty + $canAdd]);
                        $existing->quantity = $existingQty + $canAdd;
                    } else {
                        $newId = DB::table('cart_items')->insertGetId([
                            'basket_id' => $basketId,
                            'product_id' => $productId,
                            'quantity' => $canAdd,
                            'product_attributes' => $row->product_attributes ?? null,
                            'created_at' => $now,
                        ]);
                        $existingByProduct[$productId] = (object) [
                            'id' => $newId,
                            'product_id' => $productId,
                            'quantity' => $canAdd,
                        ];
                    }

                    $addedPositions++;
                    $addedQuantity += $canAdd;
                    if ($canAdd < $requested) {
                        $partial[] = [
                            'product_id' => $productId,
                            'name' => $name,
                            'requested' => $requested,
                            'added' => $canAdd,
                            'available' => $available,
                        ];
                    }
                }

                $cartQuantity = (int) DB::table('cart_items')
                    ->where('basket_id', $basketId)
                    ->sum('quantity');

                return [
                    'ok' => true,
                    'added_positions' => $addedPositions,
                    'added_quantity' => $addedQuantity,
                    'cart_quantity' => $cartQuantity,
                    'skipped' => $skipped,
                    'partial' => $partial,
                    'cart_url' => url('/cart'),
                ];
            }, 3);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'order_repeat_failed',
                'message' => 'Не удалось повторить заказ. Попробуйте ещё раз.',
            ], 500);
        }

        return response()->json($outcome);
    }

    /**
     * Возвращает строки orders, относящиеся к заказу (для заказа из корзины — все позиции группы).
     */
    private function orderRowsForUser(int $userId, object $order, bool $lock = false): array
    {
        $createdAt = (int) ($order->created_at ?? 0);
        $cartProductIds = DB::table('cart_items_order')
            ->where('orders_id', $createdAt)
            ->pluck('product_id')
            ->map(static fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $isCartOrder = in_array((int) ($order->product_id ?? 0), $cartProductIds, true);

        $query = DB::table('orders')->where('user_id', $userId);
        if ($isCartOrder) {
            $query->where('created_at', $createdAt)->whereIn('product_id', $cartProductIds);
        } else {
            $query->where('id', (int) $order->id);
        }

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->orderBy('id')->get()->all();
    }
}
