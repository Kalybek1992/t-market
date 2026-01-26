<?php

namespace App\Http\Controllers;


use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\LogicPdoModel\OrdersLM;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Orders;
use App\Project\Models\Regions;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function userProfile(Request $request)
    {
        $build = Regions::newQueryBuilder()
            ->select()
            ->where([
                'status =' . 1,
            ]);

        $regions = PdoConnector::execute($build);



        $user_orders = OrdersLM::getProductsOrder(BuyerUsers::$user->id);

        //dd($user_orders);


        return view('User.user_profile', [
            'regions' => $regions,
            'user' => BuyerUsers::$user,
            'orders' => $user_orders,
        ]);
    }

    public function updateUserData(Request $request)
    {

        $action = $request->input('action');
        $new_data = $request->input('newData'); // Значение по умолчанию — 1, если нет данных

        $new_data = str_replace('+996', '', $new_data );

        if ($action == 'phone') {
            $duplicate = BuyerUsersLM::getDuplicateUsers($new_data);
            if ($duplicate) {
                return response()->json(['error' => 'this_phone_is_already_registered',]);
            }
        }

        //Log:
        //info('token:', [$new_data]);

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id,
        [
            "$action = " . $new_data
        ]);

        return response()->json(['success' => 'ок']);
    }

    public function updateUserRegions(Request $request)
    {

        $region_id = $request->input('region_id');
        $district_id = $request->input('district_id'); // Значение по умолчанию — 1, если нет данных

        //Log:
        //info('token:', ['jjjj']);

        BuyerUsersLM::updateUsersData(BuyerUsers::$user->id,
            [
                "region_id = " . $region_id,
                "district_id= " . $district_id
            ]);

        return response()->json(['success' => 'ок']);
    }

}
