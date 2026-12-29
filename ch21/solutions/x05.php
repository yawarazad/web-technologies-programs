<?php

use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/department-list', fn () => view('x05',
    ['departments' => Department::withCount('students')->orderBy('name')->get()]))
    ->name('department-list');

Route::delete('/department-list/{department}', function (Department $department) {
    $deleted = DB::transaction(function () use ($department) {
        Department::lockForUpdate()->findOrFail($department->id);
        return $department->students()->exists() ? false : $department->delete();
    });
    return to_route('department-list')->with('message', $deleted
        ? 'The department is deleted.' : 'The department still has students.');
})->name('department-list.destroy');
