<?php

namespace App\Http\Controllers;

use App\Base\HttpRequests\TgBot;
use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\LogicPdoModel\CartItemsLM;
use App\Project\LogicPdoModel\CartItemsOrdersLM;
use App\Project\LogicPdoModel\ProductsLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Users;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BasketController extends Controller
{
    public function userBasket(Request $request): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application
    {
        if (BuyerUsers::$user) {
            return app(CabinetController::class)->renderCabinet($request, 'cart');
        }

        $products = Baskets::$products;
        $user = BuyerUsers::$user;
        $total_amount = 0;
        $products_count = 0;

        foreach ($products as $product) {
            $total_amount = $total_amount + ($product->price * $product->quantity);
            $products_count = $products_count + $product->quantity;
        }

        //Log:
        //info('token:', [$products]);

        return view('Basket.basket_user', [
            'products' => $products,
            'total_amount' => $total_amount,
            'products_count' => $products_count,
            'user' => $user,
        ]);
    }

    public function userBasketScroll(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'page' => 'required|integer'
        ]);
        $basket_id = sha1($request->userAgent());;


        $page = $request->input('page', 1);
        $next_page_url = '/userBasketScroll/scroll?page=' . ($page + 1);
        $offset = $page * 8;

        $products = BasketsLM::getBasketProducts($basket_id, $offset);
        $total_amount = 0;
        $products_count = 0;

        foreach ($products as $product) {
            $total_amount = $total_amount + ($product->price * $product->quantity);
            $products_count = $products_count + $product->quantity;
        }

        //Log:
        //info('token:', [$products]);

        return response()->json([
            'html' => view('Basket.basket_user_scroll',
                [
                    'products' => $products
                ]
            )->render(),
            'nextPageUrl' => $next_page_url,
        ]);
    }

    /**
     * @throws \Exception
     */
    public function getCartCount(Request $request): \Illuminate\Http\JsonResponse
    {
        $basket_id = sha1($request->userAgent());;
        $basket = BasketsLM::getSumProduct($basket_id);

        if ($basket->quantity) {
            return response()->json(['count' => $basket->quantity]);
        }

        return response()->json(['count' => 0]);
    }

    /**
     * @throws \Exception
     */
    public function addCart(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'attributes' => 'sometimes|required|json',
        ]);

        $basket_id = sha1($request->userAgent());
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');
        $attributes = $request->input('attributes') ?? NULL;
        $basket = BasketsLM::getBasketId($basket_id);

        //Log:
        //info('token:', [$attributes]);

        $productRow = DB::table('products')->where('id', $product_id)->first();
        if (!$productRow) {
            return response()->json([
                'error' => 'product_not_found',
                'message' => 'Товар не найден.',
            ], 404);
        }

        if (!$basket) {
            BasketsLM::setNowBasket([
                'basket_id' => $basket_id,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            $basket = BasketsLM::getBasketId($basket_id);
        }

        $product = CartItemsLM::getProductId($basket->id, $product_id);
        $available = max(0, (int) ($productRow->quantity ?? 0));
        $existingQty = $product ? (int) $product->quantity : 0;
        $requestedTotal = $existingQty + (int) $quantity;

        if ($requestedTotal > $available) {
            $message = $available > 0
                ? 'В наличии только ' . $available . ' шт.' . ($existingQty > 0 ? ' (в корзине уже ' . $existingQty . ' шт.)' : '')
                : 'Этого товара нет в наличии.';

            return response()->json([
                'error' => 'stock_exceeded',
                'message' => $message,
                'available' => $available,
                'in_cart' => $existingQty,
            ], 422);
        }

        if (!$product) {
            CartItemsLM::setProductCart([
                'basket_id' => $basket->id,
                'product_id' => $product_id,
                'quantity' => $quantity,
                'product_attributes' => $attributes,
                'created_at' => time()
            ]);
        }else{
            CartItemsLM::updateProductId(
                $basket->id,
                $product_id,
                ['quantity' => (int) $quantity + (int) $product->quantity]
            );
        }

        $basket = BasketsLM::getSumProduct($basket_id);
        return response()->json(['quantity' => $basket->quantity]);
    }


    public function remove(Request $request): \Illuminate\Http\JsonResponse
    {
        $basket_id = sha1($request->userAgent());;

        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $product_id = $request->input('product_id');
        $basket = BasketsLM::getBasketId($basket_id);


        if (!$basket_id || !$basket) {
            return response()->json(['error' => 'basket_id is null']);
        }

        $result_remove = CartItemsLM::removeBasketProduct($product_id, $basket->id);

        if (!$result_remove) {
            return response()->json(['success' => false]);
        }

        $basketSum = BasketsLM::getSumProduct($basket_id);

        //Log:
        //info('token:', [$result_remove]);

        return response()->json([
            'success' => true,
            'quantity' => (int) ($basketSum->quantity ?? 0),
        ]);
    }

    public function updateCountCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $basket_id = sha1($request->userAgent());
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');
        $basket = BasketsLM::getBasketId($basket_id);

        if (!$basket) {
            return response()->json(['error' => 'basket_not_found'], 404);
        }

        //Log:
        //info('token:', [$product_id]);

        $productRow = DB::table('products')->where('id', $product_id)->first();
        if (!$productRow) {
            return response()->json([
                'error' => 'product_not_found',
                'message' => 'Товар не найден.',
            ], 404);
        }

        $available = max(0, (int) ($productRow->quantity ?? 0));
        if ((int) $quantity > $available) {
            $message = $available > 0
                ? 'В наличии только ' . $available . ' шт.'
                : 'Этого товара нет в наличии.';

            return response()->json([
                'error' => 'stock_exceeded',
                'message' => $message,
                'available' => $available,
            ], 422);
        }

        CartItemsLM::updateProductId(
            $basket->id,
            $product_id,
            ['quantity' => (int) $quantity]
        );


        return response()->json(['quantity' => 'true']);
    }

    public function clearCart(Request $request): \Illuminate\Http\JsonResponse
    {
        $basket_id = sha1($request->userAgent());
        $basket = BasketsLM::getBasketId($basket_id);

        if ($basket) {
            CartItemsLM::clearBasket($basket->id);
        }

        return response()->json(['success' => true, 'quantity' => 0]);
    }

    public function usersBasketOrders(Request $request)
    {
        $products = Baskets::$products;
        $user = BuyerUsers::$user;
        $total_amount = 0;
        $products_count = 0;

        foreach ($products as $product) {
            $total_amount = $total_amount + ($product->price * $product->quantity);
            $products_count = $products_count + $product->quantity;
        }

        //Log:
        //info('token:', [$products]);

        return view('Basket.basket_user_order_admin', [
            'products' => $products,
            'total_amount' => $total_amount,
            'products_count' => $products_count,
            'user' => $user,
        ]);
    }

    public function usersBasketOrdersScroll(Request $request)
    {
        $request->validate([
            'page' => 'required|integer',
            'order_id' => 'required|integer',
        ]);

        $page = $request->input('page', 1);
        $order_id = $request->input('order_id', 1);
        $next_page_url = '/userBasketScroll/scroll?page=' . ($page + 1);
        $offset = $page * 8;

        $products = CartItemsOrdersLM::getBasketProducts($order_id, $offset);

        //Log:
        //info('token:', [$offset]);

        return response()->json([
            'html' => view('Basket.basket_users_admin_scroll',
                [
                    'products' => $products
                ]
            )->render(),
            'nextPageUrl' => $next_page_url,
        ]);
    }

}
