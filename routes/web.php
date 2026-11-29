<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]));

Route::prefix('books')->name('books.')->group(function () {
    Route::get('/', [BookController::class, 'index'])
        ->name('index');

    Route::post('/', [BookController::class, 'store'])
        ->middleware('book.access')
        ->name('store');

    Route::get('/create', [BookController::class, 'create'])
        ->name('create');

    Route::post('/create', [BookController::class, 'storeForm'])
        ->name('storeForm');

    Route::get('/{book}/edit', [BookController::class, 'edit'])
        ->whereNumber('book')
        ->name('edit');

    Route::put('/{book}', [BookController::class, 'update'])
        ->whereNumber('book')
        ->name('update');

    Route::delete('/{book}', [BookController::class, 'destroy'])
        ->whereNumber('book')
        ->name('destroy');

    Route::get('/{book}', [BookController::class, 'show'])
        ->whereNumber('book')
        ->name('show');
});

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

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
