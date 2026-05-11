<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QrCodeController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/menu/{token}', [QrCodeController::class, 'menuPage'])->name('menu.page');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.attempt');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])
        ->middleware('throttle:6,1')
        ->name('admin.login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/payment-methods', [PageController::class, 'paymentMethods'])->name('payment.methods');

Route::middleware('auth')->group(function () {
    Route::get('/home', [QrCodeController::class, 'index'])->name('home');
    Route::get('/app', [QrCodeController::class, 'index'])->name('app');
    Route::get('/account', [PageController::class, 'account'])->name('account');
    Route::post('/account/profile', [PageController::class, 'updateAccount'])->name('account.profile.update');
    Route::post('/account/password', [PageController::class, 'updatePassword'])->name('account.password.update');
    Route::post('/account/security', [PageController::class, 'updateSecurity'])->name('account.security.update');
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/profile', [BillingController::class, 'updateProfile'])->name('billing.profile.update');
    Route::post('/billing/requests', [BillingController::class, 'requestPlanChange'])
        ->middleware('throttle:8,1')
        ->name('billing.requests.store');
    Route::post('/billing/requests/{planChangeRequest}/receipt', [BillingController::class, 'submitReceipt'])
        ->middleware('throttle:8,1')
        ->name('billing.requests.receipt');
    Route::get('/billing/requests/{planChangeRequest}/receipt', [BillingController::class, 'viewReceipt'])
        ->middleware('throttle:20,1')
        ->name('billing.requests.receipt.view');
    Route::get('/billing/requests/{planChangeRequest}/receipt/download', [BillingController::class, 'downloadReceipt'])
        ->middleware('throttle:20,1')
        ->name('billing.requests.receipt.download');
    Route::post('/billing/requests/{planChangeRequest}/cancel', [BillingController::class, 'cancel'])
        ->middleware('throttle:8,1')
        ->name('billing.requests.cancel');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/plan-requests', [BillingController::class, 'adminIndex'])->name('admin.plan-requests.index');
        Route::post('/admin/plan-requests/{planChangeRequest}/approve', [BillingController::class, 'approve'])->name('admin.plan-requests.approve');
        Route::post('/admin/plan-requests/{planChangeRequest}/reject', [BillingController::class, 'reject'])->name('admin.plan-requests.reject');
    });

    Route::post('/save-qr', [QrCodeController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('qr.store');
    Route::get('/qr-analytics', [QrCodeController::class, 'analytics'])->name('qr.analytics');
    Route::get('/qr-history/export/csv', [QrCodeController::class, 'exportCsv'])->name('qr.history.export.csv');
    Route::post('/qr-history/bulk-delete', [QrCodeController::class, 'bulkDestroy'])->name('qr.bulk-destroy');
    Route::post('/qr-history/{qrCode}/duplicate', [QrCodeController::class, 'duplicate'])->name('qr.duplicate');
    Route::post('/qr-history/{qrCode}/archive', [QrCodeController::class, 'archive'])->name('qr.archive');
    Route::get('/qr-history', [QrCodeController::class, 'history'])->name('qr.history');
    Route::delete('/qr-history/{qrCode}', [QrCodeController::class, 'destroy'])->name('qr.destroy');
});
