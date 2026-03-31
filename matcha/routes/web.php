<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;

// Guest Routes
Route::get('/', function () {
    return view('auth.login'); 
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [UserController::class, 'register'])->name('register.post');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // User Management (Super Admin Only)
    Route::get('/add-account', [UserController::class, 'addAccount'])->name('add-account.index');
    Route::post('/add-account', [UserController::class, 'storeAccount'])->name('add-account.store');
    Route::post('/add-account/{user}/update', [UserController::class, 'updateAccount'])->name('add-account.update');
    Route::delete('/add-account/{user}', [UserController::class, 'destroyAccount'])->name('add-account.destroy');

    // Category Management
    Route::get('/categories', [UserController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [UserController::class, 'categoriesStore'])->name('categories.store');
    Route::delete('/categories/{category}', [UserController::class, 'categoriesDestroy'])->name('categories.destroy');

    // Product Management
    Route::get('/products', [UserController::class, 'products'])->name('products.index');
    Route::post('/products', [UserController::class, 'productsStore'])->name('products.store');
    Route::post('/products/{product}/update', [UserController::class, 'productsUpdate'])->name('products.update');
    Route::delete('/products/{product}', [UserController::class, 'productsDestroy'])->name('products.destroy');

    // Order Management
    Route::get('/orders', [UserController::class, 'orders'])->name('orders.index');
    Route::post('/orders/{transaction}/status', [UserController::class, 'ordersUpdateStatus'])->name('orders.update-status');

    Route::get('/payments', [UserController::class, 'payments'])->name('payments.index');
    Route::post('/payments/{transaction}/confirm', [UserController::class, 'paymentsConfirm'])->name('payments.confirm');

    Route::get('/stock', [UserController::class, 'stock'])->name('stock.index');
    Route::post('/stock/{product}/update', [UserController::class, 'stockUpdate'])->name('stock.update');

    Route::get('/reports', [UserController::class, 'reports'])->name('reports.index');

    // Profile Management
    Route::get('/profile', [UserController::class, 'profileEdit'])->name('profile.edit');
    Route::post('/profile', [UserController::class, 'profileUpdate'])->name('profile.update');
    
    // Settings
    Route::get('/settings', [UserController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [UserController::class, 'settingsUpdate'])->name('settings.update');

    // Monitoring Routes (Super Admin)
    Route::get('/monitoring/transactions', [UserController::class, 'monitoringTransactions'])->name('monitoring.transactions');
    Route::get('/monitoring/reports', [UserController::class, 'monitoringReports'])->name('monitoring.reports');
    Route::get('/monitoring/activity', [UserController::class, 'monitoringActivity'])->name('monitoring.activity');

    // Cart & Buyer Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('cart.process-checkout');
    Route::get('/my-orders', [CartController::class, 'myOrders'])->name('buyer.orders');

    // Notifications
    Route::get('/notifications', [UserController::class, 'getNotifications'])->name('notifications.get');
    Route::post('/notifications/read/{id}', [UserController::class, 'markNotificationRead'])->name('notifications.read');
});
