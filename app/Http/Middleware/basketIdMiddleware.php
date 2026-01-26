<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use App\Project\Models\Baskets;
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


        Baskets::$bascet = BasketsLM::getBasketId($fingerprint);

        return $next($request);
    }
}
