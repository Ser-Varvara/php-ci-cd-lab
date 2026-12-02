<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/health', HealthCheckController::class)
    ->name('health');

Route::middleware('auth')->group(function () {
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    Route::post('/books/create', [BookController::class, 'storeForm'])
        ->name('books.storeForm');

    Route::resource('books', BookController::class)
        ->except(['index', 'show', 'store']);
});

Route::resource('books', BookController::class)
    ->only(['index', 'show']);

Route::get('/loans', [LibraryController::class, 'index'])
    ->defaults('entity', 'loans')
    ->middleware('auth')
    ->name('loans.index');

Route::prefix('{entity}')
    ->where([
        'entity' => 'authors|categories|book-copies|users|loans|reservations',
    ])
    ->group(function () {
        Route::get('/', [LibraryController::class, 'index']);

        Route::middleware('auth')->group(function () {
            Route::get('/create', [LibraryController::class, 'create']);

            Route::post('/', [LibraryController::class, 'store']);

            Route::get('/{id}/edit', [LibraryController::class, 'edit'])
                ->whereNumber('id');

            Route::put('/{id}', [LibraryController::class, 'update'])
                ->whereNumber('id');

            Route::delete('/{id}', [LibraryController::class, 'destroy'])
                ->whereNumber('id');
        });

        Route::get('/{id}', [LibraryController::class, 'show'])
            ->whereNumber('id');
    });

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
