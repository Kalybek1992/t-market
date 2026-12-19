<?php

namespace App\Http\Controllers;

use App\Base\Builders\PdoQueryBuilder\PdoQueryBuilder;
use App\Project\Connectors\PdoConnector;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Districts;
use App\Project\Models\Regions;
use Illuminate\Http\Request;

class RegistrationUser extends Controller
{
    public function registration(Request $request)
    {
        // TODO: временно отключено — список областей/районов (regions) и расчёт доставки по городам.
        // $build = Regions::newQueryBuilder()
        //     ->select()
        //     ->where([
        //         'status =' . 1,
        //     ]);
        //
        // $regions = PdoConnector::execute($build);
        //
        // return view('AuthUser.registration', ['regions' => $regions]);

        return view('AuthUser.registration');
    }

    public function getDistricts(Request $request)
    {
        // TODO: временно отключено — список районов и цен доставки (districts/prise_delivery).
        return response()->json([]);

        /*
        $request->validate([
            'region_id' => 'required|integer'
        ]);

        $region_id = $request->query('region_id'); // Получаем region_id из запроса

        $build = Districts::newQueryBuilder()
            ->select()
            ->where([
                'region_id =' . $region_id,
                'status =' . 1,
            ]);

        $districts = PdoConnector::execute($build);

        $return_districts = [];

        foreach ($districts as $district) {
            $return_districts[] = [
                'id' => $district->id,
                'name' => $district->name,
                'prise_delivery' => $district->prise_delivery ?? null,
            ];
        }

        return response()->json($return_districts);
        */
    }

    public function registerUser(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $request->validate([
            'name' => 'required|string|min:2|max:120',
            // TODO: временно отключено — выбор области/района и расчёт доставки по городам.
            // 'region' => 'required|integer|min:1',
            // 'district' => 'required|integer|min:1',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:32',
            'password' => 'required|string|min:6|max:100',
        ], [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя должно содержать минимум 2 символа.',
            'name.max' => 'Имя не должно превышать 120 символов.',
            // TODO: временно отключено — ошибки области/района.
            // 'region.required' => 'Выберите область.',
            // 'region.min' => 'Выберите область.',
            // 'district.required' => 'Выберите район.',
            // 'district.min' => 'Выберите район.',
            'address.required' => 'Укажите адрес доставки.',
            'address.max' => 'Адрес не должен превышать 255 символов.',
            'phone.required' => 'Введите номер телефона.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
            'password.max' => 'Пароль не должен превышать 100 символов.',
        ]);

        $name = trim((string) $request->input('name'));
        // TODO: временно отключено — область/район не сохраняем, пока список городов и тарифы неактуальны.
        // $region_id = $request->input('region');
        // $district_id = $request->input('district');
        $address = trim((string) $request->input('address'));
        $phone = BuyerUsersLM::normalizePhone($request->input('phone'));
        $password = $request->input('password');
        $token = bin2hex(random_bytes(16));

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
            'password' => $password,
            // TODO: временно отключено — region_id/district_id и расчёт доставки по городам.
            // 'region_id' => $region_id,
            // 'district_id' => $district_id,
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

        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_encrypt($token, 'AES-128-ECB', $key);

        return response()->json([
            'message' => 'Регистрация прошла успешно.',
            'redirect_url' => '/'
        ])->withCookie(cookie('auth_token', $encrypted_data, 60 * 24 * 90, '/'));
    }

}
