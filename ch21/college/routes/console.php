<?php

use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('demo:builder', function () {
    $names = DB::table('students')->where('marks', '>=', 80)
        ->orderByDesc('marks')->pluck('name');
    $this->line($names->implode(', '));

    $row = DB::table('students')->where('roll_no', 'CS-102')->first();
    $this->line("$row->name $row->marks");

    $list = DB::table('students')
        ->join('departments', 'departments.id', '=', 'students.department_id')
        ->select('students.name', 'departments.code')
        ->whereNull('marks')->get();
    foreach ($list as $row) {
        $this->line("Absent: $row->name ($row->code)");
    }

    $changed = DB::table('students')->where('roll_no', 'EC-101')->update(['marks' => 41]);
    $average = round(DB::table('students')->avg('marks'), 1);
    $this->line("Changed: $changed, average: $average");
});

Artisan::command('demo:eloquent', function () {
    $it = Department::where('code', 'IT')->firstOrFail();

    $student = Student::create(['roll_no' => 'IT-104', 'name' => 'Asif Lone',
                                'department_id' => $it->id, 'marks' => 35]);
    $this->line("$student->name: " . $student->result());

    $student->marks = 53;
    $student->save();
    $student->update(['name' => 'Asif Ahmad Lone']);
    $this->line("$student->name: " . $student->result());

    $this->line('Students of IT: ' . Student::where('department_id', $it->id)->count());
    $student->delete();
    $this->line(Student::find($student->id) === null ? 'Deleted' : 'Still there');
});

Artisan::command('demo:relations', function () {
    $student = Student::where('roll_no', 'CS-101')->firstOrFail();
    $this->line("$student->name, {$student->department->name}");

    $ece = Department::where('code', 'ECE')->firstOrFail();
    $this->line($ece->students->pluck('name')->implode(', '));

    $ids = Course::whereIn('title', ['Databases', 'Networks'])->pluck('id');
    $student->courses()->attach($ids);
    $student->courses()->detach(Course::where('title', 'Networks')->first());
    $this->line($student->courses()->pluck('title')->implode(', '));

    $web = Course::where('title', 'Web Technologies')->first();
    $student->courses()->sync([$web->id]);
    $this->line($student->courses()->pluck('title')->implode(', '));

    foreach (Department::withCount('students')->orderBy('code')->get() as $d) {
        $this->line("$d->code: $d->students_count");
    }
});

Artisan::command('demo:queries', function () {
    DB::enableQueryLog();
    foreach (Student::all() as $student) {
        $code = $student->department->code;            // one more query each time
    }
    $this->line('Without with: ' . count(DB::getQueryLog()) . ' queries');

    DB::flushQueryLog();
    foreach (Student::with('department')->get() as $student) {
        $code = $student->department->code;
    }
    $this->line('With with: ' . count(DB::getQueryLog()) . ' queries');
});
