<?php

namespace App\Http\Middleware;

use App\Project\Models\BuyerUsers;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class userMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!BuyerUsers::$user) {
            if ($request->isMethod('GET')) {
                return redirect('/login');
            }

            return response()->json(['error' => 'not_found_user'], 404);
        }

        return $next($request);
    }
}
