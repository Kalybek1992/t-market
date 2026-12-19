<?php

namespace App\Http\Controllers;


use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\LogicPdoModel\OrdersLM;
use App\Project\LogicPdoModel\UserShopLM;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Orders;
use App\Project\Models\Regions;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function userProfile(Request $request)
    {
        // TODO: временно отключено — список областей/районов и расчёт доставки по городам.
        // $build = Regions::newQueryBuilder()
        //     ->select()
        //     ->where([
        //         'status =' . 1,
        //     ]);
        //
        // $regions = PdoConnector::execute($build);
        $regions = [];

        $user_orders = OrdersLM::getProductsOrder(BuyerUsers::$user->id);

        //dd($user_orders);

        return view('User.user_profile', [
            'regions' => $regions,
            'user' => BuyerUsers::$user,
            'orders' => $user_orders,
            'user_shop' => UserShopLM::getUserShop(BuyerUsers::$user->id),
        ]);
    }

    public function orders(Request $request)
    {
        $user_orders = OrdersLM::getProductsOrder(BuyerUsers::$user->id, 100);

        return view('User.orders', [
            'user' => BuyerUsers::$user,
            'orders' => $user_orders,
        ]);
    }

    public function updateUserData(Request $request)
    {
        $request->validate([
            'action' => 'required|string|in:phone,address',
            'newData' => 'required|string|max:255',
        ]);

        $action = $request->input('action');
        $new_data = $request->input('newData');

        if ($action === 'phone') {
            $new_data = BuyerUsersLM::normalizePhone($new_data);
            if (strlen($new_data) < 9) {
                return response()->json(['error' => 'incorrect_phone'], 422);
            }
            $duplicate = BuyerUsersLM::getDuplicateUsers($new_data);
            if ($duplicate && $duplicate->phone == $new_data && BuyerUsers::$user->phone != $new_data) {
                return response()->json(['error' => 'this_phone_is_already_registered']);
            }
        }

        //Log:
        //info('token:', [$new_data]);

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            $action => $new_data,
        ]);

        return response()->json(['success' => 'ок']);
    }

    public function updateUserRegions(Request $request)
    {
        // TODO: временно отключено — смена области/района и расчёт доставки по городам.
        return response()->json(['error' => 'regions_temporarily_disabled'], 403);

        /*
        $request->validate([
            'region_id' => 'required|integer|min:1',
            'district_id' => 'required|integer|min:1',
        ]);

        $region_id = $request->input('region_id');
        $district_id = $request->input('district_id');

        //Log:
        //info('token:', ['jjjj']);

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            'region_id' => (int) $region_id,
            'district_id' => (int) $district_id,
        ]);

        return response()->json(['success' => 'ок']);
        */
    }

}
