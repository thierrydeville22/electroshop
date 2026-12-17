<?php

use App\Http\Controllers\AddChipController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/acceuil', function () {
    return view('pages.shop.product');
});

Route::get('/categories',[CategoryController::class,'index'])->name('categories.index');
Route::get('/categories/{category:category_slug}',[CategoryController::class,'show'])->name('categories.show');

Route::get('/produits', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/{product}/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart/{product}/update', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/{product}/remove', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/ajouter', [AddChipController::class, 'index'])->name('add-chip.index');
Route::post('/ajouter', [AddChipController::class, 'store'])->name('add.chip');
Route::get('/cartes', [AddChipController::class, 'catalog'])->name('chips.index');
