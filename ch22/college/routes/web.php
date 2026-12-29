<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::view('/student', 'student')->middleware('role:student')->name('student');
    Route::view('/teacher', 'teacher')->middleware('role:teacher')->name('teacher');
    Route::resource('notes', NoteController::class)->except(['create', 'show']);
});

Route::view('/books', 'books')->name('books');
