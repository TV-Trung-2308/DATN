<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
//Route::resource('category', CategoryController::class);
Route::group(['prefix' => 'product', 'controller' => ProductController::class], function () {
    Route::get('{slug}', 'show')->name('product.show');
});

Route::group(['prefix' => 'wishlist', 'controller' => WishlistController::class], function () {
    Route::get('', 'index')->name('wishlist.index');
    Route::post('', 'store')->name('wishlist.store');
    Route::delete('', 'destroy')->name('wishlist.destroy');
});
Route::group(['prefix' => 'cart', 'controller' => CartController::class], function () {
    Route::get('', 'index')->name('cart.index');
    Route::post('', 'store')->name('cart.store');
    Route::put('', 'update')->name('cart.update');
    Route::delete('', 'destroy')->name('cart.destroy');
});
Route::group(['prefix' => 'order', 'controller' => OrderController::class], function () {
    Route::post('', 'store')->name('order.store');
    Route::get('', 'index')->name('order.index');
});
Route::group(['prefix' => 'category', 'controller' => CategoryController::class], function () {
    Route::get('', 'index')->name('category.index');
});



//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

//Route::middleware('auth')->group(function () {
//    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//});

//require __DIR__.'/auth.php';
