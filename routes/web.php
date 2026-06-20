<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ManagerController;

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