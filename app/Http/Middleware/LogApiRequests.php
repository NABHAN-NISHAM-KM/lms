<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('api/*')) {
            Log::info('API Request', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'params' => $request->all(),
                'user_id' => optional(Auth::user())->id,
            ]);
        }

        return $next($request);
    }
}
