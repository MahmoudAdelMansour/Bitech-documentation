<?php

namespace App\Domains\User\Services\Auth;

use Illuminate\Support\Facades\Auth;

class AdminAuthService
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::guard('admin')->attempt($credentials);
    }
}
