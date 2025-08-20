<?php

namespace App\Domains\User\Services;

use Illuminate\Support\Facades\Redis;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JWTService
{
    public function generateToken($user, array $claims = [])
    {
        return JWTAuth::claims($claims)->fromUser($user);
    }


    public function refreshToken($token)
    {
        try {
            return JWTAuth::refresh($token);
        } catch (JWTException $e) {
            throw new \Exception("Token cannot be refreshed");
        }
    }

    public function validateToken($token)
    {
        try {
            return JWTAuth::setToken($token)->authenticate();
        } catch (JWTException $e) {
            return null;
        }
    }


    public function invalidateToken($token)
    {
        try {
            JWTAuth::setToken($token)->invalidate();
            $ttl = JWTAuth::factory()->getTTL() * 60; // مدة صلاحية التوكين بالثواني
            Redis::setex("blacklist:$token", $ttl, true);
        } catch (JWTException $e) {
            throw new \Exception("Token cannot be invalidated");
        }
    }
}
