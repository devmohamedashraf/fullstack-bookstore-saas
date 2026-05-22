<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartCheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

// 1. Landing & Exploration Pages
Route::get('/', HomeController::class)->name('home');
Route::get('/library', LibraryController::class)->name('library');
Route::get('/books/{book:slug}', BookController::class)->name('books.show');

// 2. Authentication Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Secure Book Acquisition & Delivery (Authenticated)
Route::middleware('auth')->group(function (): void {
    // File Vault Downloader
    Route::get('/books/{book}/download', DownloadController::class)->name('books.download');

    // Favorites Toggling
    Route::post('/favorites/{book}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Shopping Cart
    Route::get('/cart', CartController::class)->name('cart');
    Route::delete('/cart', [CartItemController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/checkout', CartCheckoutController::class)->name('cart.checkout');
    Route::post('/cart/{book}', [CartItemController::class, 'store'])->name('cart.add');
    Route::delete('/cart/{book}', [CartItemController::class, 'destroy'])->name('cart.remove');

    // Stripe Checkout Initiation
    Route::post('/checkout/{book}', CheckoutController::class)->name('checkout.start');

    // Checkout Success Landing
    Route::get('/checkout-success', [CheckoutController::class, 'success'])->name('checkout.success');

    // 4. Account Management
    Route::prefix('account')->group(function (): void {
        Route::get('/', [AccountController::class, 'show'])->name('account.show');
        Route::put('/', [AccountController::class, 'update'])->name('account.update');
        Route::get('/orders', [OrderController::class, 'index'])->name('account.orders');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('account.orders.show');
    });
});

// 4. Stripe Webhook Handler (CSRF Excluded)
Route::post('/webhooks/stripe', StripeWebhookController::class)->name('webhooks.stripe');
