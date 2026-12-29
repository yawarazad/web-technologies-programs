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
