<?php

namespace App\Http\Middleware;

use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = BuyerUsers::$user;
        if (!is_object($user) || (string) ($user->account_type ?? 'buyer') !== 'seller') {
            abort(403, 'Панель товаров доступна только продавцам.');
        }

        $shop = DB::table('user_shop')->where('user_id', (int) $user->id)->first();
        if (!$shop) {
            abort(403, 'Для аккаунта продавца не настроен магазин.');
        }

        $request->attributes->set('seller_user', $user);
        $request->attributes->set('seller_shop', $shop);

        return $next($request);
    }
}
