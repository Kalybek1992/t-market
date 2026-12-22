<?php

namespace App\Http\Controllers;

use App\Base\Builders\PdoQueryBuilder\PdoQueryBuilder;
use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Districts;
use App\Project\Models\Regions;
use App\Project\Services\Translator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationUser extends Controller
{
    public function registration(Request $request)
    {
        $build = Regions::newQueryBuilder()
            ->select()
            ->where([
                'status = ?' => 1,
            ]);

        $regions = PdoConnector::execute($build) ?? [];
        if (Translator::isKyrgyz()) {
            foreach ($regions as $region) {
                $regionKy = trim((string) ($region->name_ky ?? ''));
                if ($regionKy !== '') {
                    $region->name = $regionKy;
                }
            }
        }

        return view('AuthUser.registration', ['regions' => $regions]);
    }

    public function getDistricts(Request $request)
    {
        $request->validate([
            'region_id' => 'required|integer'
        ]);

        $region_id = (int) $request->query('region_id');

        $build = Districts::newQueryBuilder()
            ->select()
            ->where([
                'region_id = ?' => $region_id,
                'status = ?' => 1,
            ]);

        $districts = PdoConnector::execute($build) ?? [];

        $return_districts = [];

        foreach ($districts as $district) {
            $name = $district->name;
            $nameKy = trim((string) ($district->name_ky ?? ''));
            if (Translator::isKyrgyz() && $nameKy !== '') {
                $name = $nameKy;
            }
            $return_districts[] = [
                'id' => $district->id,
                'name' => $name,
                // TODO: стоимость доставки по району (prise_delivery) в оформлении заказа пока не используется.
                'prise_delivery' => $district->prise_delivery ?? null,
            ];
        }

        return response()->json($return_districts);
    }

    public function registerUser(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $request->validate([
            'name' => 'required|string|min:2|max:120',
            'region' => 'required|integer|min:1',
            'district' => 'required|integer|min:1',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:32',
            'password' => 'required|string|min:6|max:100|confirmed',
            'password_confirmation' => 'required|string|max:100',
        ], [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя должно содержать минимум 2 символа.',
            'name.max' => 'Имя не должно превышать 120 символов.',
            'region.required' => 'Выберите область.',
            'region.min' => 'Выберите область.',
            'district.required' => 'Выберите район.',
            'district.min' => 'Выберите район.',
            'address.required' => 'Укажите адрес доставки.',
            'address.max' => 'Адрес не должен превышать 255 символов.',
            'phone.required' => 'Введите номер телефона.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
            'password.max' => 'Пароль не должен превышать 100 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password_confirmation.required' => 'Повторите пароль.',
        ]);

        $name = trim((string) $request->input('name'));
        $region_id = (int) $request->input('region');
        $district_id = (int) $request->input('district');
        $address = trim((string) $request->input('address'));
        $phone = BuyerUsersLM::normalizePhone($request->input('phone'));
        $password = $request->input('password');
        $token = bin2hex(random_bytes(16));

        $validRegion = DB::table('regions')->where('id', $region_id)->where('status', 1)->exists();
        $validDistrict = DB::table('districts')
            ->where('id', $district_id)
            ->where('region_id', $region_id)
            ->where('status', 1)
            ->exists();
        if (!$validRegion || !$validDistrict) {
            return response()->json([
                'message' => 'Выберите область и район из списка.',
                'errors' => ['district' => ['Выберите район из списка.']],
            ], 422);
        }

        if (strlen($phone) < 9) {
            return response()->json([
                'message' => 'Введите корректный номер телефона.',
                'errors' => ['phone' => ['Введите корректный номер телефона.']],
            ], 422);
        }

        $duplicate = BuyerUsersLM::getDuplicateUsers($phone);
        //Log:
        //info('Email:', [$duplicate]);

        if ($duplicate) {
            return response()->json([
                'message' => 'Такой телефон уже зарегистрирован.',
                'errors' => ['phone' => ['Такой телефон уже зарегистрирован.']],
            ], 422);
        }

        BuyerUsersLM::setNuwUsers([
            //'email' => $email,
            'name' => $name,
            'token' => $token,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'region_id' => $region_id,
            'district_id' => $district_id,
            'address' => $address,
            'phone' => $phone,
            'created_at' => time(),
        ]);

        try {
            $newUserId = (int) \Illuminate\Support\Facades\DB::table('buyer_users')->where('phone', $phone)->value('id');
            if ($newUserId > 0) {
                \Database\Seeders\NotificationSeeder::createWelcomeForUser($newUserId, $name);
            }
        } catch (\Throwable $e) {
            // Уведомления не должны мешать регистрации.
        }

        $encrypted_data = auth_token_encrypt($token);

        return response()->json([
            'message' => 'Регистрация прошла успешно.',
            'redirect_url' => '/'
        ])->withCookie(cookie('auth_token', $encrypted_data, 60 * 24 * 90, '/'));
    }

}
