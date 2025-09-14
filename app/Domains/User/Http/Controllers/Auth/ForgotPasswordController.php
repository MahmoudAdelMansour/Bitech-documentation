<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\Domains\User\Models\Admin;
use App\Domains\User\Models\Developer;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showForgetPasswordForm()
    {
        return view('auth.forget-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;

        if (User::where('email', $email)->exists()) {
            $broker = 'users';
        } elseif (Admin::where('email', $email)->exists()) {
            $broker = 'admins';
        } elseif (Developer::where('email', $email)->exists()) {
            $broker = 'developers';
        } else {
            return back()->withErrors(['email' => 'This email does not exist in our records.']);
        }

        $status = Password::broker($broker)->sendResetLink(['email' => $email]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
}
