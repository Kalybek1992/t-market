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
