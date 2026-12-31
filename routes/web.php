<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StyleCategoryController;
use App\Http\Controllers\StyleOptionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('access')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers & Measurements (all authenticated roles)
    Route::resource('customers', CustomerController::class)->except(['destroy']);
    Route::post('customers/{customer}/measurements', [CustomerController::class, 'storeMeasurement'])->name('customers.measurements.store');

    // Orders (all authenticated roles can view, create, update status)
    Route::resource('orders', OrderController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/orders/{order}/job-card', [OrderController::class, 'jobCard'])->name('orders.job-card');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    // Invoices (all authenticated roles can view)
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/receipt', [InvoiceController::class, 'receipt'])->name('invoices.receipt');

    // Admin & Manager only
    Route::middleware('access:admin,manager')->group(function () {
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        Route::patch('/orders/{order}/assign', [OrderController::class, 'assignStaff'])->name('orders.assign');

        Route::get('/orders/{order}/invoice/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/orders/{order}/invoice', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::post('/invoices/{invoice}/payment', [InvoiceController::class, 'recordPayment'])->name('invoices.payment');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('staff', StaffController::class)->except('show');

        Route::resource('style-categories', StyleCategoryController::class)->except(['show']);
        Route::post('/style-categories/{styleCategory}/options', [StyleOptionController::class, 'store'])->name('style-options.store');
        Route::put('/style-options/{styleOption}', [StyleOptionController::class, 'update'])->name('style-options.update');
        Route::patch('/style-options/{styleOption}/toggle', [StyleOptionController::class, 'toggle'])->name('style-options.toggle');
        Route::delete('/style-options/{styleOption}', [StyleOptionController::class, 'destroy'])->name('style-options.destroy');
    });

    // Admin only
    Route::middleware('access:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
