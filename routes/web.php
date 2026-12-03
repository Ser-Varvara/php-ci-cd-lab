<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\SentryTestController;
use App\Http\Controllers\Web\BookController;
use App\Http\Controllers\Web\LibraryController;
use App\Http\Controllers\Web\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/health', HealthCheckController::class)->name('health');

Route::middleware('auth')->group(function () {
    Route::post('/books/create', [BookController::class, 'storeForm'])
        ->name('books.storeForm');

    Route::resource('books', BookController::class)
        ->except(['index', 'show']);
});

Route::resource('books', BookController::class)
    ->only(['index', 'show']);

foreach (['authors', 'categories', 'book-copies', 'users', 'loans', 'reservations'] as $entity) {
    $read = Route::resource($entity, LibraryController::class)
        ->parameters([$entity => 'libraryRecord'])
        ->only(['index', 'show']);

    if (! in_array($entity, ['authors', 'categories'], true)) {
        $read->middleware('auth');
    }

    foreach ($read->register() as $route) {
        $route->defaults('entity', $entity);
        $route->whereNumber('libraryRecord');
    }

    $write = Route::resource($entity, LibraryController::class)
        ->parameters([$entity => 'libraryRecord'])
        ->except(['index', 'show'])
        ->middleware('auth');

    foreach ($write->register() as $route) {
        $route->defaults('entity', $entity);
        $route->whereNumber('libraryRecord');
    }
}

Route::get('/sentry-test', SentryTestController::class)
    ->middleware('auth')
    ->name('sentry.test');
