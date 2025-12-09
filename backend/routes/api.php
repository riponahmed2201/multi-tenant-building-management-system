<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\BillCategoryController;
use App\Http\Controllers\BillController;

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
});

Route::group(['middleware' => ['api', 'auth:api']], function() {
    // Admin Routes
    Route::group(['middleware' => 'role:admin', 'prefix' => 'admin'], function() {
        Route::post('owners', [AdminController::class, 'storeOwner']);
        Route::get('owners', [AdminController::class, 'indexOwners']);
        Route::post('tenants', [AdminController::class, 'storeTenant']);
        Route::post('buildings/{building}/assign-tenant', [AdminController::class, 'assignTenant']);
    });

    // House Owner Routes
    Route::group(['middleware' => 'role:owner', 'prefix' => 'owner'], function() {
        Route::apiResource('buildings', BuildingController::class);
        Route::apiResource('flats', FlatController::class);
        Route::apiResource('bill-categories', BillCategoryController::class);
        Route::apiResource('bills', BillController::class);
    });
    
    // Tenant Routes (Basic read-only)
    Route::group(['middleware' => 'role:tenant', 'prefix' => 'tenant'], function() {
        Route::get('flats', [FlatController::class, 'index']); // Should only see their own
        Route::get('bills', [BillController::class, 'index']); // Should only see their own
    });
});
