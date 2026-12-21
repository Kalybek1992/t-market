<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class basketOrderProductsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $fingerprint = sha1($request->userAgent());
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        $basket = $userId > 0 ? BasketsLM::findUserBasket($userId, $fingerprint) : null;
        $products = $basket ? BasketsLM::getBasketProducts($basket->basket_id) : [];
        Baskets::$products = $products;

        return $next($request);
    }
}
