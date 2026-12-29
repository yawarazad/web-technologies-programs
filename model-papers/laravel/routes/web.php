<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\InterestController;
use Illuminate\Support\Facades\Route;

Route::get('/interest', [InterestController::class, 'show']);
Route::resource('books', BookController::class)->except('show');
