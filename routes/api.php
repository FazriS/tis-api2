<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PublicPostController;

// Grouping routes with prefix 'books'
Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'getAll'])
        ->name('books.all');

    Route::get('/{id}', [BookController::class, 'getOne'])
        ->name('books.show');

    Route::post('/', [BookController::class, 'create'])
        ->name('books.store')
        ->middleware('validate.year');

    Route::put('/{id}', [BookController::class, 'update'])
        ->name('books.update')
        ->middleware('validate.year');

    Route::delete('/{id}', [BookController::class, 'delete'])
        ->name('books.destroy');
});

// Filter routes
Route::get('/filterByParam/{author}/{year}', [BookController::class, 'filterBooksByParam'])
    ->name('books.filter.param')
    ->middleware('validate.year');

Route::get('/filterByQuery', [BookController::class, 'filterBooksByQuery'])
    ->name('books.filter.query')
    ->middleware('validate.year');

// Public API Route
Route::get('/public-posts', [PublicPostController::class, 'getAllPosts'])
    ->name('public.posts');