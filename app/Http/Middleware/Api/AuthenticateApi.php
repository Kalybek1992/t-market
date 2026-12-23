<?php

namespace App\Http\Middleware\Api;

use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = trim((string) $request->bearerToken());

        if ($token === '') {
            return response()->json([
                'message' => 'Требуется авторизация. Передайте Bearer-токен в заголовке Authorization.',
            ], 401);
        }

        $user = DB::table('buyer_users')->where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Неверный или просроченный токен.',
            ], 401);
        }

        unset($user->password);

        BuyerUsers::$user = $user;
        $request->attributes->set('api_user', $user);

        return $next($request);
    }
}
