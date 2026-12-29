<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentCourseController extends Controller
{
    public function edit(Student $student): View
    {
        return view('courses', ['student' => $student,
            'chosen' => $student->courses->modelKeys(),
            'courses' => Course::orderBy('title')->get()]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'courses' => 'array|max:2',
            'courses.*' => 'integer|distinct|exists:courses,id',
        ]);
        $student->courses()->sync($data['courses'] ?? []);
        return to_route('students.courses', $student)
            ->with('message', 'The courses are stored.');
    }
}
