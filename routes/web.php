<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// المواد (Items)
Route::resource('items', ItemController::class);

// الحركات (Transactions)
Route::resource('transactions', TransactionController::class);

// الطلبات (Requests)
Route::resource('requests', RequestController::class);
Route::get('/requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
Route::get('/requests/{id}/reject', [RequestController::class, 'reject'])->name('requests.reject');

// الموردين (Suppliers)
Route::resource('suppliers', SupplierController::class);

// المخازن (Stores)
Route::resource('stores', StoreController::class);