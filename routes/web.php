<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Route default (tetap)
Route::get('/', function () {
    return view('welcome');
});

// Route yang sudah ada
Route::get('/films', [FilmController::class, 'index']);
Route::get('/genres', [GenreController::class, 'index']);

// 🔥 Tambahkan route baru untuk Book
Route::get('/books', [BookController::class, 'index'])->name('books.index');
