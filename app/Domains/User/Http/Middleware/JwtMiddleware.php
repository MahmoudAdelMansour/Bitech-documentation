<?php

namespace App\Domains\User\Http\Middleware;

use App\Domains\User\Services\Jwt\TokenBlacklistService;
use Closure;
use Illuminate\Support\Facades\Redis;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    protected TokenBlacklistService $blacklist;

    public function __construct(TokenBlacklistService $blacklist)
    {
        $this->blacklist = $blacklist;
    }

    public function handle($request, Closure $next)
    {
        try {
            $token = JWTAuth::getToken();

            if (!$token) {
                return response()->json(['error' => 'Token not provided'], 401);
            }

            if (Redis::get("blacklist:{$token}")) {
                return response()->json(['error' => 'Token is blacklisted'], 401);
            }

            $user = JWTAuth::authenticate($token);

            if (!$user) {
                return response()->json(['error' => 'User not found'], 401);
            }

        } catch (JWTException $e) {
            return response()->json(['error' => 'Token is invalid or expired'], 401);
        }

        return $next($request);
    }
}
