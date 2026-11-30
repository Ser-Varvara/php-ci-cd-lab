<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/health', HealthCheckController::class)
    ->name('health');

Route::post('/books', [BookController::class, 'store'])
    ->middleware('book.access')
    ->name('books.store');

Route::post('/books/create', [BookController::class, 'storeForm'])
    ->name('books.storeForm');

Route::resource('books', BookController::class)
    ->except(['store']);

Route::get('/loans', [LoanController::class, 'index'])
    ->name('loans.index');

Route::prefix('{entity}')
    ->where([
        'entity' => 'authors|categories|book-copies|users|loans|reservations',
    ])
    ->group(function () {
        Route::get('/', [LibraryController::class, 'index']);
        Route::get('/create', [LibraryController::class, 'create']);
        Route::post('/', [LibraryController::class, 'store']);

        Route::get('/{id}', [LibraryController::class, 'show'])
            ->whereNumber('id');

        Route::get('/{id}/edit', [LibraryController::class, 'edit'])
            ->whereNumber('id');

        Route::put('/{id}', [LibraryController::class, 'update'])
            ->whereNumber('id');

        Route::delete('/{id}', [LibraryController::class, 'destroy'])
            ->whereNumber('id');
    });
