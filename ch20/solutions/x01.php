<?php

use Illuminate\Support\Facades\Route;

Route::get('/today', fn () => view('x01', ['now' => now('Asia/Kolkata')]));
