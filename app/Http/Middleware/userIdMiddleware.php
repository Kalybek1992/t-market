<?php

namespace App\Http\Middleware;

use App\Project\LogicPdoModel\BuyerUsersLM;
use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class userIdMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $user_id = $request->input('user_id');
        $check_user = BuyerUsersLM::getUsersIdData($user_id);

        //dd($check_user);

        BuyerUsers::$user = $check_user;

        return $next($request);
    }


}
