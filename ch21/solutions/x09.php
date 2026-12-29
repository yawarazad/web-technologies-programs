<?php

use App\Models\Course;
use Illuminate\Support\Facades\Artisan;

Artisan::command('courses:report', function () {
    $courses = Course::withCount('students')->withAvg('students', 'marks')
        ->orderBy('title')->get();
    foreach ($courses as $course) {
        $average = $course->students_avg_marks === null
            ? '-' : number_format((float) $course->students_avg_marks, 1);
        $this->line("$course->title: $course->students_count, $average");
    }
});
