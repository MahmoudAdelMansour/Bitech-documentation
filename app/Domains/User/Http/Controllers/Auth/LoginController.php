<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function LoginForm(): view
    {
        return view('auth.login');
    }

    public function logout(Request $request)
    {
        foreach (['web', 'admin', 'developer'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
                break;
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('LoginForm')->with('success', 'You have been logged out successfully!');
    }

}
