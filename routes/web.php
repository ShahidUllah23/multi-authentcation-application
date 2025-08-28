<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application.
|
*/

// ==============================
// Public Homepage
// ==============================
Route::get('/', [HomeController::class, 'home'])->Name('home');


// ==============================
// Authenticated User Dashboard
// ==============================
Route::get('//dashboard', [HomeController::class, 'login_home'])->middleware(['auth', 'verified'])->name('dashboard');

// ==============================
// Profile Routes (for all authenticated users)
// ==============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==============================
// Authentication Routes (Login, Register, etc.)
// ==============================
require __DIR__ . '/auth.php';


// ==============================
// Admin Dashboard Route
// ==============================
Route::get('admin/dashboard', [HomeController::class, 'index'])->middleware(['auth', 'admin']);


// ==============================
// Category Management Routes (Admin Only)
// ==============================
Route::get('view_category', [AdminController::class, 'view_category'])->middleware(['auth', 'admin']);
Route::post('add_category', [AdminController::class, 'add_category'])->middleware(['auth', 'admin']);
Route::delete('delete_category/{id}', [AdminController::class, 'delete_category'])->middleware(['auth', 'admin']);
Route::get('edit_category/{id}', [AdminController::class, 'edit_category'])->middleware(['auth', 'admin']);
Route::post('update_category/{id}', [AdminController::class, 'update_category'])->middleware(['auth', 'admin']);


// ==============================
// Product Management Routes (Admin Only)
// ==============================
Route::get('add_product', [AdminController::class, 'add_product'])->middleware(['auth', 'admin']);
Route::post('upload_product', [AdminController::class, 'upload_product'])->middleware(['auth', 'admin']);
Route::get('view_product', [AdminController::class, 'view_product'])->middleware(['auth', 'admin']);
Route::get('edit_product/{id}', [AdminController::class, 'edit_product'])->middleware(['auth', 'admin']);
Route::delete('delete_product/{id}', [AdminController::class, 'delete_product'])->middleware(['auth', 'admin']);
Route::put('/update_product/{id}', [AdminController::class, 'update_product'])->name('update.product')->middleware(['auth', 'admin']);



Route::get('product/{id}', [HomeController::class, 'show'])->name('product.show');
Route::get('add_cart/{id}', [HomeController::class, 'add_cart'])->name('cart.add')->middleware(['auth', 'verified']);
Route::get('mycart', [HomeController::class, 'mycart'])->name('cart.index')->middleware(['auth', 'verified']);
Route::delete('/cart/remove/{id}', [HomeController::class, 'removeCart'])->name('cart.remove')->middleware(['auth', 'verified']);
Route::post('/cart/update-quantity', [HomeController::class, 'updateQuantity'])->name('cart.updateQuantity')->middleware(['auth', 'verified']);

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/my-orders', [CheckoutController::class, 'viewOrders'])->name('orders.vieworder');
Route::put('/order/{id}/update-info', [CheckoutController::class, 'updateInfo'])->name('order.updateInfo');


Route::get('/orders', [AdminController::class, 'index'])->name('admin.orders.index')->middleware(['auth', 'admin']);;
Route::get('/order_details/{id}', [AdminController::class, 'show'])->name('admin.orders.show')->middleware(['auth', 'admin']);;
Route::put('/update_order/{id}', [AdminController::class, 'update'])->name('admin.orders.update')->middleware(['auth', 'admin']);;
Route::delete('/delete_order/{id}', [AdminController::class, 'destroy'])->name('admin.orders.destroy')->middleware(['auth', 'admin']);;
