<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    App::setLocale(session('lang', 'en'));
    return view('x09');
})->name('welcome');
Route::post('/welcome', function (Request $request) {
    session($request->validate(['lang' => 'required|in:en,hi']));
    return to_route('welcome');
});
