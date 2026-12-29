<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/events.json', [EventController::class, 'json']);

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::resource('events', EventController::class)
        ->only(['create', 'store', 'edit', 'update']);
    Route::get('/students/{student}/registrations', [RegistrationController::class, 'index'])
        ->name('registrations.index');
    Route::post('/events/{event}/registration', [RegistrationController::class, 'store'])
        ->name('registrations.store');
    Route::delete('/events/{event}/registration',
        [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
