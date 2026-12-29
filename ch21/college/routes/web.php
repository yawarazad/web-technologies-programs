<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCourseController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/students')->name('home');

Route::resource('students', StudentController::class);

Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/results', ResultController::class);

Route::get('/students/{student}/courses', [StudentCourseController::class, 'edit'])
    ->name('students.courses');
Route::put('/students/{student}/courses', [StudentCourseController::class, 'update']);

Route::get('/library', [LibraryController::class, 'index'])->name('library');
Route::post('/library', [LibraryController::class, 'store']);
Route::delete('/library/{book}/{student}', [LibraryController::class, 'destroy'])
    ->name('library.return');

Route::get('/photos', [PhotoController::class, 'index'])->name('photos');
Route::post('/photos', [PhotoController::class, 'store']);
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])
    ->name('photos.destroy');
