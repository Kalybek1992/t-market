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
        $build = Regions::newQueryBuilder()
            ->select()
            ->where([
                'status =' . 1,
            ]);

        $regions = PdoConnector::execute($build);

        return view('AuthUser.registration', ['regions' => $regions]);
    }

    public function getDistricts(Request $request)
    {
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
            $return_districts[] = ['id' => $district->id, 'name' => $district->name];
        }

        return response()->json($return_districts);
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'region' => 'required|integer|min:1',
            'district' => 'required|integer|min:1',
            'address' => 'required|string|max:255',
            //'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:100',
        ]);

        $region_id = $request->input('region');
        $district_id = $request->input('district');
        $address = $request->input('address');
        //$email = $request->input('email');
        $phone = $request->input('phone');
        $password = $request->input('password');
        $token = bin2hex(random_bytes(16));
        $phone = str_replace('+996', '', $phone  );

        $duplicate = BuyerUsersLM::getDuplicateUsers($phone);
        //Log:
        //info('Email:', [$duplicate]);

        if ($duplicate) {
            if ($duplicate->phone == $phone) {
                $error = 'Такой телефон уже зарегистрирован!';
            }
            return response()->json(['message' => $error, 'redirect_url' => '/registration']);
        }

        BuyerUsersLM::setNuwUsers([
            //'email' => $email,
            'token' => $token,
            'password' => $password,
            'region_id' => $region_id,
            'district_id' => $district_id,
            'address' => $address,
            'phone' => $phone,
            'created_at' => time(),
        ]);

        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_encrypt($token, 'AES-128-ECB', $key);

        setrawcookie('auth_token', $encrypted_data, time() + 60 * 60 * 24 * 90, '/');

        return response()->json([
            'message' => 'Регистрация прошло успешно',
            'redirect_url' => '/'
        ]);
    }

}
