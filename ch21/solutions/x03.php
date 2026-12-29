<?php

use App\Models\Student;
use Illuminate\Support\Facades\Artisan;

Artisan::command('students:top', function () {
    $students = Student::whereNotNull('marks')
        ->orderByDesc('marks')->orderBy('roll_no')->limit(3)->get();
    foreach ($students as $student) {
        $this->line("$student->marks $student->name");
    }
});
