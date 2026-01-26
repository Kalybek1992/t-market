<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\CartItemsOrdersLM;
use App\Project\Models\Baskets;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class basketOrderProductsAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $request->validate([
            'order_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        $order_id = $request->input('order_id');
        $products = CartItemsOrdersLM::getBasketProducts($order_id);


        if (!$products) {
            return response()->json(['error' => 'basket_id is null']);
        }

        view()->share('order_id', $order_id);

        Baskets::$products = $products;


        return $next($request);
    }
}
