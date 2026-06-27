<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Routes للمصادقة (متاحة للجميع)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes محمية (تتطلب تسجيل دخول)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard (للجميع)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // المواد (Items)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');
    
    Route::middleware(['role:Storekeeper,Manager'])->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');
    });
    
    Route::middleware(['role:Manager'])->group(function () {
        Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');
    });

    // الحركات (Transactions)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    Route::middleware(['role:Storekeeper,Manager'])->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    });

    // الطلبات (Requests)
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    
    Route::middleware(['role:Department'])->group(function () {
        Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
    });
    
    Route::middleware(['role:Manager'])->group(function () {
        Route::get('/requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
        Route::get('/requests/{id}/reject', [RequestController::class, 'reject'])->name('requests.reject');
    });

    // الموردين (Suppliers)
    Route::middleware(['role:Storekeeper,Manager'])->group(function () {
        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    });
    
    Route::middleware(['role:Manager'])->group(function () {
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });

// =====================================================
// ===== Routes للمخازن (Stores) - نسخة نهائية =====
// =====================================================

// عرض قائمة المخازن
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');

// عرض صفحة إضافة مخزن جديد
Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');

// حفظ مخزن جديد
Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');

// عرض تفاصيل مخزن
Route::get('/stores/{id}', [StoreController::class, 'show'])->name('stores.show');

// عرض صفحة تعديل مخزن
Route::get('/stores/{id}/edit', [StoreController::class, 'edit'])->name('stores.edit');

// تحديث مخزن
Route::put('/stores/{id}', [StoreController::class, 'update'])->name('stores.update');

// حذف مخزن
Route::delete('/stores/{id}', [StoreController::class, 'destroy'])->name('stores.destroy');
Route::get('/stores/create-test', function () {
    return view('stores.create');
});
Route::get('/test', function () {
    return "✅ الـ Routes تعمل بشكل صحيح!";
});
});