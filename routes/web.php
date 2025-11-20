<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/home', function () {
    return view('home');
})->name('home');


Route::get('/orders', function () {
    return view('orders.index');
})->name('orders.index');


// User
//Route::get('/', function () {
  // return view('user.home');
//})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

//route dengan mode resources
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::resource('/products', ProductController::class)->except(['show']);
Route::resource('/category', CategoryController::class);

require __DIR__.'/auth.php';
