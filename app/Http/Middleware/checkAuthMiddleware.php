<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $auth_token = $request->cookie("auth_token");
        $auth = false;

        if (!$auth_token) {
            view()->share('check_user', $auth);
            return $next($request);
        }

        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_decrypt($auth_token, 'AES-128-ECB', $key);
        $check_user = $encrypted_data === false
            ? null
            : BuyerUsersLM::getUsersTokenData($encrypted_data);

        if ($check_user) {
            $auth = true;
            BuyerUsers::$user = $check_user;
        }

        // Сохраняем данные пользователя в глобальный контекст (View)
        view()->share('check_user', $auth);


        return $next($request);
    }
}
