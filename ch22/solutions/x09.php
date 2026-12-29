<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

Route::middleware(['guest', 'throttle:10,1'])->group(function () {
    Route::view('/forgot', 'x09-forgot')->name('password.request');

    Route::post('/forgot', function (Request $request) {
        Password::sendResetLink($request->validate(['email' => 'required|string|email']));
        // the same reply for known and unknown addresses
        return back()->with('message', 'If the address is known, a link was sent.');
    });

    Route::get('/reset/{token}', fn (Request $request, string $token) =>
        view('x09-reset', ['token' => $token, 'email' => $request->query('email')]))
        ->name('password.reset');

    Route::post('/reset', function (Request $request) {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|string|email',
            'password' => ['required', 'string', 'confirmed', PasswordRule::min(15)],
        ]);
        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password,
                'remember_token' => Str::random(60)])->save();
        });
        return $status === Password::PasswordReset
            ? to_route('login')->with('message', 'The password is changed.')
            : back()->withErrors(['email' => 'The link is not valid.']);
    })->name('password.store');
});
