<?php

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::view('/booking', 'x05')->name('booking');
Route::post('/booking', function (Request $request) {
    $data = $request->validate([
        'arrival' => 'required|date_format:Y-m-d|after_or_equal:today',
        'departure' => 'required|date_format:Y-m-d|after:arrival',
        'guests' => 'required|integer|between:1,4',
    ]);
    $nights = (int) Carbon::parse($data['arrival'])->diffInDays($data['departure']);
    return to_route('booking')->with('message', "Nights: $nights, guests: {$data['guests']}");
});
