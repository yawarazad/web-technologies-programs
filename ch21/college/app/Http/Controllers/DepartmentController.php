<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount('students')
            ->with(['students' => fn ($query) => $query->orderBy('roll_no')])
            ->orderBy('name')->get();
        return view('departments', ['departments' => $departments]);
    }
}
