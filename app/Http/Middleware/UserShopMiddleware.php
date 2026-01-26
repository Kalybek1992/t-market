<?php

namespace App\Http\Middleware;

use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Project\LogicPdoModel\UserShopLM;
use App\Project\Models\UserShop;

class UserShopMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        UserShop::$user_shop = UserShopLM::getUserShop(BuyerUsers::$user->id);

        if (!UserShop::$user_shop) {
            return response()->json(['error' => 'not_found_user_shop'], 404);
        }

        return $next($request);
    }
}
