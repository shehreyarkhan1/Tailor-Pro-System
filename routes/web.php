<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffPayoutController;
use App\Http\Controllers\StyleCategoryController;
use App\Http\Controllers\StyleOptionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Public order tracking page (no login required)
Route::get('/track/{token}', [OrderTrackingController::class, 'show'])->name('orders.track');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('access')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers & Measurements
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('permission:customers.view')->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->middleware('permission:customers.manage')->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('permission:customers.manage')->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:customers.view')->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('permission:customers.manage')->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('permission:customers.manage')->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('permission:customers.delete')->name('customers.destroy');
    Route::post('/customers/{customer}/measurements', [CustomerController::class, 'storeMeasurement'])->middleware('permission:customers.manage')->name('customers.measurements.store');

    // Orders & Job Cards
    Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->middleware('permission:orders.create')->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->middleware('permission:orders.create')->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('permission:orders.view')->name('orders.show');
    Route::get('/orders/{order}/job-card', [OrderController::class, 'jobCard'])->middleware('permission:orders.view')->name('orders.job-card');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->middleware('permission:orders.edit')->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->middleware('permission:orders.edit')->name('orders.update');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware('permission:orders.delete')->name('orders.destroy');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->middleware('permission:orders.status')->name('orders.status');
    Route::patch('/orders/{order}/assign', [OrderController::class, 'assignStaff'])->middleware('permission:orders.assign')->name('orders.assign');

    // Invoices & Payments
    Route::get('/invoices', [InvoiceController::class, 'index'])->middleware('permission:invoices.view')->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->middleware('permission:invoices.view')->name('invoices.show');
    Route::get('/invoices/{invoice}/receipt', [InvoiceController::class, 'receipt'])->middleware('permission:invoices.view')->name('invoices.receipt');
    Route::get('/orders/{order}/invoice/create', [InvoiceController::class, 'create'])->middleware('permission:invoices.manage')->name('invoices.create');
    Route::post('/orders/{order}/invoice', [InvoiceController::class, 'store'])->middleware('permission:invoices.manage')->name('invoices.store');
    Route::post('/invoices/{invoice}/payment', [InvoiceController::class, 'recordPayment'])->middleware('permission:payments.record')->name('invoices.payment');
    Route::delete('/payments/{payment}', [InvoiceController::class, 'destroyPayment'])->middleware('permission:payments.delete')->name('invoices.payments.destroy');

    // Reports & CSV Exports
    Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('/exports/customers', [ExportController::class, 'customers'])->middleware('permission:exports.download')->name('exports.customers');
    Route::get('/exports/orders', [ExportController::class, 'orders'])->middleware('permission:exports.download')->name('exports.orders');
    Route::get('/exports/invoices', [ExportController::class, 'invoices'])->middleware('permission:exports.download')->name('exports.invoices');

    // Staff & Karigar Payouts
    Route::middleware('permission:staff.manage')->group(function () {
        Route::resource('staff', StaffController::class)->except('show');
    });
    Route::get('/staff-payouts', [StaffPayoutController::class, 'index'])->middleware('permission:payouts.manage')->name('staff-payouts.index');
    Route::post('/staff-payouts', [StaffPayoutController::class, 'store'])->middleware('permission:payouts.manage')->name('staff-payouts.store');
    Route::delete('/staff-payouts/{staffPayout}', [StaffPayoutController::class, 'destroy'])->middleware('permission:payouts.delete')->name('staff-payouts.destroy');

    // Style Categories & Options
    Route::middleware('permission:styles.manage')->group(function () {
        Route::resource('style-categories', StyleCategoryController::class)->except(['show']);
        Route::post('/style-categories/{styleCategory}/options', [StyleOptionController::class, 'store'])->name('style-options.store');
        Route::put('/style-options/{styleOption}', [StyleOptionController::class, 'update'])->name('style-options.update');
        Route::patch('/style-options/{styleOption}/toggle', [StyleOptionController::class, 'toggle'])->name('style-options.toggle');
        Route::delete('/style-options/{styleOption}', [StyleOptionController::class, 'destroy'])->name('style-options.destroy');
    });

    // Administration
    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
    Route::middleware('permission:roles.manage')->group(function () {
        Route::resource('roles', RoleController::class)->except('show');
    });
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity_logs.view')->name('activity-logs.index');
    Route::get('/settings', [SettingController::class, 'edit'])->middleware('permission:settings.manage')->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->middleware('permission:settings.manage')->name('settings.update');
});
