<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\MarksController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/hello/{name?}', function (string $name = 'guest') {
    return "Hello, $name";
})->whereAlpha('name');

Route::get('/square/{number}', fn (int $number) => ['number' => $number,
    'square' => $number ** 2])->whereNumber('number');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{roll}', [StudentController::class, 'show'])
    ->name('students.show');

Route::get('/table/{number}', [TableController::class, 'show'])
    ->where('number', '[0-9]{1,2}')->name('table');

Route::view('/feedback', 'feedback')->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'store']);

Route::get('/calculator', CalculatorController::class)->name('calculator');

Route::get('/marks', MarksController::class)->name('marks');

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::delete('/tasks/{key}', [TaskController::class, 'destroy'])->name('tasks.destroy');

Route::view('/messages', 'messages');
