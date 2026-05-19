<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKey
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('API_KEY') !== env('API_KEY')) {
            return response()->json(['message' => 'Invalid Api Key!'], 403);
        }

        return $next($request);
    }
}
