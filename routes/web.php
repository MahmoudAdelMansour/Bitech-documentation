<?php

use Illuminate\Support\Facades\Route;
use App\Domains\User\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::resource('users', UserController::class);
