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
        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return redirect('/login');
        }

        return app(CabinetController::class)->renderCabinet($request, 'favorites');
    }

    public function scroll(Request $request)
    {
        $request->validate([
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
        ]);

        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['html' => '', 'hasMore' => false, 'nextPageUrl' => null], 401);
        }

        $offset = max(0, (int) $request->input('offset', 0));
        $limit = max(1, min(40, (int) $request->input('limit', 24)));

        $favorites = FavoritesLM::getFavorites($userId, $limit + 1, $offset);
        $hasMore = count($favorites) > $limit;
        if ($hasMore) {
            $favorites = array_slice($favorites, 0, $limit);
        }

        if (!$favorites) {
            return response()->json(['html' => '', 'hasMore' => false, 'nextPageUrl' => null]);
        }

        return response()->json([
            'html' => view('Products.products_next_list', [
                'products' => $favorites,
                'offset' => $offset,
                'bannersCount' => 0,
                'bannerOffset' => 0,
                'showInlineBanners' => false,
            ])->render(),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/favorites' : null,
        ]);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $userId = (int) (BuyerUsers::$user->id ?? 0);
        if ($userId <= 0) {
            return response()->json(['error' => 'auth_required'], 401);
        }

        $productId = (int) $request->input('product_id');

        $build = Products::newQueryBuilder()
            ->select(['id'])
            ->where(['id = ?' => $productId])
            ->limit(1);
        $product = PdoConnector::execute($build)[0] ?? null;

        if (!$product) {
            return response()->json(['error' => 'product_not_found'], 404);
        }

        $result = FavoritesLM::toggle($userId, $productId);

        return response()->json($result);
    }
}
