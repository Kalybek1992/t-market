<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class productsOrderUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $auth_token = $request->cookie("auth_token");

        if (!$auth_token){
            return response()->json(['error' => 'users_not_found'], 404);
        }

        $key = "kali150315";  // Это ключ шифрования
        $encrypted_data = openssl_decrypt($auth_token, 'AES-128-ECB', $key);
        $check_user = BuyerUsersLM::getUsersTokenData($encrypted_data);


        if (!$check_user){
            return response()->json(['error' => 'users_not_found'], 404);
        }

        BuyerUsers::$user = $check_user;

        return $next($request);
    }
}
