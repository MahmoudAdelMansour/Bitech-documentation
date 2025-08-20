<?php

namespace App\Domains\User\Services\Jwt;

use Illuminate\Support\Facades\Redis;

class TokenBlacklistService
{
    private string $prefix = 'blacklist_token:';

    public function add(string $token, int $ttl): void
    {
        Redis::setex($this->prefix . md5($token), $ttl, true);
    }

    public function has(string $token): bool
    {
        return Redis::exists($this->prefix . md5($token)) > 0;
    }

    public function remove(string $token): void
    {
        Redis::del($this->prefix . md5($token));
    }
}
