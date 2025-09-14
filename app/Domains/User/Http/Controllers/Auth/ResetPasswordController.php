<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\Domains\User\Models\Admin;
use App\Domains\User\Models\Developer;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;


class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8',
            'email' => 'required|email',
        ]);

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

        $status = Password::broker($broker)->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
