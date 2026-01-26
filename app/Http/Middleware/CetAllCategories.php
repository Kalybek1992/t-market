<?php

namespace App\Http\Middleware;

use App\Base\Core\Logger;
use App\Project\LogicPdoModel\ProductCategoriesLM;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CetAllCategories
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $product_categories = ProductCategoriesLM::getAllCategoriesJoin();

//        Log:
//        info('product_categories:', [$product_categories]);


        view()->share('categories', $product_categories);

        return $next($request);
    }
}
