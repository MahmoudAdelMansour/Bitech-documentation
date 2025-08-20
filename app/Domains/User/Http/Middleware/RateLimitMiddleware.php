<?php

namespace App\Domains\User\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\RateLimiter;

class RateLimitMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'User not provided'], 401);
        }
        $key = "rate_limit:{$user->id}";
        $maxAttempts = $user->tier === 'premium' ? 1000 : 100;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return response()->json(['error' => 'Too many requests'], 429);
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
