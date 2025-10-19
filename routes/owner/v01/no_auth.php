<?php

use App\Http\Controllers\Api\Owner\V01\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'] );
    Route::post('login', [AuthController::class, 'login']);
    Route::post('confirm-otp', [AuthController::class, 'confirmOtp']);
    Route::post('resent-otp', [AuthController::class, 'resendOtp']);
    Route::get('logout', [AuthController::class, 'logout'])->middleware('auth.multi:owner_users');
});

