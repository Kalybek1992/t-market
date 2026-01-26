<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BasketsLM;
use Closure;
use Illuminate\Http\Request;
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

        //Log:
        //info('product_categories:', [$fingerprint]);

        view()->share('basket_quantity', $quantity);

        return $next($request);
    }
}
