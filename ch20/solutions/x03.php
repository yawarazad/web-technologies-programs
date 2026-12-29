<?php

use Illuminate\Support\Facades\Route;

Route::get('/convert/{celsius}', fn (float $celsius) =>
    view('x03', ['celsius' => $celsius, 'fahrenheit' => $celsius * 9 / 5 + 32]))
    ->where('celsius', '-?[0-9]+(\.[0-9]+)?');
