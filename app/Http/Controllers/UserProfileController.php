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

    public function updatePassword(Request $request)
    {
        $user = BuyerUsers::$user ?? null;
        if (!is_object($user) || !(int) ($user->id ?? 0)) {
            return response()->json([
                'error' => 'unauthenticated',
                'message' => 'Войдите в аккаунт, чтобы изменить пароль.',
            ], 401);
        }

        $data = $request->validate([
            'current_password' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'max:100'],
        ], [
            'current_password.required' => 'Введите текущий пароль.',
            'password.required' => 'Придумайте новый пароль.',
            'password.min' => 'Новый пароль должен содержать минимум 6 символов.',
            'password.max' => 'Новый пароль не должен превышать 100 символов.',
            'password.confirmed' => 'Новый пароль и подтверждение не совпадают.',
            'password_confirmation.required' => 'Повторите новый пароль.',
        ]);

        $row = DB::table('buyer_users')
            ->where('id', (int) $user->id)
            ->first(['id', 'phone', 'password']);

        if (!$row || !is_string($row->password) || $row->password === '') {
            return response()->json([
                'error' => 'user_not_found',
                'message' => 'Не удалось найти аккаунт. Войдите ещё раз.',
            ], 404);
        }

        $current = (string) $data['current_password'];
        $new = (string) $data['password'];
        $stored = (string) $row->password;
        $info = password_get_info($stored);
        $isHashed = ($info['algoName'] ?? 'unknown') !== 'unknown';
        $validCurrent = $isHashed ? password_verify($current, $stored) : hash_equals($stored, $current);

        if (!$validCurrent) {
            return response()->json([
                'error' => 'invalid_current_password',
                'message' => 'Текущий пароль указан неверно.',
                'errors' => ['current_password' => ['Текущий пароль указан неверно.']],
            ], 422);
        }

        if (hash_equals($current, $new)) {
            return response()->json([
                'error' => 'same_password',
                'message' => 'Новый пароль должен отличаться от текущего.',
                'errors' => ['password' => ['Новый пароль должен отличаться от текущего.']],
            ], 422);
        }

        DB::table('buyer_users')
            ->where('id', (int) $row->id)
            ->update(['password' => password_hash($new, PASSWORD_DEFAULT)]);

        try {
            DB::table('password_reset_codes')->where('phone', (string) $row->phone)->delete();
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'message' => 'Пароль изменён.',
        ]);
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
