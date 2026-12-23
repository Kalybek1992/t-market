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
    public function userBasket(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application
    {
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return redirect('/login');
        }

        return app(CabinetController::class)->renderCabinet($request, 'cart');
    }

    public function userBasketScroll(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'page' => 'required|integer'
        ]);

        $page = (int) $request->input('page', 1);
        $offset = $page * 8;
        $next_page_url = '/userBasketScroll/scroll?page=' . ($page + 1);

        $userId = (int) (BuyerUsers::$user->id ?? 0);
        $fingerprint = sha1((string) $request->userAgent());
        $basket = $userId > 0 ? BasketsLM::findUserBasket($userId, $fingerprint) : null;
        $products = $basket ? BasketsLM::getBasketProducts($basket->basket_id, $offset, 8) : [];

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
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['count' => 0]);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $basket = BasketsLM::findUserBasket($userId, $fingerprint);
        if (!$basket) {
            return response()->json(['count' => 0]);
        }

        $basketSum = BasketsLM::getSumProduct($basket->basket_id);
        $count = is_object($basketSum) ? (int) ($basketSum->quantity ?? 0) : 0;

        return response()->json(['count' => $count]);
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

        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'auth_required'], 401);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');
        $attributes = $request->input('attributes') ?? NULL;
        $basket = BasketsLM::getOrCreateUserBasket($userId, $fingerprint);

        //Log:
        //info('token:', [$attributes]);

        $productRow = DB::table('products')
            ->where('id', $product_id)
            ->where('status', 1)
            ->where('deleted_at', 0)
            ->first();
        if (!$productRow) {
            return response()->json([
                'error' => 'product_not_found',
                'message' => 'Товар не найден.',
            ], 404);
        }

        if (!$basket) {
            return response()->json(['error' => 'basket_create_failed'], 500);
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

        $basketSum = BasketsLM::getSumProduct($basket->basket_id);
        $totalQuantity = is_object($basketSum) ? (int) ($basketSum->quantity ?? 0) : 0;
        return response()->json(['quantity' => $totalQuantity]);
    }


    public function remove(Request $request): \Illuminate\Http\JsonResponse
    {
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'auth_required'], 401);
        }

        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $fingerprint = sha1((string) $request->userAgent());
        $product_id = $request->input('product_id');
        $basket = BasketsLM::findUserBasket($userId, $fingerprint);

        if (!$basket) {
            return response()->json(['error' => 'basket_not_found']);
        }

        $result_remove = CartItemsLM::removeBasketProduct($product_id, $basket->id);

        if (!$result_remove) {
            return response()->json(['success' => false]);
        }

        $basketSum = BasketsLM::getSumProduct($basket->basket_id);

        //Log:
        //info('token:', [$result_remove]);

        return response()->json([
            'success' => true,
            'quantity' => is_object($basketSum) ? (int) ($basketSum->quantity ?? 0) : 0,
        ]);
    }

    public function updateCountCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'auth_required'], 401);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $product_id = $request->input('product_id');
        $quantity = $request->input('quantity');
        $basket = BasketsLM::findUserBasket($userId, $fingerprint);

        if (!$basket) {
            return response()->json(['error' => 'basket_not_found'], 404);
        }

        //Log:
        //info('token:', [$product_id]);

        $productRow = DB::table('products')
            ->where('id', $product_id)
            ->where('status', 1)
            ->where('deleted_at', 0)
            ->first();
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
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'auth_required'], 401);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $basket = BasketsLM::findUserBasket($userId, $fingerprint);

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
