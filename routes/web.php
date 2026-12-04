<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:member')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::post('/cart/{id}/update', [CartController::class, 'update'])->name('cart.update');
        Route::post('/cart/{id}/delete', [CartController::class, 'delete'])->name('cart.delete');

        Route::get('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [TransactionController::class, 'process'])->name('checkout.process');
        Route::get('/transactions', [TransactionController::class, 'history'])->name('history');
        Route::get('/transactions/{id}', [TransactionController::class, 'receipt'])->name('receipt');
    });

    Route::middleware('role:admin')->group(function (){
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::post('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');

        Route::get('/admin/products', [ProductController::class, 'manage'])->name('products.manage');
        Route::get('/admin/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/admin/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::post('/admin/products/{id}', [ProductController::class, 'update'])->name('products.update');
    });
});