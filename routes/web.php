<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\OwnerReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login - hanya bisa diakses kalau BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout - hanya bisa diakses kalau SUDAH login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard - semua role bisa akses, isinya beda-beda tergantung role
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::resource('branches', BranchController::class)
    ->middleware('auth');
    
Route::resource('employees', EmployeeController::class)
    ->middleware('auth');

Route::resource('products', ProductController::class)
    ->middleware('auth');


//report owner bisa diakses oleh semua role, tapi isinya beda-beda tergantung role
Route::get(
    '/owner/reports',
    [OwnerReportController::class, 'index']
)->name('owner.reports');

// Manager bisa lihat dashboard, transaksi, stok, pegawai, dan laporan semua cabang
    Route::middleware('auth')->group(function () {

    Route::get('/manager/dashboard',
        [ManagerController::class, 'dashboard'])
        ->name('manager.dashboard');

    Route::get('/manager/transactions',
        [ManagerController::class, 'transactions'])
        ->name('manager.transactions');

    Route::get('/manager/stocks',
        [ManagerController::class, 'stocks'])
        ->name('manager.stocks');

    Route::get('/manager/employees',
        [ManagerController::class, 'employees'])
        ->name('manager.employees');

    Route::get('/manager/reports',
        [ManagerController::class, 'reports'])
        ->name('manager.reports');

});

//Kasir bisa lihat dashboard, transaksi, tapi gak bisa lihat stok, pegawai, dan laporan
Route::get(
    '/cashier/dashboard',
    [CashierController::class,'dashboard']
)->name('cashier.dashboard');

Route::get(
    '/cashier/transaction',
    [CashierController::class,'create']
)->name('cashier.transaction');

Route::post(
    '/cashier/store',
    [CashierController::class,'store']
)->name('cashier.store');

//Warehouse bisa lihat dashboard, stok, barang masuk, barang keluar, tapi gak bisa lihat transaksi, pegawai, dan laporan
Route::middleware('auth')->group(function () {

    Route::get(
        '/warehouse/dashboard',
        [WarehouseController::class, 'dashboard']
    )->name('warehouse.dashboard');

    Route::get(
        '/warehouse/stocks',
        [WarehouseController::class, 'stocks']
    )->name('warehouse.stocks');

    Route::get(
        '/warehouse/stocks_in',
        [WarehouseController::class, 'stockIn']
    )->name('warehouse.stocks_in');

    Route::post(
        '/warehouse/stocks_in',
        [WarehouseController::class, 'storeStockIn']
    );

    Route::get(
        '/warehouse/stocks_out',
        [WarehouseController::class, 'stockOut']
    )->name('warehouse.stocks_out');

    Route::post(
        '/warehouse/stocks_out',
        [WarehouseController::class, 'storeStockOut']
    );
});

//Supervisor bisa lihat dashboard, transaksi, tapi gak bisa lihat stok, pegawai, dan laporan
Route::middleware('auth')->group(function () {

    Route::get(
        '/supervisor/dashboard',
        [SupervisorController::class, 'dashboard']
    )->name('supervisor.dashboard');

    Route::get(
        '/supervisor/transactions',
        [SupervisorController::class, 'transactions']
    )->name('supervisor.transactions');

    Route::get(
        '/supervisor/reports',
        [SupervisorController::class,'reports']
    )->name('supervisor.reports');

});

