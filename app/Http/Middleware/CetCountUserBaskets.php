<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\FavoritesLM;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CetCountUserBaskets
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @throws \Exception
     */
    public function handle(Request $request, Closure $next): Response
    {
        $fingerprint = sha1($request->userAgent());
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        $basket = $userId > 0 ? BasketsLM::findUserBasket($userId, $fingerprint) : null;
        $basketKey = $basket->basket_id ?? null;

        $quantity = 0;
        $cartProductIds = [];
        if ($basketKey) {
            $basketSum = BasketsLM::getSumProduct($basketKey);
            $quantity = is_object($basketSum) ? (int) ($basketSum->quantity ?? 0) : 0;

            try {
                $cartProductIds = DB::table('cart_items')
                    ->join('baskets', 'baskets.id', '=', 'cart_items.basket_id')
                    ->where('baskets.basket_id', $basketKey)
                    ->pluck('cart_items.product_id')
                    ->map(static fn ($id) => (int) $id)
                    ->all();
            } catch (\Throwable $e) {
                $cartProductIds = [];
            }
        }

        //Log:
        //info('product_categories:', [$fingerprint]);

        $favoriteUserId = (int) (BuyerUsers::$user->id ?? 0);

        view()->share('basket_quantity', $quantity);
        view()->share('favorites_count', FavoritesLM::count($favoriteUserId));
        view()->share('favorite_ids', FavoritesLM::getProductIds($favoriteUserId));
        view()->share('cart_product_ids', $cartProductIds);

        return $next($request);
    }
}
