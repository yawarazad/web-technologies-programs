<?php
declare(strict_types=1);

namespace App\Controllers;

use App\HttpError;
use App\Models\StudentList;
use App\View;

class StudentController
{
    public function __construct(private StudentList $students)
    {
    }

    public function index(): string
    {
        return View::render('students/index',
            ['title' => 'Students', 'students' => $this->students->all()]);
    }

    public function show(string $roll): string
    {
        $student = $this->students->find($roll)
            ?? throw new HttpError('There is no such student.', 404);
        return View::render('students/show',
            ['title' => $student->name, 'student' => $student]);
    }
}
