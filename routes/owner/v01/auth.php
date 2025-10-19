<?php

use App\Http\Controllers\Api\Owner\V01\AuthController;
use App\Http\Controllers\Api\Owner\V01\BillingController;
use App\Http\Controllers\Api\Owner\V01\ConfigurationController;
use App\Http\Controllers\Api\Owner\V01\ContractController;
use App\Http\Controllers\Api\Owner\V01\HomepageController;
use App\Http\Controllers\Api\Owner\V01\InvoiceController;
use App\Http\Controllers\Api\Owner\V01\OwnerUserController;
use App\Http\Controllers\Api\Owner\V01\PaymentController;
use App\Http\Controllers\Api\Owner\V01\PropertyController;
use App\Http\Controllers\Api\Owner\V01\PropertyUnitController;
use App\Http\Controllers\Api\Owner\V01\TenantController;
use Illuminate\Support\Facades\Route;

// user profile
Route::prefix('user')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::get('check', [AuthController::class, 'check']);
});

Route::prefix('homepage')->group(function () {
    Route::get('/', [HomepageController::class, 'index']);
});

// configuration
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
    Route::post('/getPaymentHistory', [TenantController::class, 'getPaymentHistory']);
});

// contract
Route::prefix('contract')->group(function () {
    Route::get('/list-all', [ContractController::class, 'listAll']);
    Route::get('/list', [ContractController::class, 'list']);
    Route::get('/view/{id}', [ContractController::class, 'view']);
    Route::post('/create', [ContractController::class, 'create']);
    Route::put('/update/{id}', [ContractController::class, 'update']);
    Route::delete('/delete', [ContractController::class, 'delete']);
    Route::post('/pdf', [ContractController::class, 'generatePdf']);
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

// contract
Route::prefix('billings')->group(function () {
    Route::get('/list', [BillingController::class, 'list']);
    Route::get('/view/{id}', [BillingController::class, 'view']);
    Route::post('/generate/{id}', [BillingController::class, 'generateBillingByContractId']);
});

// contract
Route::prefix('invoices')->group(function () {
    Route::get('/list', [InvoiceController::class, 'list']);
    Route::get('/listPending', [InvoiceController::class, 'listPending']);
    Route::get('/listPayments', [InvoiceController::class, 'listPayments']);
    Route::get('/listAllInvoice', [InvoiceController::class, 'listAllInvoice']);
    Route::get('/view/{id}', [InvoiceController::class, 'view']);
    Route::post('/generate/{id}', [InvoiceController::class, 'generateInvoiceByBillingId']);
    Route::post('/download_pdf', [InvoiceController::class, 'downloadInvoicePdf']);
});

// payment
Route::prefix('payments')->group(function () {
    Route::post('/invoice/{id}', [PaymentController::class, 'makePaymentByInvoiceId']);
    Route::post('/download_pdf', [PaymentController::class, 'downloadReceiptPdf']);
});

