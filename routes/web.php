<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes (no login required)
|--------------------------------------------------------------------------
*/

Route::post('/webhook/stripe', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

Route::get('/', [HomeController::class, 'index'])->name('home');                       // Image 1

Route::get('/products', [ProductController::class, 'index'])->name('products.index');  // Image 2
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show'); // Image 3
Route::view('/about', 'pages.about')->name('about');

// Cart is session-based so guests can add to cart before logging in
Route::get('/cart', [CartController::class, 'drawer'])->name('cart.drawer');           // Images 4 / 5
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Guest-only routes (redirect away if already logged in)
|--------------------------------------------------------------------------
*/

Route::middleware('guest:customer')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');  // Image 10
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');           // Image 11
    Route::post('/login', [LoginController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Authenticated customer routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Checkout (Images 6, 7, 8)
    Route::get('/checkout/shipping', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
    Route::post('/checkout/shipping', [CheckoutController::class, 'storeShipping']);
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment', [CheckoutController::class, 'storePayment']);
    Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    // My Orders (Image 9)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Profile (Image 12)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('addresses.store');
    Route::patch('/profile/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('addresses.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin module (separate 'staff' guard - see routes/admin.php)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    require __DIR__ . '/admin.php';
});
