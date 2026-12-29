<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    private function students(): array                // roll number => data
    {
        return [
            'CS-101' => ['name' => 'Asha Verma', 'marks' => 82],
            'CS-102' => ['name' => 'Imran Khan', 'marks' => 74],
            'IT-101' => ['name' => 'Neha Gupta', 'marks' => 35],
            ...session('students', []),
        ];
    }

    public function index(): View
    {
        return view('students.index', ['students' => $this->students()]);
    }

    public function show(string $roll): View
    {
        $students = $this->students();
        abort_if(!isset($students[$roll]), 404);
        return view('students.show', ['roll' => $roll, 'student' => $students[$roll]]);
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'roll_no' => ['required', 'regex:/^[A-Z]{2}-\d{3}$/D'],
            'name' => ['required', 'string', 'max:60'],
            'marks' => ['required', 'integer', 'between:0,100'],
        ]);
        if (isset($this->students()[$data['roll_no']])) {
            return back()->withInput()
                ->withErrors(['roll_no' => 'This roll number is already used.']);
        }
        $new = ['name' => $data['name'], 'marks' => (int) $data['marks']];
        session(['students' => [...session('students', []), $data['roll_no'] => $new]]);
        return to_route('students.show', $data['roll_no'])
            ->with('message', 'The student has been added.');
    }
}
