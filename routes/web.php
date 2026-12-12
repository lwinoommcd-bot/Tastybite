<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminFoodController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Login 
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

// Logout 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/menu', [FrontendController::class, 'menu'])->name('menu');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Auth user
Route::middleware(['auth'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/success/{order}', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/track-order/{order}', [OrderController::class, 'track'])->name('orders.track');
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    Route::get('/checkout', function () {
        return view('frontend.checkout');
    })->name('checkout');

    Route::get('/profile', function () {
        return view('frontend.profile');
    })->name('profile');
});

// Admin 
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard 
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Category Management 
    Route::resource('categories', AdminCategoryController::class);

    // Food Menu 
    Route::resource('food', AdminFoodController::class);

    // Orders Management 
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');

    // Order Details 
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    // Order Status
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // User
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
});