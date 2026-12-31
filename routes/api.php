<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\CustomerApiController;
use App\Http\Controllers\Api\V1\InvoiceApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\StaffApiController;
use App\Http\Controllers\Api\V1\StyleCategoryApiController;
use App\Http\Controllers\Api\V1\TrackingApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public endpoints (no authentication required)
    Route::get('/track/{token}', [TrackingApiController::class, 'show'])->name('orders.track');
    Route::post('/login', [AuthApiController::class, 'login'])->name('auth.login');

    // Protected mobile/API endpoints (Laravel Sanctum Bearer Token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('auth.me');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('auth.logout');
        // Customers & Measurements
        Route::get('/customers', [CustomerApiController::class, 'index'])->middleware('permission:customers.view');
        Route::post('/customers', [CustomerApiController::class, 'store'])->middleware('permission:customers.manage');
        Route::get('/customers/{customer}', [CustomerApiController::class, 'show'])->middleware('permission:customers.view');
        Route::put('/customers/{customer}', [CustomerApiController::class, 'update'])->middleware('permission:customers.manage');
        Route::delete('/customers/{customer}', [CustomerApiController::class, 'destroy'])->middleware('permission:customers.delete');
        Route::post('/customers/{customer}/measurements', [CustomerApiController::class, 'storeMeasurement'])->middleware('permission:customers.manage');

        // Orders
        Route::get('/orders', [OrderApiController::class, 'index'])->middleware('permission:orders.view');
        Route::post('/orders', [OrderApiController::class, 'store'])->middleware('permission:orders.create');
        Route::get('/orders/{order}', [OrderApiController::class, 'show'])->middleware('permission:orders.view');
        Route::put('/orders/{order}', [OrderApiController::class, 'update'])->middleware('permission:orders.edit');
        Route::patch('/orders/{order}/status', [OrderApiController::class, 'updateStatus'])->middleware('permission:orders.status');
        Route::patch('/orders/{order}/assign', [OrderApiController::class, 'assignStaff'])->middleware('permission:orders.assign');
        Route::delete('/orders/{order}', [OrderApiController::class, 'destroy'])->middleware('permission:orders.delete');

        // Invoices & Payments
        Route::get('/invoices', [InvoiceApiController::class, 'index'])->middleware('permission:invoices.view');
        Route::post('/orders/{order}/invoice', [InvoiceApiController::class, 'store'])->middleware('permission:invoices.manage');
        Route::get('/invoices/{invoice}', [InvoiceApiController::class, 'show'])->middleware('permission:invoices.view');
        Route::post('/invoices/{invoice}/payments', [InvoiceApiController::class, 'recordPayment'])->middleware('permission:payments.record');
        Route::delete('/payments/{payment}', [InvoiceApiController::class, 'destroyPayment'])->middleware('permission:payments.delete');

        // Reference Data (for mobile app dropdowns & style configurator)
        Route::get('/style-categories', [StyleCategoryApiController::class, 'index'])->middleware('permission:orders.view');
        Route::get('/staff', [StaffApiController::class, 'index'])->middleware('permission:orders.view');
    });
});
