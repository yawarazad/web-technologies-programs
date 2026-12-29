<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'word' => 'nullable|string|max:60',
            'department' => 'nullable|integer',
        ]);
        $students = Student::with('department')
            ->when($data['word'] ?? null, fn ($query, $word) =>
                $query->whereLike('name', '%' . addcslashes($word, '\\%_') . '%'))
            ->when($data['department'] ?? null, fn ($query, $id) =>
                $query->where('department_id', $id))
            ->orderBy('name')->orderBy('id')
            ->paginate(5)->withQueryString();

        return view('students.index', ['students' => $students, 'search' => $data,
            'departments' => Department::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return $this->form(new Student());
    }

    public function store(Request $request): RedirectResponse
    {
        $student = Student::create($this->tested($request));
        return to_route('students.show', $student)->with('message', 'The student is stored.');
    }

    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student]);
    }

    public function edit(Student $student): View
    {
        return $this->form($student);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($this->tested($request, $student));
        return to_route('students.show', $student)->with('message', 'The student is changed.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->books()->exists()) {
            return back()->with('message', 'The student must first return all books.');
        }
        $student->delete();
        return to_route('students.index')->with('message', 'The student is deleted.');
    }

    private function form(Student $student): View
    {
        return view('students.form', ['student' => $student,
            'departments' => Department::orderBy('name')->get()]);
    }

    private function tested(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'roll_no' => ['required', 'regex:/^[A-Z]{2}-\d{3}$/D',
                Rule::unique('students')->ignore($student)],
            'name' => ['required', 'string', 'max:60'],
            'department_id' => ['required', 'exists:departments,id'],
            'marks' => ['nullable', 'integer', 'between:0,100'],
        ]);
    }
}
