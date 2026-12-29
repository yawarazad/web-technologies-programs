<?php
declare(strict_types=1);

namespace App\Models;

class StudentList
{
    public function __construct(private string $file)
    {
    }

    public function all(): array
    {
        $lines = file($this->file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return array_map(function (string $line): Student {
            [$rollNo, $name, $marks] = str_getcsv($line, escape: '');
            return new Student($rollNo, $name, (int) $marks);
        }, $lines);
    }

    public function find(string $rollNo): ?Student
    {
        return array_find($this->all(),
            fn (Student $s): bool => $s->rollNo === $rollNo);
    }
}
