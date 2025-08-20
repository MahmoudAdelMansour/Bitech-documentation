<?php

use App\Domains\User\Http\Controllers\Api\Developer\DeveloperAuthController;
use App\Domains\User\Http\Controllers\Auth\ForgotPasswordController;
use App\Domains\User\Http\Controllers\Auth\LoginController;
use App\Domains\User\Http\Controllers\Auth\RegisterController;
use App\Domains\User\Http\Controllers\Auth\ResetPasswordController;
use App\Domains\User\Http\Controllers\Auth\SwitchingAuthController;
use App\Domains\User\Http\Controllers\DashboardUserController;
use App\Domains\User\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/',[LoginController::class,'LoginForm'])->name('login');
Route::post('/PostLogin', [SwitchingAuthController::class, 'PostLogin'])->name('PostLogin');
Route::get('dashboard', [DashboardUserController::class, 'dashboard'])->name('dashboard');
Route::get('/logout', [LoginController::class, 'Logout'])->name('Logout');
Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('registerForm');
Route::post('post-register', [RegisterController::class, 'postRegister'])->name('post-register');

// Email Verification
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('dashboard')->with('success', 'Email verified successfully!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:1,1'])->name('verification.send');

Route::get('forgot-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');

Route::resource('users', UserController::class)->middleware('auth');
Route::get('developer-dashboard', [DeveloperAuthController::class, 'dashboard'])
    ->name('developer-dashboard')->middleware('auth:developer');
