<?php

use App\Http\Controllers\addproductcontroller;
use App\Http\Controllers\CartOrderController;
use App\Http\Controllers\adminhomecontroller;
use App\Http\Controllers\categorycontroller;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\subcategorycontroller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\contactController;
use Illuminate\Support\Facades\Route;



Route::get('/', [homecontroller::class, 'index'])->name('home');
Route::get('/product/{id}', [homecontroller::class, 'showProduct'])->name('product.show');

Route::get('/register', [homecontroller::class, 'register'])->name('register');
Route::post('/register', [homecontroller::class, 'store'])->name('createuser');
Route::get('/login', [homecontroller::class, 'login'])->name('login');
Route::post('/login', [homecontroller::class, 'authenticate'])->name('authenticate');
Route::get('/logout', [homecontroller::class, 'logout'])->name('logout');

// Cart Routes
// Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
// Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
// Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
// Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/{id}', [CartController::class, 'index']);
// Action to add item to cart (POST request)
// Route::post('/cart/add', [CartController::class, 'addToCart']);
Route::post('/cart/add', [CartController::class, 'add']);
// Route::post('/cart/update/{productId}', [CartController::class, 'updateQuantity'])->name('cart.update');
// Route::post('/cart/remove/{productId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
// Route::middleware(['auth'])->group(function () {
    // Route::post('/cart/add', [CartController::class, 'add']);
    // Route::get('/cart', [CartController::class, 'index']);
// });
// admin

 Route::get('/admin/dashboard', [adminhomecontroller::class, 'index'])->name('admin');
 Route::get('/admin/users', [adminhomecontroller::class,'showusre'])->name('users');
 Route::get('/admin/users', [adminhomecontroller::class, 'show'])->name('users-show');
 Route::get('/admin/addcategory',[categorycontroller::class, 'index'])->name('addcategory');
 Route::post('/admin/addcategory', [categorycontroller::class,'store'])->name('createcategory');
 Route::get('/admin/addsubcategory',[subcategorycontroller::class, 'index'])->name('addsubcategory');
 Route::post('/admin/addsubcategory', [subcategorycontroller::class,'store'])->name('createsubcategory');
 Route::get('/admin/addproduct',[addproductcontroller::class, 'index'])->name('addproduct');
 Route::post('/admin/addproduct', [addproductcontroller::class, 'store'])->name('createproduct');
 Route::get('/admin/products',[addproductcontroller::class, 'showproducts'])->name('products');
 Route::get('/admin/product/{id}/edit',[addproductcontroller::class, 'edit'])->name('editproduct');
 Route::put('/admin/product/{id}',[addproductcontroller::class, 'update'])->name('updateproduct');
 Route::delete('/admin/product/{id}',[addproductcontroller::class, 'destroy'])->name('deleteproduct');


 // Group routes with 'admin' prefix and middleware
// Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    
    // View All Carts (Orders)
    Route::get('/admin/orders', [CartOrderController::class, 'index']);
    
    // Update Order Status
    Route::post('/orders/update/{user_id}', [CartOrderController::class, 'updateStatus'])->name('admin.orders.update');
    
    // Delete Order
    Route::post('/orders/delete/{user_id}', [CartOrderController::class, 'destroy'])->name('admin.orders.delete');

    // View Billing Information
    Route::get('/orders/billing/{user_id}', [CartOrderController::class, 'billing'])->name('admin.orders.billing');
// });
Route::get('/contact', [contactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
