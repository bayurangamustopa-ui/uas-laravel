<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('kategori', CategoryController::class)->parameters([
        'kategori' => 'category',
    ]);

    Route::resource('buku', BookController::class)->parameters([
        'buku' => 'book',
    ]);
});

require __DIR__.'/auth.php';
