<?php


use App\Http\Controllers\Api\Admin\V01\AuthController;
use Illuminate\Support\Facades\Route;

// version v01
Route::prefix('v01')->group(function() {
    require_once base_path('routes/tenant/v01/auth.php');
});

// if you have a version on the adding the route prefix
