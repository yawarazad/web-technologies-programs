<?php

use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

Route::get('/departments', fn () => DepartmentResource::collection(
    Department::with('students')->orderBy('code')->get()));
Route::get('/departments/{department:code}', fn (Department $department) =>
    new DepartmentResource($department->load('students')));
