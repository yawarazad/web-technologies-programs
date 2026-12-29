<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [TokenController::class, 'store'])->middleware('throttle:10,1');
Route::apiResource('books', BookController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/tokens', [TokenController::class, 'destroy']);
    Route::apiResource('books', BookController::class)
        ->except(['index', 'show'])->middleware('can:change-books');
});
