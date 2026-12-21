<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class basketIdMiddleware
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

        Baskets::$bascet = $userId > 0 ? BasketsLM::findUserBasket($userId, $fingerprint) : null;

        return $next($request);
    }
}
