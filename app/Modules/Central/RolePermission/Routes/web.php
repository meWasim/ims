<?php

use App\Modules\Central\RolePermission\Controllers\Web\RolePermissionController;
use App\Modules\Central\RolePermission\Livewire\RolePermissionIndex;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {

    Route::get(
        'role-permissions',
        RolePermissionIndex::class
    )->name('role-permissions.index');

    Route::get(
        'role-permissions/create',
        [RolePermissionController::class, 'create']
    )->name('role-permissions.create');

    Route::post(
        'role-permissions',
        [RolePermissionController::class, 'store']
    )->name('role-permissions.store');

    Route::get(
        'role-permissions/{id}',
        [RolePermissionController::class, 'show']
    )->name('role-permissions.show');

    Route::get(
        'role-permissions/{id}/edit',
        [RolePermissionController::class, 'edit']
    )->name('role-permissions.edit');

    Route::put(
        'role-permissions/{id}',
        [RolePermissionController::class, 'update']
    )->name('role-permissions.update');

    Route::delete(
        'role-permissions/{id}',
        [RolePermissionController::class, 'destroy']
    )->name('role-permissions.destroy');
});
