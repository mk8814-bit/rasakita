<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Show Landing Page at root
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function() {
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// ===== PELANGGAN ROUTES =====
Route::middleware(['auth', RoleMiddleware::class . ':pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganController::class, 'dashboard'])->name('dashboard');
    Route::post('/favorite/{menu}', [PelangganController::class, 'toggleFavorite'])->name('favorite.toggle');
    Route::get('/favorites', [PelangganController::class, 'favorites'])->name('favorites');
    Route::get('/cart', [PelangganController::class, 'cart'])->name('cart');
    Route::post('/cart/add/{menu}', [PelangganController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/update/{id}', [PelangganController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [PelangganController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [PelangganController::class, 'placeOrder'])->name('checkout.post');
    Route::get('/payment/{order}', [PelangganController::class, 'payment'])->name('payment');
    Route::post('/payment/{order}/callback', [PelangganController::class, 'paymentCallback'])->name('payment.callback');
    Route::get('/payment/{order}/success', [PelangganController::class, 'paymentSuccess'])->name('payment.success');
    Route::post('/payment/{order}/upload-proof', [PelangganController::class, 'uploadPaymentProof'])->name('payment.upload_proof');
    Route::get('/payment/{order}/thankyou', [PelangganController::class, 'paymentThankyou'])->name('payment.thankyou');
    Route::get('/orders', [PelangganController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [PelangganController::class, 'orderDetail'])->name('orders.detail');
    Route::post('/orders/{order}/review', [PelangganController::class, 'submitReview'])->name('orders.review');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/payments/{payment}/approve', [AdminController::class, 'approvePayment'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [AdminController::class, 'exportReport'])->name('reports.export');
});

// ===== KARYAWAN ROUTES =====
Route::middleware(['auth', RoleMiddleware::class . ':karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanController::class, 'dashboard'])->name('dashboard');
    Route::patch('/orders/{order}/status', [KaryawanController::class, 'updateStatus'])->name('orders.status');
    Route::get('/order-history', [KaryawanController::class, 'orderHistory'])->name('orders.history');
});

// ===== SUPERADMIN ROUTES =====
Route::middleware(['auth', RoleMiddleware::class . ':superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // User management
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::post('/users', [SuperAdminController::class, 'createUser'])->name('users.store');
    Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [SuperAdminController::class, 'deleteUser'])->name('users.delete');

    // Menu management
    Route::get('/menus', [SuperAdminController::class, 'menus'])->name('menus');
    Route::post('/menus', [SuperAdminController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menus/{menu}', [SuperAdminController::class, 'updateMenu'])->name('menus.update');
    Route::patch('/menus/{menu}/toggle', [SuperAdminController::class, 'toggleMenuAvailability'])->name('menus.toggle');
    Route::delete('/menus/{menu}', [SuperAdminController::class, 'deleteMenu'])->name('menus.delete');

    // Category management
    Route::get('/categories', [SuperAdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [SuperAdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [SuperAdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [SuperAdminController::class, 'deleteCategory'])->name('categories.delete');

    // Table management
    Route::get('/tables', [SuperAdminController::class, 'tables'])->name('tables');
    Route::post('/tables', [SuperAdminController::class, 'storeTable'])->name('tables.store');
    Route::put('/tables/{table}', [SuperAdminController::class, 'updateTable'])->name('tables.update');
    Route::delete('/tables/{table}', [SuperAdminController::class, 'deleteTable'])->name('tables.delete');

    // Settings
    Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [SuperAdminController::class, 'updateSettings'])->name('settings.update');
});
