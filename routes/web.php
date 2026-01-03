<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductInventoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('client.main-pages.home');
})->name('home');
Route::get('/details', function () {
    return view('client.main-pages.product-details');
})->name('details');
Route::get('/checkout', function () {
    return view('client.main-pages.checkout-page');
})->name('checkout');
Route::get('/stripe', function () {
    return view('client.main-pages.stripe-blade');
})->name('stripe');
Route::get('/success', function () {
    return view('client.main-pages.success');
})->name('success');
Route::get('/cart', function () {
    return view('client.main-pages.view-cart');
})->name('cart');
Route::get('/contact', function () {
    return view('client.main-pages.contact');
})->name('contact');
Route::get('/filter', function () {
    return view('client.main-pages.filter-page');
})->name('filter');


// Admin routes
Route::get('/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/category', function () {
    return view('admin.category.create');
});

Route::resource('categories', \App\Http\Controllers\CategoryController::class);

Route::resource('products', ProductController::class);

// Inventory routes
Route::get('products/{product}/inventory', [ProductInventoryController::class, 'edit'])->name('products.inventory.edit');
Route::post('products/{product}/inventory', [ProductInventoryController::class, 'update'])->name('products.inventory.update');
