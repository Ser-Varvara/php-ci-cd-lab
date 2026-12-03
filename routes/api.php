<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookApiController;
use App\Http\Controllers\Api\V1\LibraryApiController;
use App\Http\Controllers\HealthCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum')->name('logout');

    Route::apiResource('books', BookApiController::class)
        ->only(['index', 'show']);

    Route::apiResource('books', BookApiController::class)
        ->except(['index', 'show'])
        ->middleware('auth:sanctum');

    foreach (['authors', 'categories', 'book-copies', 'users', 'loans', 'reservations'] as $entity) {
        $read = Route::apiResource($entity, LibraryApiController::class)
            ->parameters([$entity => 'libraryRecord'])
            ->only(['index', 'show']);

        if (! in_array($entity, ['authors', 'categories'], true)) {
            $read->middleware('auth:sanctum');
        }

        foreach ($read->register() as $route) {
            $route->defaults('entity', $entity);
            $route->whereNumber('libraryRecord');
        }

        $write = Route::apiResource($entity, LibraryApiController::class)
            ->parameters([$entity => 'libraryRecord'])
            ->except(['index', 'show'])
            ->middleware('auth:sanctum');

        foreach ($write->register() as $route) {
            $route->defaults('entity', $entity);
            $route->whereNumber('libraryRecord');
        }
    }
});
