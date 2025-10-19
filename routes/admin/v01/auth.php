<?php



use App\Http\Controllers\Api\Admin\V01\AuthController;
use App\Http\Controllers\Api\Admin\V01\BillingController;
use App\Http\Controllers\Api\Admin\V01\ConfigurationController;

use App\Http\Controllers\Api\Admin\V01\ContractController;
use App\Http\Controllers\Api\Admin\V01\CurrencyController;
use App\Http\Controllers\Api\Admin\V01\DashboardController;
use App\Http\Controllers\Api\Admin\V01\InvoiceController;
use App\Http\Controllers\Api\Admin\V01\OverviewReport;
use App\Http\Controllers\Api\Admin\V01\OwnerController;
use App\Http\Controllers\Api\Admin\V01\OwnerUserController;
use App\Http\Controllers\Api\Admin\V01\PaymentController;
use App\Http\Controllers\Api\Admin\V01\PaymentHistoryController;
use App\Http\Controllers\Api\Admin\V01\PaymentReport;
use App\Http\Controllers\Api\Admin\V01\PropertyController;
use App\Http\Controllers\Api\Admin\V01\PropertyTypeAttributeController;
use App\Http\Controllers\Api\Admin\V01\PropertyTypeController;
use App\Http\Controllers\Api\Admin\V01\PropertyUnitController;
use App\Http\Controllers\Api\Admin\V01\RentalReportController;
use App\Http\Controllers\Api\Admin\V01\StatusController;
use App\Http\Controllers\Api\Admin\V01\TenantController;
use App\Http\Controllers\Api\Admin\V01\UnitController;
use App\Http\Controllers\Api\Backend\V01\OccupationController;
use Illuminate\Support\Facades\Route;
// check admin auth
Route::prefix('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/check', [AuthController::class, 'check']);
});

// owners
Route::prefix('owners')->group(function () {
    Route::get('/', [OwnerController::class, 'index']);
    Route::get('/export/', [OwnerController::class, 'export']);
    Route::get('/list', [OwnerController::class, 'list']);
    Route::post('/', [OwnerController::class, 'store']);
    Route::get('/{id}', [OwnerController::class, 'show']);
    Route::put('/{id}', [OwnerController::class, 'update']);
    Route::delete('/{id}', [OwnerController::class, 'destroy']);
    Route::patch('/is_active/{id}',[OwnerController::class,'toggle_status']);

    Route::get('/is_owner_exist/{phone_number}', [OwnerController::class, 'is_owner_exist']);
    Route::get('/check_owner/{phone_number}', [OwnerController::class, 'check_owner_by_phone_number']);
    Route::get('/get_owner_by_phone/{phone_number}', [OwnerController::class, 'get_owner_by_phone_number']);
});

// owner users
Route::prefix('owner-users')->group(function () {
    Route::get('/', [OwnerUserController::class, 'index']);
    Route::get('/export/', [OwnerUserController::class, 'export']);
    Route::post('/', [OwnerUserController::class, 'store']);
    Route::get('/{id}', [OwnerUserController::class, 'show']);
    Route::put('/{id}', [OwnerUserController::class, 'update']);
    Route::delete('/{id}', [OwnerUserController::class, 'destroy']);
    Route::patch('/is_active/{id}',[OwnerUserController::class,'toggle_status']);
});

// property

Route::prefix('properties')->group(function (){
    Route::get('/',[PropertyController::class,'index']);

    Route::get('/export/',[PropertyController::class,'export']);
    Route::get('/list',[PropertyController::class,'listProperties']);
    Route::post('/',[PropertyController::class,'store']);
    Route::get('/search/get/',[PropertyController::class,'searchProperty']);
    Route::get('/{id}',[PropertyController::class,'show']);
    Route::put('/{id}',[PropertyController::class,'update']);
    Route::delete('/{id}',[PropertyController::class,'destroy']);
    Route::get('/floor/{id}',[PropertyController::class,'getPropertyFloorUnitById']);


});

// property unit

Route::prefix('property-units')->group(function (){
    Route::get('/',[PropertyUnitController::class,'index']);
    Route::get('/export/',[PropertyUnitController::class,'export']);
    Route::post('/',[PropertyUnitController::class,'store']);
    Route::get('/search',[PropertyUnitController::class,'searchPropertyUnit']);
    Route::get('/{id}',[PropertyUnitController::class,'show']);
    Route::put('/{id}',[PropertyUnitController::class,'update']);
    Route::delete('/{id}',[PropertyUnitController::class,'destroy']);
    Route::get('/property/{id}',[PropertyUnitController::class,'getUnitByPropertyId']);
    Route::get('/rental/{id}',[PropertyUnitController::class,'getCurrentTenantRental']);
    Route::get('/rental-history/{id}',[PropertyUnitController::class,'getRentHistory']);


});

// tenant

Route::prefix('tenants')->group(function (){
    Route::get('/',[TenantController::class,'index']);
    Route::get('/list',[TenantController::class,'listTenant']);
    Route::get('/export/',[TenantController::class,'export']);
    Route::post('/',[TenantController::class,'store']);
    Route::get('/{id}',[TenantController::class,'show']);
    Route::put('/{id}',[TenantController::class,'update']);
    Route::delete('/{id}',[TenantController::class,'destroy']);
    Route::get('/owner/{id}', [TenantController::class, 'getTenantsByOwner']);
});

// Contract
Route::prefix('contracts')->group(function (){
    Route::get('/',[ContractController::class,'index']);
    Route::get('/export/',[ContractController::class,'export']);
    Route::post('/',[ContractController::class,'store']);
    Route::get('/rentalContract/{id}',[ContractController::class,'getContractByRentalId']);
    Route::post('/generate/pdf',[ContractController::class,'generatePdf']);
    Route::get('/{id}',[ContractController::class,'show']);
    Route::put('/{id}',[ContractController::class,'update']);
    Route::delete('/{id}',[ContractController::class,'destroy']);
    Route::get('/tenant/{id}',[ContractController::class,'getCurrentTenantRental']);
});

// billings

Route::prefix('billings')->group(function (){
    Route::get('/',[BillingController::class,'index']);
    Route::get('/rentalBilling/{id}',[BillingController::class,'getFirstBillingByRentalId']);
    Route::get('/export/',[BillingController::class,'export']);
    Route::post('/',[BillingController::class,'createBilling']);
    Route::get('/{id}',[BillingController::class,'show']);
});

// invoices

Route::prefix('invoices')->group(function (){
    Route::get('/',[InvoiceController::class,'index']);
    Route::post('/generate/pdf',[InvoiceController::class,'downloadInvoicePdf']);
    Route::get('/export/',[InvoiceController::class,'export']);
    Route::get('/{id}',[InvoiceController::class,'show']);
    Route::post('/',[InvoiceController::class,'generateInvoiceByBillingId']);
});

// payments

Route::prefix('payments')->group(function (){
    Route::get('/',[PaymentController::class,'index']);
    Route::get('/export/',[PaymentController::class,'export']);
    Route::post('/',[PaymentController::class,'makePaymentByInvoiceId']);
    Route::post('/generate/pdf',[PaymentController::class,'downloadReceiptPdf']);
    Route::get('/{id}',[PaymentController::class,'show']);
    Route::get('/tenant/{id}',[PaymentController::class,'getPaymentHistoryByTenantId']);
});

// payment_histories

Route::prefix('payment_histories')->group(function (){
    Route::get('/',[PaymentHistoryController::class,'index']);
    Route::get('/{id}',[PaymentHistoryController::class,'show']);
    Route::get('/tenant/{id}',[PaymentHistoryController::class,'getPaymentHistoryByTenantId']);
});

// dashboard

Route::prefix('dashboards')->group(function (){
    Route::get('/owners',[DashboardController::class,'getAllOwnerAmount']);
    Route::get('/properties',[DashboardController::class,'getAllBuildingAmount']);
    Route::get('/property-units',[DashboardController::class,'getAllRoomAmount']);
    Route::get('/tenants',[DashboardController::class,'getAllTenantAmount']);
});

// overview report

Route::prefix('overview-reports')->group(function (){
    Route::get('/',[OverviewReport::class,'index']);
});

// payment report

Route::prefix('payment-reports')->group(function (){
    Route::get('/',[PaymentReport::class,'index']);
    Route::get('/export',[PaymentReport::class,'export']);
});

// rental report

Route::prefix('rental-reports')->group(function (){
    Route::get('/',[RentalReportController::class,'index']);
    Route::get('/export',[RentalReportController::class,'export']);
});
// property type

Route::prefix('property-types')->group(function (){
    Route::get('/',[PropertyTypeController::class,'index']);
    Route::post('/',[PropertyTypeController::class,'store']);
    Route::put('/{id}',[PropertyTypeController::class,'update']);
    Route::delete('/{id}',[PropertyTypeController::class,'destroy']);
});

// currency

Route::prefix('currencies')->group(function (){
    Route::get('/{id}',[CurrencyController::class,'show']);
    Route::post('/',[CurrencyController::class,'store']);
    Route::put('/{id}',[CurrencyController::class,'update']);
    Route::delete('/{id}',[CurrencyController::class,'destroy']);
});

// unit
Route::prefix('units')->group(function (){
    Route::post('/',[UnitController::class,'store']);
    Route::put('/{id}',[UnitController::class,'update']);
    Route::delete('/{id}',[UnitController::class,'destroy']);
});

// property type attribute

Route::prefix('property-type-attributes')->group(function (){
    Route::post('/',[PropertyTypeAttributeController::class,'store']);
    Route::put('/{id}',[PropertyTypeAttributeController::class,'update']);
    Route::delete('/{id}',[PropertyTypeAttributeController::class,'destroy']);
});

// Status

Route::prefix('statuses')->group(function (){
    Route::get('/{id}',[StatusController::class,'show']);
    Route::post('/',[StatusController::class,'store']);
    Route::put('/{id}',[StatusController::class,'update']);
    Route::delete('/{id}',[StatusController::class,'destroy']);
});

// Occupations

Route::prefix('occupations')->group(function (){
    Route::get('/',[OccupationController::class,'index']);
    Route::post('/',[OccupationController::class,'store']);
    Route::get('/list', [OccupationController::class, 'list']);
});

//

// get configuration
Route::prefix('configurations')->group(function () {
    Route::get('/', [ConfigurationController::class, 'index']);
});
