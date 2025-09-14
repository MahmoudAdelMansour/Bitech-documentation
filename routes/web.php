<?php

use App\Domains\API\Http\Controllers\ApiPlaygroundController;
use App\Domains\Documentation\Http\Controllers\ApiDocumentController;
use App\Domains\Documentation\Http\Controllers\DeveloperDocumentController;
use App\Domains\Documentation\Http\Controllers\DocumentController;
use App\Domains\Documentation\Http\Controllers\PackageController;
use App\Domains\Documentation\Http\Controllers\SubscriptionController;
use App\Domains\User\Http\Controllers\Auth\ForgotPasswordController;
use App\Domains\User\Http\Controllers\Auth\LoginController;
use App\Domains\User\Http\Controllers\Auth\RegisterController;
use App\Domains\User\Http\Controllers\Auth\ResetPasswordController;
use App\Domains\User\Http\Controllers\Auth\SwitchingAuthController;
use App\Domains\User\Http\Controllers\CountController;
use App\Domains\User\Http\Controllers\DashboardUserController;
use App\Domains\User\Http\Controllers\PermissionController;
use App\Domains\User\Http\Controllers\ProfileController;
use App\Domains\User\Http\Controllers\RoleController;
use App\Domains\User\Http\Controllers\DeveloperController;
use App\Domains\User\Http\Controllers\UserManagementController;
use App\Domains\User\Http\Middleware\MultiAuthMiddleware;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/',[LoginController::class,'LoginForm'])->name('login');
Route::post('/PostLogin', [SwitchingAuthController::class, 'PostLogin'])->name('PostLogin');
Route::get('admin-dashboard', [SwitchingAuthController::class, 'adminDashboard'])
    ->name('admin-dashboard')
    ->middleware(MultiAuthMiddleware::class);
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



Route::middleware('auth:admin')->group(function () {
    Route::get('/management', [UserManagementController::class, 'index'])->name('management.index');
    Route::post('/management/assign-role', [UserManagementController::class, 'assignRole'])->name('management.assign-role');
    Route::post('/management/remove-role', [UserManagementController::class, 'removeRole'])->name('management.remove-role');
    Route::post('/management/assign-permission', [UserManagementController::class, 'assignPermission'])->name('management.assign-permission');
    Route::post('/management/remove-permission', [UserManagementController::class, 'removePermission'])->name('management.remove-permission');

});

Route::resource('developers', DeveloperController::class)->middleware('auth:admin');
Route::resource('roles', RoleController::class)->middleware('auth:admin');
Route::resource('permissions', PermissionController::class)->middleware('auth:admin');
Route::resource('documents', DocumentController::class)->middleware('auth:admin');
Route::resource('packages', PackageController::class)->middleware('auth:admin');
Route::get('developer/profile', [ProfileController::class, 'profile'])->name('profile');

Route::get('/developer/docs', [DeveloperDocumentController::class, 'index'])
    ->name('developer.docs')
    ->middleware('auth:developer');


Route::get('/api-playground', [ApiPlaygroundController::class, 'index'])->name('api.playground');
Route::post('/api-playground/send', [ApiPlaygroundController::class, 'send'])->name('api.playground.send');

Route::get('/api-docs', [ApiDocumentController::class, 'index'])->name('api.docs');
Route::match(['get', 'post'], 'api-docs/test', [ApiDocumentController::class, 'sendRequest'])->name('api.docs.test');

Route::patch('/documents/{id}/toggle-status', [DocumentController::class, 'toggleStatus'])
    ->name('documents.toggleStatus');

Route::get('developer/subscription', [SubscriptionController::class, 'ShowPackage'])->name('developer.subscription');

