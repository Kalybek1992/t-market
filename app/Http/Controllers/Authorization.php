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
        $decrypted_token = auth_token_decrypt($token);

        $check_user = $decrypted_token === ''
            ? null
            : BuyerUsersLM::getUsersToken($decrypted_token);

        //Log:
        //info('token:', [$check_user]);

        if (!$check_user || !($check_user->token ?? false)) {
            return response()->json(['authenticated' => false]);
        }

        return response()->json([
            'authenticated' => true,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string|min:6|max:100',
        ]);

        $phone = BuyerUsersLM::normalizePhone($request->input('phone'));
        $password = $request->input('password');

        //Log:
        //info('token:', [$phone, $password]);

        $check_user = BuyerUsersLM::getUsersLogin($phone, $password);

        if (!$check_user) {
            return response()->json(['authenticated' => false]);
        }

        $encrypted_data = auth_token_encrypt((string) $check_user->token);

        return response()->json([
            'authenticated' => true,
            'redirect_url' => '/',
        ])->withCookie(cookie('auth_token', $encrypted_data, 60 * 24 * 90, '/'));
    }

    public function logout(Request $request)
    {
        return redirect('/')->withCookie(cookie('auth_token', '', -60, '/'));
    }
}
