<?php

namespace App\Domains\User\Services\Auth;


use Illuminate\Support\Facades\Auth;

class DeveloperAuthService
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::guard('developer')->attempt($credentials);
    }
}
