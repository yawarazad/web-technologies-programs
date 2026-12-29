<?php
class Student
{
    public const PASS = 40;
    private array $marks = [];

    public function __construct(public readonly string $name)
    {
    }

    public function addMarks(int ...$marks): void
    {
        $this->marks = [...$this->marks, ...$marks];
    }

    public function hasPassed(): bool
    {
        return $this->marks !== [] && min($this->marks) >= self::PASS;
    }
}

class HostelStudent extends Student
{
    public function __construct(string $name, private int $room)
    {
        parent::__construct($name);
    }

    public function address(): string
    {
        return "$this->name, room $this->room";
    }
}

$asha = new HostelStudent('Asha', 12);
$asha->addMarks(78, 86);
echo $asha->address(), ': ', $asha->hasPassed() ? 'passed' : 'not passed', "\n";
echo Student::PASS, "\n";
var_dump($asha instanceof Student);
