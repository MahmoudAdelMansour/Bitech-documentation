<?php

use App\Domains\User\Http\Controllers\Api\Developer\DeveloperAuthController;
use App\Domains\User\Http\Middleware\JwtMiddleware;
use App\Domains\User\Http\Middleware\RateLimitMiddleware;
use Illuminate\Support\Facades\Route;

Route::post('login',[DeveloperAuthController::class,'loginDeveloper']);

Route::middleware([JwtMiddleware::class, RateLimitMiddleware::class])->group(function () {
    Route::post('developer/logout', [DeveloperAuthController::class, 'logout']);
    Route::post('developer/refresh', [DeveloperAuthController::class, 'refresh']);
    Route::get('developer/introspect', [DeveloperAuthController::class, 'introspect']);
});

