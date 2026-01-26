<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class updateUserRegionsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $region_id = $request->input('region_id');
        $district_id = $request->input('district_id');

        if (!$region_id && !$district_id) {
            return response()->json(['error' => 'required'], 400);
        }

        return $next($request);
    }
}
