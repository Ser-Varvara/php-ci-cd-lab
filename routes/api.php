<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookApiController;
use App\Http\Controllers\Api\V1\LibraryApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::apiResource('books', BookApiController::class)
        ->only(['index', 'show']);

    foreach (['authors', 'categories'] as $entity) {
        Route::get('/'.$entity, [LibraryApiController::class, 'index'])
            ->defaults('entity', $entity)
            ->name($entity.'.index');

        Route::get('/'.$entity.'/{id}', [LibraryApiController::class, 'show'])
            ->defaults('entity', $entity)
            ->whereNumber('id')
            ->name($entity.'.show');
    }

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::apiResource('books', BookApiController::class)
            ->only(['store', 'update', 'destroy']);

        foreach (['book-copies', 'users', 'loans', 'reservations'] as $entity) {
            Route::get('/'.$entity, [LibraryApiController::class, 'index'])
                ->defaults('entity', $entity)
                ->name($entity.'.index');

            Route::get('/'.$entity.'/{id}', [LibraryApiController::class, 'show'])
                ->defaults('entity', $entity)
                ->whereNumber('id')
                ->name($entity.'.show');
        }

        foreach ([
            'authors', 'categories', 'book-copies',
            'users', 'loans', 'reservations',
        ] as $entity) {
            Route::post('/'.$entity, [LibraryApiController::class, 'store'])
                ->defaults('entity', $entity)
                ->name($entity.'.store');

            Route::put('/'.$entity.'/{id}', [LibraryApiController::class, 'update'])
                ->defaults('entity', $entity)
                ->whereNumber('id')
                ->name($entity.'.update');

            Route::delete('/'.$entity.'/{id}', [LibraryApiController::class, 'destroy'])
                ->defaults('entity', $entity)
                ->whereNumber('id')
                ->name($entity.'.destroy');
        }
    });
});
