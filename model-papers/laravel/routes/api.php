<?php

use App\Http\Controllers\BookApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('books', BookApiController::class)
    ->only(['index', 'show', 'store'])
    ->names('api.books');
