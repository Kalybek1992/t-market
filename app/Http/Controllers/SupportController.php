<?php

namespace App\Http\Controllers;


use App\Project\LogicManagerTg\SupportMassageLM;
use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    public function buildSupportData(Request $request, $user = null): array
    {
        $user = $user ?? BuyerUsers::$user;
        $userPhone = null;

        if ($user) {
            $phone = $user->phone ?? null;
            if (is_string($phone) && trim($phone) !== '') {
                $userPhone = trim($phone);
            }
        }

        return [
            'user_phone' => $userPhone,
            'supportContext' => $this->resolveSupportContext($request, $user),
        ];
    }

    public function support(Request $request)
    {
        if (BuyerUsers::$user) {
            return app(CabinetController::class)->renderCabinet($request, 'support');
        }

        return view('Support.support', $this->buildSupportData($request));
    }

    public function supportMessage(Request $request)
    {
        $phone = $request->input('phone');
        $message = $request->input('message');
        $context = $this->resolveSupportContext($request, BuyerUsers::$user);

        $telegramContext = [];
        if (!empty($context['product'])) {
            $product = $context['product'];
            $telegramContext['product_id'] = $product->id;
            $telegramContext['product_name'] = $product->name;
        }
        if (!empty($context['order'])) {
            $order = $context['order'];
            $telegramContext['order_id'] = $order->id;
            $telegramContext['order_label'] = $order->id;
            $telegramContext['order_is_cart'] = $order->is_cart;
            $telegramContext['order_date_label'] = $order->date_label;
            $telegramContext['order_items_count'] = $order->items_count;
            $telegramContext['order_quantity'] = $order->quantity;
            $telegramContext['order_total'] = $order->total;

            $itemNames = [];
            foreach ($order->items as $item) {
                $name = trim((string) ($item->name ?? ''));
                if ($name === '') {
                    continue;
                }
                $itemNames[] = $name . ' × ' . (int) ($item->quantity ?? 1);
            }
            if ($itemNames) {
                $telegramContext['order_items_text'] = mb_substr(implode(', ', $itemNames), 0, 500);
            }
        }

        SupportMassageLM::supportMassage($phone, $message, $telegramContext);

        return response()->json(['success' => 'ok']);
    }

    /**
     * Разбирает контекст вопроса: товар из корзины/заказа и заказ текущего пользователя.
     * Заказ ищется только среди заказов текущего пользователя.
     */
    private function resolveSupportContext(Request $request, $user): array
    {
        $productId = max(0, (int) $request->input('product_id', 0));
        $orderId = max(0, (int) $request->input('order_id', 0));
        $userId = (int) ($user->id ?? 0);

        $product = null;
        $order = null;
        $orderItems = [];

        if ($orderId > 0 && $userId > 0) {
            try {
                $orderRow = DB::table('orders')
                    ->where('id', $orderId)
                    ->where('user_id', $userId)
                    ->first();

                if (!$orderRow) {
                    $orderRow = DB::table('orders')
                        ->where('created_at', $orderId)
                        ->where('user_id', $userId)
                        ->first();
                }

                if ($orderRow) {
                    $isCart = DB::table('cart_items_order')
                        ->where('orders_id', $orderRow->created_at)
                        ->exists();

                    $query = DB::table('orders as o')
                        ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
                        ->where('o.user_id', $userId)
                        ->orderBy('o.id');

                    if ($isCart) {
                        $query->where('o.created_at', $orderRow->created_at);
                    } else {
                        $query->where('o.id', $orderRow->id);
                    }

                    $rows = $query->get([
                        'o.id as id',
                        'o.product_id as product_id',
                        'o.quantity as quantity',
                        'o.total_amount as total_amount',
                        'o.created_at as created_at',
                        'p.name as product_name',
                    ]);

                    $items = [];
                    $total = 0.0;
                    $quantity = 0;
                    foreach ($rows as $row) {
                        $rowTotal = (float) ($row->total_amount ?? 0);
                        $rowQuantity = (int) ($row->quantity ?? 1);
                        $items[] = (object) [
                            'name' => trim((string) ($row->product_name ?? '')) ?: ('Товар #' . (int) ($row->product_id ?? 0)),
                            'quantity' => $rowQuantity,
                            'total' => $rowTotal,
                            'product_id' => (int) ($row->product_id ?? 0),
                        ];
                        $total += $rowTotal;
                        $quantity += $rowQuantity;
                    }

                    if ($items) {
                        $orderItems = $items;
                        $order = (object) [
                            'id' => (int) $orderRow->id,
                            'is_cart' => (bool) $isCart,
                            'date_ts' => (int) ($orderRow->created_at ?? 0),
                            'date_label' => function_exists('format_order_datetime')
                                ? format_order_datetime((int) ($orderRow->created_at ?? 0))
                                : date('d.m.Y, H:i', (int) ($orderRow->created_at ?? 0)),
                            'items_count' => count($items),
                            'quantity' => $quantity,
                            'total' => $total,
                            'items' => $items,
                        ];

                        if ($productId <= 0 && count($items) === 1 && !empty($items[0]->product_id)) {
                            $productId = (int) $items[0]->product_id;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $order = null;
            }
        }

        if ($productId > 0) {
            try {
                $productRow = DB::table('products as p')
                    ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
                    ->where('p.id', $productId)
                    ->first([
                        'p.id as id',
                        'p.name as name',
                        'p.slug as slug',
                        'p.price as price',
                        'pi.image_urls as image_urls',
                    ]);

                if ($productRow) {
                    $product = (object) [
                        'id' => (int) $productRow->id,
                        'name' => (string) $productRow->name,
                        'slug' => $productRow->slug,
                        'price' => (float) $productRow->price,
                        'image_urls' => $productRow->image_urls,
                    ];
                }
            } catch (\Throwable $e) {
                $product = null;
            }
        }

        $prefill = '';
        if ($product && $order) {
            $prefill = 'Здравствуйте! У меня вопрос по товару «' . $product->name . '» из заказа № ' . $order->id . ': ';
        } elseif ($product) {
            $prefill = 'Здравствуйте! У меня вопрос по товару «' . $product->name . '»: ';
        } elseif ($order) {
            $prefill = 'Здравствуйте! У меня вопрос по заказу № ' . $order->id . ': ';
        }
        if (mb_strlen($prefill) > 250) {
            $prefill = mb_substr($prefill, 0, 250);
        }

        return [
            'product' => $product,
            'order' => $order,
            'prefill' => $prefill,
        ];
    }
}
