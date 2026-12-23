<?php

namespace App\Http\Middleware\Api;

use App\Project\Models\BuyerUsers;
use App\Project\Models\UserShop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiShop
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->attributes->get('api_user') ?? BuyerUsers::$user;

        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'message' => 'Требуется авторизация.',
            ], 401);
        }

        $shop = DB::table('user_shop')->where('user_id', (int) $user->id)->first();

        if (!$shop) {
            return response()->json([
                'message' => 'У аккаунта нет магазина. Управлять товарами может только владелец магазина.',
            ], 403);
        }

        UserShop::$user_shop = $shop;
        $request->attributes->set('api_shop', $shop);

        return $next($request);
    }
}
