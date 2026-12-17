<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\FavoritesLM;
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

        $basket = BasketsLM::getSumProduct($fingerprint);
        $quantity = $basket->quantity ?? 0;

        $cartProductIds = [];
        try {
            $cartProductIds = DB::table('cart_items')
                ->join('baskets', 'baskets.id', '=', 'cart_items.basket_id')
                ->where('baskets.basket_id', $fingerprint)
                ->pluck('cart_items.product_id')
                ->map(static fn ($id) => (int) $id)
                ->all();
        } catch (\Throwable $e) {
            $cartProductIds = [];
        }

        //Log:
        //info('product_categories:', [$fingerprint]);

        view()->share('basket_quantity', $quantity);
        view()->share('favorites_count', FavoritesLM::count($fingerprint));
        view()->share('favorite_ids', FavoritesLM::getProductIds($fingerprint));
        view()->share('cart_product_ids', $cartProductIds);

        return $next($request);
    }
}
