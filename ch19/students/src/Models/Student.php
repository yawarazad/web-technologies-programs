<?php
declare(strict_types=1);

namespace App\Models;

readonly class Student
{
    public function __construct(
        public string $rollNo,
        public string $name,
        public int $marks,
    ) {
    }

    public function hasPassed(): bool
    {
        return $this->marks >= 40;
    }
}
