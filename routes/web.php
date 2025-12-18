<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DataMasterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LikeController;

// ─────────────────────────────────────────────
// Landing Page
// ─────────────────────────────────────────────
Route::get('/', function () {
    return view('landing');
})->name('landing');

// ─────────────────────────────────────────────
// Auth Routes (Login, Register, Logout)
// ─────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─────────────────────────────────────────────
// Protected Routes
// ─────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // ──────────────── DataTables ROUTE PENTING ────────────────
    Route::get('/products-data', [ProductController::class, 'getData'])->name('products.data');

    // PRODUCT CRUD (without index - replaced by admin products)
    Route::resource('products', ProductController::class)->except(['index']);
    Route::get('/products', [AdminController::class, 'products'])->name('products.index'); // ← Ditambahkan
    Route::post('/products/{product}/like', [ProductController::class, 'like'])->name('products.like');
    Route::get('/favorites', [ProductController::class, 'favorites'])->name('products.favorites');
    Route::get('/products-export', [ProductController::class, 'export'])->name('products.export');
    Route::patch('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete');

    // TRANSACTIONS CRUD
    Route::get('/transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::resource('transactions', TransactionController::class);
    Route::patch('/transactions/{id}/restore', [TransactionController::class, 'restore'])->name('transactions.restore');
    Route::delete('/transactions/{id}/force-delete', [TransactionController::class, 'forceDelete'])->name('transactions.force-delete');
    // TAMBAHKAN INI UNTUK PEMBATALAN
    Route::post('/transactions/{id}/cancel', [TransactionController::class, 'cancel'])->name('transactions.cancel');

    // DATA MASTER CRUD
    Route::resource('data-master', DataMasterController::class);
    Route::get('/data-master-export', [DataMasterController::class, 'export'])->name('data-master.export');
    Route::post('/data-master-import', [DataMasterController::class, 'import'])->name('data-master.import');
    Route::patch('/data-master/{id}/restore', [DataMasterController::class, 'restore'])->name('data-master.restore');
    Route::delete('/data-master/{id}/force-delete', [DataMasterController::class, 'forceDelete'])->name('data-master.force-delete');

    // CART ROUTES
    Route::get('/carts', [CartController::class, 'index'])->name('carts.index');
    Route::post('/carts', [CartController::class, 'store'])->name('carts.store');
    Route::delete('/carts/{id}', [CartController::class, 'destroy'])->name('carts.destroy'); // Untuk hapus sementara
    Route::patch('/carts/{id}/restore', [CartController::class, 'restore'])->name('carts.restore');
    Route::delete('/carts/{id}/force-delete', [CartController::class, 'forceDelete'])->name('carts.force-delete');
    Route::post('/carts/checkout', [CartController::class, 'checkout'])->name('carts.checkout');

    // LIKE ROUTES
    Route::resource('likes', LikeController::class);
    Route::post('/likes/toggle', [LikeController::class, 'toggle'])->name('likes.toggle');
    Route::patch('/likes/{id}/restore', [LikeController::class, 'restore'])->name('likes.restore');
    Route::delete('/likes/{id}/force-delete', [LikeController::class, 'forceDelete'])->name('likes.force-delete');

    // USER TRANSACTIONS (Sudah diperbaiki: middleware auth saja, bukan role:user)
    Route::prefix('user')->name('users.')->middleware(['auth'])->group(function () {
        Route::get('/transactions', [TransactionController::class, 'userIndex'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'userShow'])->name('transactions.show');
        Route::patch('/transactions/{transaction}/cancel', [TransactionController::class, 'userCancel'])->name('transactions.cancel');
    });

    // USER Home
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

// ─────────────────────────────────────────────
// ADMIN ROUTES
// ─────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/export-sales', [AdminController::class, 'exportSales'])->name('admin.export-sales');

    // USER MANAGEMENT
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.updateUserRole');
    Route::patch('/admin/users/{id}/restore', [AdminController::class, 'restoreUser'])->name('admin.users.restore');
    Route::delete('/admin/users/{id}/force-delete', [AdminController::class, 'forceDeleteUser'])->name('admin.users.force-delete');

    // PRODUCT MANAGEMENT
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::patch('/admin/products/{id}/restore', [AdminController::class, 'restoreProduct'])->name('admin.products.restore');
    Route::delete('/admin/products/{id}/force-delete', [AdminController::class, 'forceDeleteProduct'])->name('admin.products.force-delete');

    // TRANSACTION MANAGEMENT
    Route::get('/admin/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
    Route::delete('/admin/transactions/{id}', [AdminController::class, 'destroyTransaction'])->name('admin.transactions.destroy');
    Route::patch('/admin/transactions/{id}/restore', [AdminController::class, 'restoreTransaction'])->name('admin.transactions.restore');
    Route::delete('/admin/transactions/{id}/force-delete', [AdminController::class, 'forceDeleteTransaction'])->name('admin.transactions.force-delete');
});

// ─────────────────────────────────────────────
// USER ROUTES
// ─────────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('dashboard.user');
    })->name('user.dashboard');
});