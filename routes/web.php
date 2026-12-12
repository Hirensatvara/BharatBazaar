<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Vendor;
use App\Http\Controllers\VendorStoreController;
use App\Http\Controllers\Webhook\RazorpayWebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Razorpay Server-to-Server Webhook (CSRF exempt in bootstrap/app.php)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/razorpay', RazorpayWebhookController::class)->name('webhooks.razorpay');

/*
|--------------------------------------------------------------------------
| Landing Page — Redirects guests to login
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'landing'])->name('home');

/*
|--------------------------------------------------------------------------
| Protected Storefront & Browsing Routes (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Product Browsing
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/shop/{slug}', [VendorStoreController::class, 'show'])->name('vendor.store');

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout & Razorpay Payment Gateway
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment/{orderNumber}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment/{orderNumber}/verify', [CheckoutController::class, 'verifyPayment'])->name('checkout.payment.verify');
    Route::get('/order/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/order/invoice/{orderNumber}', [CheckoutController::class, 'invoice'])->name('order.invoice');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password & OTP Reset Routes
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('password.email');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
    Route::post('/forgot-password/resend', [ForgotPasswordController::class, 'resendOtp'])->name('password.resend');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Email Verification Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [EmailVerificationController::class, 'sendOtp'])->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Customer Account Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('account')->name('customer.')->group(function () {
    Route::get('/', [Customer\AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/order/{orderNumber}', [Customer\AccountController::class, 'orderDetail'])->name('order');
    Route::post('/order/{orderNumber}/replacement', [Customer\AccountController::class, 'requestReplacement'])->name('order.replacement');
    Route::post('/profile', [Customer\AccountController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Vendor Seller Center Routes
|--------------------------------------------------------------------------
*/
Route::get('/vendor/pending-approval', [Vendor\DashboardController::class, 'pendingApproval'])
    ->name('vendor.pending-approval')
    ->middleware('auth');

Route::middleware(['auth', 'verified', 'vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/', [Vendor\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', Vendor\ProductController::class);
    
    Route::get('/orders', [Vendor\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [Vendor\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [Vendor\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/replacements/{id}/status', [Vendor\OrderController::class, 'updateReplacementStatus'])->name('replacements.status');
    
    Route::get('/payouts', [Vendor\PayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts', [Vendor\PayoutController::class, 'store'])->name('payouts.store');
    
    Route::get('/profile', [Vendor\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [Vendor\ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Platform Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Vendor Management
    Route::get('/vendors', [Admin\VendorController::class, 'index'])->name('vendors.index');
    Route::get('/vendors/{id}', [Admin\VendorController::class, 'show'])->name('vendors.show');
    Route::post('/vendors/{id}/status', [Admin\VendorController::class, 'updateStatus'])->name('vendors.status');
    Route::post('/vendors/{id}/commission', [Admin\VendorController::class, 'updateCommission'])->name('vendors.commission');
    
    // Categories
    Route::resource('categories', Admin\CategoryController::class)->except(['create', 'show']);
    
    // Products Oversight
    Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::post('/products/{id}/featured', [Admin\ProductController::class, 'toggleFeatured'])->name('products.featured');
    Route::post('/products/{id}/status', [Admin\ProductController::class, 'toggleStatus'])->name('products.status');
    Route::delete('/products/{id}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');
    
    // Orders Oversight
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/replacements/{id}/status', [Admin\OrderController::class, 'updateReplacementStatus'])->name('replacements.status');
    
    // Payout Requests
    Route::get('/payouts', [Admin\PayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{id}/status', [Admin\PayoutController::class, 'updateStatus'])->name('payouts.status');
    
    // Payment Gateway & Transactions
    Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{id}/verify', [Admin\PaymentController::class, 'verify'])->name('payments.verify');
});


