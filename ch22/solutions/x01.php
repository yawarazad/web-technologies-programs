<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Password;

Route::view('/password', 'x01')->middleware('auth')->name('password');
Route::put('/password', function (Request $request) {
    $data = $request->validate([
        'old_password' => ['required', 'string', 'current_password'],
        'password' => ['required', 'string', 'confirmed', Password::min(15)],
    ]);
    $request->user()->update(['password' => $data['password']]);
    $request->session()->regenerate();
    return to_route('password')->with('message', 'The password is changed.');
})->middleware(['auth', 'throttle:10,1']);
