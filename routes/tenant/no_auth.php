<?php

use Illuminate\Support\Facades\Route;

// version v01
Route::prefix('v01')->group(function() {
    require_once base_path('routes/tenant/v01/no_auth.php');
});
