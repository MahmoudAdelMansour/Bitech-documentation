<?php

namespace App\Domains\User\Services\Auth;

use Illuminate\Support\Facades\Auth;

class UserAuthService
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::guard('web')->attempt($credentials);
    }
}
