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
use Illuminate\Support\Facades\DB;

class UserProfileController extends Controller
{
    public function userProfile(Request $request)
    {
        $build = Regions::newQueryBuilder()
            ->select()
            ->where([
                'status = ?' => 1,
            ]);

        $regions = PdoConnector::execute($build) ?? [];

        $user_orders = OrdersLM::getProductsOrder(BuyerUsers::$user->id);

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
            'action' => 'required|string|in:name,phone,address',
            'newData' => 'required|string|max:255',
        ]);

        $action = $request->input('action');
        $new_data = trim((string) $request->input('newData'));

        if ($action === 'name') {
            if (mb_strlen($new_data) < 2) {
                return response()->json([
                    'error' => 'invalid_name',
                    'message' => 'Имя должно содержать минимум 2 символа.',
                ], 422);
            }
            if (mb_strlen($new_data) > 120) {
                return response()->json([
                    'error' => 'invalid_name',
                    'message' => 'Имя не должно превышать 120 символов.',
                ], 422);
            }
        }

        if ($action === 'address') {
            if (mb_strlen($new_data) < 5) {
                return response()->json([
                    'error' => 'invalid_address',
                    'message' => 'Укажите улицу, дом и квартиру.',
                ], 422);
            }
        }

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

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            $action => $new_data,
        ]);

        return response()->json(['success' => 'ок']);
    }

    public function updateUserRegions(Request $request)
    {
        $request->validate([
            'region_id' => 'required|integer|min:1',
            'district_id' => 'required|integer|min:1',
        ]);

        $region_id = (int) $request->input('region_id');
        $district_id = (int) $request->input('district_id');

        $regionExists = DB::table('regions')
            ->where('id', $region_id)
            ->where('status', 1)
            ->exists();
        $districtExists = DB::table('districts')
            ->where('id', $district_id)
            ->where('region_id', $region_id)
            ->where('status', 1)
            ->exists();

        if (!$regionExists || !$districtExists) {
            return response()->json([
                'error' => 'invalid_region_district',
                'message' => 'Выберите область и район из списка.',
            ], 422);
        }

        // TODO: расчёт стоимости доставки по районам/городам (prise_delivery) остаётся отключённым.
        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id, [
            'region_id' => $region_id,
            'district_id' => $district_id,
        ]);

        return response()->json(['success' => 'ок']);
    }
}
