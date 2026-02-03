<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BulkOperationController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotherAccountController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth:admin'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tasks', [DashboardController::class, 'tasks'])->name('tasks');

    // Accounts
    Route::prefix('accounts')->name('accounts.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/import', [AccountController::class, 'importForm'])->name('import');
        Route::post('/import', [AccountController::class, 'import'])->name('import.store');
        Route::get('/{account}', [AccountController::class, 'show'])->name('show');

        // Activation
        Route::get('/{account}/activate', [AccountController::class, 'activateForm'])->name('activate');
        Route::post('/{account}/activate', [AccountController::class, 'activate'])->name('activate.store');

        // Transfer
        Route::get('/{account}/transfer', [AccountController::class, 'transferForm'])->name('transfer');
        Route::post('/{account}/transfer', [AccountController::class, 'transfer'])->name('transfer.store');

        // State Changes
        Route::post('/{account}/expire', [AccountController::class, 'expire'])->name('expire');
        Route::post('/{account}/cooldown', [AccountController::class, 'cooldown'])->name('cooldown');
        Route::post('/{account}/return-to-raw', [AccountController::class, 'returnToRaw'])->name('return-to-raw');
        Route::post('/{account}/ban', [AccountController::class, 'ban'])->name('ban');
        Route::delete('/{account}', [AccountController::class, 'destroy'])->name('destroy');

        // Extend
        Route::get('/{account}/extend', [AccountController::class, 'extendForm'])->name('extend');
        Route::post('/{account}/extend', [AccountController::class, 'extend'])->name('extend.store');
    });

    // Mother Accounts
    Route::prefix('mothers')->name('mothers.')->group(function () {
        Route::get('/', [MotherAccountController::class, 'index'])->name('index');
        Route::get('/create', [MotherAccountController::class, 'create'])->name('create');
        Route::post('/', [MotherAccountController::class, 'store'])->name('store');
        Route::get('/{mother}', [MotherAccountController::class, 'show'])->name('show');
        Route::put('/{mother}', [MotherAccountController::class, 'update'])->name('update');
        Route::post('/{mother}/ban', [MotherAccountController::class, 'ban'])->name('ban');
        Route::post('/{mother}/archive', [MotherAccountController::class, 'archive'])->name('archive');
        Route::delete('/{mother}', [MotherAccountController::class, 'destroy'])->name('destroy');
    });

    // Buyers
    Route::prefix('buyers')->name('buyers.')->group(function () {
        Route::get('/', [BuyerController::class, 'index'])->name('index');
        Route::get('/create', [BuyerController::class, 'create'])->name('create');
        Route::post('/', [BuyerController::class, 'store'])->name('store');
        Route::get('/{buyer}', [BuyerController::class, 'show'])->name('show');
        Route::get('/{buyer}/edit', [BuyerController::class, 'edit'])->name('edit');
        Route::put('/{buyer}', [BuyerController::class, 'update'])->name('update');
        Route::delete('/{buyer}', [BuyerController::class, 'destroy'])->name('destroy');
    });

    // Bulk Operations
    Route::prefix('bulk')->name('bulk.')->group(function () {
        Route::get('/', [BulkOperationController::class, 'index'])->name('index');
        Route::post('/transfer', [BulkOperationController::class, 'bulkTransfer'])->name('transfer');
        Route::post('/expire', [BulkOperationController::class, 'bulkExpire'])->name('expire');
        Route::post('/cooldown', [BulkOperationController::class, 'bulkCooldown'])->name('cooldown');
        Route::post('/checklist', [BulkOperationController::class, 'removalChecklist'])->name('checklist');
    });

    // Alerts
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
        Route::post('/{alert}/resolve', [AlertController::class, 'resolve'])->name('resolve');
        Route::post('/bulk-resolve', [AlertController::class, 'bulkResolve'])->name('bulk-resolve');
        Route::post('/refresh', [AlertController::class, 'refresh'])->name('refresh');
    });

    // Admin Only Routes
    Route::middleware([CheckRole::class . ':super_admin'])->group(function () {
        // Admin Management
        Route::prefix('admins')->name('admins.')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::get('/create', [AdminController::class, 'create'])->name('create');
            Route::post('/', [AdminController::class, 'store'])->name('store');
            Route::get('/{admin}/edit', [AdminController::class, 'edit'])->name('edit');
            Route::put('/{admin}', [AdminController::class, 'update'])->name('update');
            Route::post('/{admin}/toggle', [AdminController::class, 'toggleActive'])->name('toggle');
            Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
        });

        // Backups
        Route::prefix('backups')->name('backups.')->group(function () {
            Route::get('/', [BackupController::class, 'index'])->name('index');
            Route::post('/', [BackupController::class, 'create'])->name('create');
            Route::get('/{backup}/download', [BackupController::class, 'download'])->name('download');
        });
    });
});
