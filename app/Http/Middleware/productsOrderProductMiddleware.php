<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\ProductsLM;
use App\Project\Models\Products;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class productsOrderProductMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);

        $product_id = $request->input('product_id');


        $product = ProductsLM::getProductId($product_id);

        if (!$product){
            return response()->json(['error' => 'product_not_found'], 404);
        }

        Products::$product = $product;

        return $next($request);
    }
}
