<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class supportMessageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $phone = $request->input('phone');
        $message = $request->input('message');


        if (!$phone){
            return response()->json(['error' => 'no_phone']);
        }

        if (!$message){
            return response()->json(['error' => 'no_message']);
        }

        return $next($request);
    }
}
