<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class addProductMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $product_name = $request->input('productName');
        $product_price = $request->input('productPrice');
        $product_quantity = $request->input('productQuantity');
        $product_rating = $request->input('productRating');
        $product_description = $request->input('productDescription');

        $category1 = $request->input('category1');
        $category2 = $request->input('category2');
        $images = $request->file('images');

        if (!$product_name ||
            !$product_price ||
            !$product_quantity ||
            !$product_rating ||
            !$category1 ||
            !$category2 ||
            !$images ||
            !$product_description
        )
        {
            return response()->json(['error' => 'not_enough_data'], 404);
        }

        if ($product_price < 1 || $product_quantity < 1 || $product_rating < 1) {
            return response()->json(['error' => 'incorrect_data'], 404);
        }

        return $next($request);
    }
}
