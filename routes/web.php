<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\TransactionLogController;

Route::get('/', [CashierController::class, 'index'])->name('home');
Route::post('/cashier/process', [CashierController::class, 'processTransaction'])->name('cashier.process')->middleware('auth');
Route::get('/cashier/receipt/{id}', [CashierController::class, 'getReceipt'])->name('cashier.receipt')->middleware('auth');
Route::get('/cashier/recent-transactions', [CashierController::class, 'getRecentTransactions'])->name('cashier.recent')->middleware('auth');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login_process'])->name('login.process');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'register_process'])->name('register.process');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::prefix('dashboard')->middleware('auth')->group(function () {
    Route::resource('profiles', ProfileController::class);
    Route::resource('users', UserController::class);
    Route::post('/users/bulk-delete', [UserController::class, 'bulk_delete'])->name('users.bulk_delete');
    Route::resource('roles', RoleController::class);
    Route::post('/roles/bulk-delete', [RoleController::class, 'bulk_delete'])->name('roles.bulk_delete');
    Route::resource('permissions', PermissionController::class);
    Route::post('/permissions/bulk-delete', [PermissionController::class, 'bulk_delete'])->name('permissions.bulk_delete');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/update-all', [SettingController::class, 'update_all'])->name('settings.update_all');

    // Transaction Log
    Route::middleware(['can:transactions index'])->prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionLogController::class, 'index'])->name('index');

        Route::middleware(['can:reports export'])->group(function () {
            Route::get('/export', [TransactionLogController::class, 'export'])->name('export');
        });

        Route::middleware(['can:reports view'])->group(function () {
            Route::get('/report/daily', [TransactionLogController::class, 'dailyReport'])->name('daily-report');
        });

        Route::middleware(['can:transactions void'])->group(function () {
            Route::post('/{transaction}/void', [TransactionLogController::class, 'void'])->name('void');
        });

        Route::get('/{transaction}', [TransactionLogController::class, 'show'])->name('show');
    });

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Product Management
    Route::resource('products', ProductController::class);



    Route::get('/storage/{file}', [StorageController::class, 'StorageImageServe'])
        ->name('storage.file')
        ->where('file', '.*');
});
