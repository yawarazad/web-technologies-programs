<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/events-json', [EventController::class, 'json']);
Route::get('/events/{id}', [EventController::class, 'show'])
    ->whereNumber('id')->name('events.show');
Route::post('/events/{id}', [EventController::class, 'store'])
    ->whereNumber('id')->name('events.register');
