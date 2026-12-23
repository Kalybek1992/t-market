<?php

namespace App\Http\Middleware\Api;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ResolveOwnedProduct
{
    public function handle(Request $request, Closure $next): Response
    {
        $shop = $request->attributes->get('api_shop');
        $productId = (int) $request->route('product');

        if (!is_object($shop) || !(int) ($shop->id ?? 0) || $productId <= 0) {
            return response()->json([
                'message' => 'Товар не найден.',
            ], 404);
        }

        $product = DB::table('products')
            ->where('id', $productId)
            ->where('shop_id', (int) $shop->id)
            ->where('deleted_at', 0)
            ->first();

        if (!$product) {
            return response()->json([
                'message' => 'Товар не найден.',
            ], 404);
        }

        $request->attributes->set('api_product', $product);

        return $next($request);
    }
}
