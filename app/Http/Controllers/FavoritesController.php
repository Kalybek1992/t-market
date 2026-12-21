<?php

namespace App\Http\Controllers;

use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\FavoritesLM;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function index(Request $request)
    {
        if (BuyerUsers::$user) {
            return app(CabinetController::class)->renderCabinet($request, 'favorites');
        }

        $fingerprint = sha1((string) $request->userAgent());
        $products = FavoritesLM::getFavorites($fingerprint, 100);

        return view('Favorites.favorites', [
            'products' => $products,
            'favorites_count' => count($products),
        ]);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $productId = (int) $request->input('product_id');

        $build = Products::newQueryBuilder()
            ->select(['id'])
            ->where(['id = ?' => $productId])
            ->limit(1);
        $product = PdoConnector::execute($build)[0] ?? null;

        if (!$product) {
            return response()->json(['error' => 'product_not_found'], 404);
        }

        $fingerprint = sha1((string) $request->userAgent());
        $userId = BuyerUsers::$user->id ?? null;

        $result = FavoritesLM::toggle($fingerprint, $productId, $userId);

        return response()->json($result);
    }
}
