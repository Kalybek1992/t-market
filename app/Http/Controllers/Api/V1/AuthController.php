<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Project\LogicPdoModel\BuyerUsersLM;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $phone = BuyerUsersLM::normalizePhone($request->input('phone'));
        $password = (string) $request->input('password');

        $user = BuyerUsersLM::getUsersLogin($phone, $password);
        if (!$user) {
            return response()->json([
                'message' => 'Неверный телефон или пароль.',
            ], 401);
        }

        $token = trim((string) ($user->token ?? ''));
        if ($token === '') {
            $token = bin2hex(random_bytes(16));
            DB::table('buyer_users')->where('id', (int) $user->id)->update(['token' => $token]);
        }

        $shop = DB::table('user_shop')
            ->where('user_id', (int) $user->id)
            ->first(['id', 'shop_name']);

        return response()->json([
            'message' => 'Вход выполнен.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => (int) $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                ],
                'shop' => $shop ? [
                    'id' => (int) $shop->id,
                    'shop_name' => $shop->shop_name,
                ] : null,
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->attributes->get('api_user');
        if (!$user) {
            return response()->json(['message' => 'Требуется авторизация.'], 401);
        }

        $shop = DB::table('user_shop')
            ->where('user_id', (int) $user->id)
            ->first(['id', 'shop_name']);

        return response()->json([
            'data' => [
                'user' => [
                    'id' => (int) $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                ],
                'shop' => $shop ? [
                    'id' => (int) $shop->id,
                    'shop_name' => $shop->shop_name,
                ] : null,
            ],
        ]);
    }
}
