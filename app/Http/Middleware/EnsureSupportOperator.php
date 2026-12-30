<?php

namespace App\Http\Middleware;

use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSupportOperator
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = BuyerUsers::$user;
        if (!is_object($user) || !(bool) ($user->support_operator ?? false)) {
            abort(403, 'К обращениям поддержки нет доступа.');
        }

        $request->attributes->set('support_operator', $user);
        return $next($request);
    }
}
