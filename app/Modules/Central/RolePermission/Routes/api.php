<?php

use App\Modules\Central\RolePermission\Controllers\Api\RolePermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')
    ->middleware('auth:sanctum')
    ->name('api.')
    ->group(function () {

        Route::apiResource(
            'role-permissions',
            RolePermissionController::class
        );

    });
