<?php

namespace App\Http\Controllers;

use App\Project\Connectors\PdoConnector;
use App\Project\Connectors\RedisConnector;
use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\Regions;
use Illuminate\Http\Request;

class Authorization extends Controller
{
    public function authorization(Request $request)
    {
        return view('AuthUser.authorization');
    }

    public function checkAuth(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token = $request->input('token');
        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_decrypt($token, 'AES-128-ECB', $key);

        $check_user = BuyerUsersLM::getUsersToken($encrypted_data);

        //Log:
        //info('token:', [$check_user]);

        if (!$check_user->token) {
            return response()->json(['authenticated' => false]);
        }

        return response()->json([
            'authenticated' => true,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|max:100',
        ]);

        $phone = $request->input('phone');
        $password = $request->input('password');
        $phone = str_replace('+996', '', $phone );

        //Log:
        //info('token:', [$phone, $password]);

        $check_user = BuyerUsersLM::getUsersLogin($phone, $password);

        if (!$check_user) {
            return response()->json(['authenticated' => false]);
        }

        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_encrypt($check_user->token, 'AES-128-ECB', $key);

        setrawcookie('auth_token', $encrypted_data, time() + 60 * 60 * 24 * 90, '/');

        return response()->json([
            'authenticated' => true,
            'redirect_url' => '/',
        ]);
    }
}
