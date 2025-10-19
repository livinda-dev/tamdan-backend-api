<?php

use App\Http\Controllers\Api\Backend\V01\AuthController;
use App\Http\Controllers\Api\Backend\V01\ConfigurationController;
use App\Http\Controllers\Api\Backend\V01\OwnerUserController;
use App\Http\Controllers\Api\Backend\V01\PropertyController;
use App\Http\Controllers\Api\Backend\V01\PropertyUnitController;
use App\Http\Controllers\Api\Backend\V01\TenantController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::get('check', [AuthController::class, 'check']);
});

Route::prefix('configuration')->group(function () {
    Route::get('/get-update', [ConfigurationController::class, 'getUpdate']);
});

// property
Route::prefix('property')->group(function () {
    Route::get('/list-all', [PropertyController::class, 'listAll']);
    Route::get('/list', [PropertyController::class, 'list']);
    Route::get('/view/{id}', [PropertyController::class, 'view']);
    Route::post('/create', [PropertyController::class, 'create']);
    Route::put('/update/{id}', [PropertyController::class, 'update']);
    Route::delete('/delete/{id}', [PropertyController::class, 'delete']);
});

// unit
Route::prefix('property-unit')->group(function () {
    Route::get('/list-all', [PropertyUnitController::class, 'listAll']);
    Route::get('/list', [PropertyUnitController::class, 'list']);
    Route::get('/view/{id}', [PropertyUnitController::class, 'view']);
    Route::post('/create', [PropertyUnitController::class, 'create']);
    Route::put('/update/{id}', [PropertyUnitController::class, 'update']);
    Route::delete('/delete/{id}', [PropertyUnitController::class, 'delete']);
});

// tenant
Route::prefix('tenant')->group(function () {
    Route::get('/list-all', [TenantController::class, 'listAll']);
    Route::get('/list', [TenantController::class, 'list']);
    Route::get('/view/{id}', [TenantController::class, 'view']);
    Route::post('/create', [TenantController::class, 'create']);
    Route::put('/update/{id}', [TenantController::class, 'update']);
    Route::delete('/delete/{id}', [TenantController::class, 'delete']);
});

// owner user
Route::prefix('owner-user')->group(function () {
    Route::get('/list', [OwnerUserController::class, 'list']);
    Route::get('/list-all', [OwnerUserController::class, 'listAll']);
    Route::get('/view/{id}', [OwnerUserController::class, 'view']);
    Route::post('/create', [OwnerUserController::class, 'create']);
    Route::put('/update/{id}', [OwnerUserController::class, 'update']);
    Route::delete('/delete/{id}', [OwnerUserController::class, 'delete']);
});
