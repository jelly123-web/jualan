<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;

// Guest Routes
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        if (\App\Support\AccessControl::allows($user, 'dashboard.view')) {
            return redirect()->route('dashboard');
        }

        if (\App\Support\AccessControl::allows($user, 'buyer.orders')) {
            return redirect()->route('buyer.orders');
        }

        if (\App\Support\AccessControl::allows($user, 'profile.manage')) {
            return redirect()->route('profile.edit');
        }
        
        return redirect()->route('profile.edit');
    }

    return redirect()->route('login');
});

Route::get('/login', [UserController::class, 'showLogin'])->name('login');

Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [UserController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [UserController::class, 'startPasswordReset'])->name('password.email');
Route::get('/reset-password/manual', [UserController::class, 'showManualResetPassword'])->name('password.reset.manual');
Route::post('/reset-password/manual', [UserController::class, 'resetPasswordManually'])->name('password.update.manual');

Route::get('/register', [UserController::class, 'showRegister'])->name('register');

Route::post('/register', [UserController::class, 'register'])->name('register.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [UserController::class, 'showEmailVerificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [UserController::class, 'verifyEmail'])->middleware(['signed'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Link verifikasi baru telah dikirim ke email Anda.');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->middleware('permission:dashboard.view')->name('dashboard');
    
    Route::get('/table-access', [UserController::class, 'tableAccess'])->name('table-access.index');
    Route::post('/table-access', [UserController::class, 'tableAccessUpdate'])->name('table-access.update');

    Route::get('/add-account', [UserController::class, 'addAccount'])->middleware('permission:users.manage')->name('add-account.index');
    Route::post('/add-account', [UserController::class, 'storeAccount'])->middleware('permission:users.manage')->name('add-account.store');
    Route::post('/add-account/{user}/update', [UserController::class, 'updateAccount'])->middleware('permission:users.manage')->name('add-account.update');
    Route::delete('/add-account/{user}', [UserController::class, 'destroyAccount'])->middleware('permission:users.manage')->name('add-account.destroy');

    Route::get('/categories', [UserController::class, 'categories'])->middleware('permission:categories.manage')->name('categories.index');
    Route::post('/categories', [UserController::class, 'categoriesStore'])->middleware('permission:categories.manage')->name('categories.store');
    Route::delete('/categories/{category}', [UserController::class, 'categoriesDestroy'])->middleware('permission:categories.manage')->name('categories.destroy');

    Route::get('/products', [UserController::class, 'products'])->middleware('permission:products.manage')->name('products.index');
    Route::post('/products', [UserController::class, 'productsStore'])->middleware('permission:products.manage')->name('products.store');
    Route::post('/products/{product}/update', [UserController::class, 'productsUpdate'])->middleware('permission:products.manage')->name('products.update');
    Route::delete('/products/{product}', [UserController::class, 'productsDestroy'])->middleware('permission:products.manage')->name('products.destroy');

    Route::get('/orders', [UserController::class, 'orders'])->middleware('permission:orders.manage')->name('orders.index');
    Route::post('/orders/{transaction}/status', [UserController::class, 'ordersUpdateStatus'])->middleware('permission:orders.manage')->name('orders.update-status');
    Route::delete('/orders/bulk-delete', [UserController::class, 'ordersBulkDestroy'])->middleware('permission:orders.manage')->name('orders.bulk-destroy');
    Route::delete('/orders/{transaction}', [UserController::class, 'ordersDestroy'])->middleware('permission:orders.manage')->name('orders.destroy');

    Route::get('/payments', [UserController::class, 'payments'])->middleware('permission:payments.manage')->name('payments.index');
    Route::post('/payments/{transaction}/confirm', [UserController::class, 'paymentsConfirm'])->middleware('permission:payments.manage')->name('payments.confirm');

    Route::get('/stock', [UserController::class, 'stock'])->middleware('permission:stock.manage')->name('stock.index');
    Route::post('/stock/{product}/update', [UserController::class, 'stockUpdate'])->middleware('permission:stock.manage')->name('stock.update');

    Route::get('/reports', [UserController::class, 'reports'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('/reports/print', [UserController::class, 'reportsPrint'])->middleware('permission:reports.view')->name('reports.print');
    Route::get('/reports/export/excel', [UserController::class, 'reportsExportExcel'])->middleware('permission:reports.view')->name('reports.export.excel');
    Route::get('/reports/export/pdf', [UserController::class, 'reportsExportPdf'])->middleware('permission:reports.view')->name('reports.export.pdf');

    Route::get('/profile', [UserController::class, 'profileEdit'])->middleware('permission:profile.manage')->name('profile.edit');
    Route::post('/profile', [UserController::class, 'profileUpdate'])->middleware('permission:profile.manage')->name('profile.update');
    
    Route::get('/settings', [UserController::class, 'settings'])->middleware('permission:settings.manage')->name('settings.index');
    Route::post('/settings', [UserController::class, 'settingsUpdate'])->middleware('permission:settings.manage')->name('settings.update');

    Route::get('/monitoring/transactions', [UserController::class, 'monitoringTransactions'])->middleware('permission:monitoring.transactions')->name('monitoring.transactions');
    Route::get('/monitoring/reports', [UserController::class, 'monitoringReports'])->middleware('permission:monitoring.reports')->name('monitoring.reports');
    Route::get('/monitoring/activity', [UserController::class, 'monitoringActivity'])->middleware('permission:monitoring.activity')->name('monitoring.activity');

    Route::get('/cart', [CartController::class, 'index'])->middleware('permission:cart.access')->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->middleware('permission:cart.access')->name('cart.add');
    Route::post('/cart/buy-now/{product}', [CartController::class, 'buyNow'])->middleware('permission:cart.access')->name('cart.buy-now');
    Route::post('/cart/update', [CartController::class, 'update'])->middleware('permission:cart.access')->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->middleware('permission:cart.access')->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->middleware('permission:cart.access')->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->middleware('permission:cart.access')->name('cart.process-checkout');
    Route::get('/my-orders', [CartController::class, 'myOrders'])->middleware('permission:buyer.orders')->name('buyer.orders');
    Route::get('/my-orders/live', [CartController::class, 'buyerOrdersLive'])->middleware('permission:buyer.orders')->name('buyer.orders.live');

    Route::get('/notifications', [UserController::class, 'getNotifications'])->middleware('permission:notifications.access')->name('notifications.get');
    Route::post('/notifications/read/{id}', [UserController::class, 'markNotificationRead'])->middleware('permission:notifications.access')->name('notifications.read');
});
