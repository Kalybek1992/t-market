<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class updateUserDataMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $action = $request->input('action');
        $new_data = $request->input('newData'); // Значение по умолчанию — 1, если нет данных

        if (!$action || !$new_data) {
            return response()->json(['error' => 'required'], 400);
        }

        return $next($request);
    }
}
