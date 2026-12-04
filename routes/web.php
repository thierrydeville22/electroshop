<?php

use App\Http\Controllers\AddChipController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.guest.welcom');
})->name('home');

Route::get('/about', function () {
    return view('pages.guest.welcome');
});

Route::get('/contact', function () {
    return view('pages.guest.index');
});

Route::get('/services', function () {
    return view('welcome');
});

Route::get('/admin ', function () {

    return view('pages.admin.index');

});

Route::get('/ajouter', [AddChipController::class, 'index'])->name('add-chip.index');
Route::post('/ajouter', [AddChipController::class, 'store'])->name('add.chip');
Route::get('/cartes', [AddChipController::class, 'catalog'])->name('chips.index');
