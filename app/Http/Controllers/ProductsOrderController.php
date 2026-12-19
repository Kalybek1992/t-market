<?php

namespace App\Http\Controllers;

use App\Project\LogicManagerTg\OrderSendMassageLM;
use App\Project\LogicPdoModel\CartItemsLM;
use App\Project\LogicPdoModel\CartItemsOrdersLM;
use App\Project\LogicPdoModel\OrdersLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use Illuminate\Http\Request;


class ProductsOrderController extends Controller
{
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
            'total_amount' => $product->price * $quantity,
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
        $attributes = $request->input('properties') ?? null;

        $check_user = BuyerUsers::$user;
        $product = Products::$product;

        OrdersLM::setProductOrder([
            'user_id' => $check_user->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'status' => 0,
            // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не сохраняем.
            // 'delivery_fee' => $check_user->prise_delivery,
            'delivery_fee' => 0,
            'total_amount' => $product->price * $quantity,
            'product_attributes' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
            'created_at' => time()
        ]);

        OrderSendMassageLM::orderProduct($quantity, $attributes);

        //Log:
        //info('token:', [$check_user->prise_delivery]);

        return response()->json(['success' => 'ок']);
    }

    public function confirmOrderBasket(Request $request)
    {
        $check_user = BuyerUsers::$user;
        $basket = Baskets::$bascet;
        $cart_items_insert = [];
        $cart_orders_insert = [];
        $time = time();
        $total_amount = 0;
        $orders = CartItemsLM::getProducts($basket->id);
        $quantity = 0;

        if (!$orders){
            return response()->json(['error' => 'no_products']);
        }

        foreach ($orders as $order) {
            $cart_items_insert[] = [
                'orders_id' => $time,
                'basket_id' => $basket->id,
                'product_id' => $order->product_id,
                'quantity' => $order->quantity,
                'product_attributes' => $order->product_attributes,
                'created_at' => time(),
            ];

            $quantity += $order->quantity;
            $total_amount += $order->quantity * $order->price;
        }


        foreach ($orders as $order) {
            $cart_orders_insert[] = [
                'user_id' => $check_user->id,
                'product_id' => $order->product_id,
                'quantity' => $order->quantity,
                'status'  => 0,
                // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не сохраняем.
                // 'delivery_fee' => $check_user->prise_delivery,
                'delivery_fee' => 0,
                'product_attributes' => $order->product_attributes,
                'total_amount' => $order->quantity * $order->price,
                'created_at' => time(),
            ];
        }

        CartItemsOrdersLM::setProductCart($cart_items_insert);
        OrdersLM::setProductOrder($cart_orders_insert);
        CartItemsLM::clearBasket($basket->id);


        OrderSendMassageLM::orderProductBasket(
            $quantity,
            $total_amount,
            $time
        );



        return response()->json([
            'success' => 'ок'
        ]);
    }
}

