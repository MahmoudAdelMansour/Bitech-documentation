<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function LoginForm(): view
    {
        return view('auth.login');
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();

        return redirect()->route('login')->with('success', 'You have been logged out successfully!');
    }

}
