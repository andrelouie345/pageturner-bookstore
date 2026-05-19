<?php

use App\Http\Controllers\Api\BookApiController;
use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'throttle:public', 'api.transform'])->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
    Route::get('/books/{book}', [BookApiController::class, 'show']);
});

Route::middleware(['api', 'auth', 'throttle:api', 'api.transform'])->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/orders/{order}', [OrderApiController::class, 'show']);
});
