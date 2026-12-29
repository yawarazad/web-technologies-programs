# Databases in Laravel: Online Programs

These programs continue Section 21.13.

### Program 21.5 Department-Wise Result

**Problem.** Display for each department the number of students, the number present, the average and the highest marks.

**Route**

```php
Route::get('/results', ResultController::class);
```

**The controller**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __invoke(): View
    {
        $rows = DB::table('departments AS d')
            ->leftJoin('students AS s', 's.department_id', '=', 'd.id')
            ->select('d.code')
            ->selectRaw('COUNT(s.id) AS students, COUNT(s.marks) AS present')
            ->selectRaw('ROUND(AVG(s.marks), 1) AS average, MAX(s.marks) AS highest')
            ->groupBy('d.id', 'd.code')->orderBy('d.code')->get();
        return view('results', ['rows' => $rows]);
    }
}
```

**The view `results.blade.php`**

```php
<x-layout title="Department-wise Result">
  <table>
    <tr><th>Department</th><th>Students</th><th>Present</th>
        <th>Average</th><th>Highest</th></tr>
    @foreach ($rows as $row)
      <tr><td>{{ $row->code }}</td><td>{{ $row->students }}</td>
        <td>{{ $row->present }}</td><td>{{ $row->average ?? '-' }}</td>
        <td>{{ $row->highest ?? '-' }}</td></tr>
    @endforeach
  </table>
</x-layout>
```

**Browser View**

![Department-wise Result: CSE 4 students, 3 present, average 82.3, highest 91; ECE 2, 2, 55.0, 71; IT 3, 3, 71.0, 88](figures/results.png)

**Explanation.** For a report with groups, the query builder is suitable. `selectRaw` contains only fixed SQL. `COUNT(s.marks)` does not count `NULL`, so absent students are left out. The left join also displays departments without students.

### Program 21.6 Import of Marks from a CSV File

**Problem.** Write a command `marks:import` that reads roll numbers and marks from a CSV file. If one line is wrong, nothing is changed.

**The file `app/Console/Commands/ImportMarks.php`**

```php
<?php

namespace App\Console\Commands;

use App\Models\Student;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class ImportMarks extends Command
{
    protected $signature = 'marks:import {file : CSV file with roll number and marks}';

    protected $description = 'Store the marks of a CSV file';

    public function handle(): int
    {
        $file = @fopen($this->argument('file'), 'r');
        if ($file === false) {
            $this->error('The file cannot be read.');
            return self::FAILURE;
        }
        $line = 0;
        try {
            DB::transaction(function () use ($file, &$line) {
                while (($cells = fgetcsv($file, escape: '')) !== false) {
                    $line++;
                    [$rollNo, $marks] = array_pad($cells, 2, null);
                    $wrong = Validator::make(['marks' => $marks],
                        ['marks' => 'required|integer|between:0,100'])->fails();
                    $student = Student::where('roll_no', $rollNo)->first();
                    if ($wrong || $student === null) {
                        throw new RuntimeException("Line $line is wrong. Nothing is changed.");
                    }
                    $student->update(['marks' => $marks]);
                }
            });
        } catch (RuntimeException $error) {
            $this->error($error->getMessage());
            return self::FAILURE;
        }
        $this->info("Marks of $line students stored");
        return self::SUCCESS;
    }
}
```

**The file `marks.csv`**

```text
EC-101,48
CS-104,65
```

**Output** of `php artisan marks:import marks.csv`

```text
Marks of 2 students stored
```

**Explanation.** `$signature` states the name and the argument of the command. All changes are made in one transaction, which is cancelled by the exception for a wrong line. The return value `FAILURE` informs other programs of the error.
