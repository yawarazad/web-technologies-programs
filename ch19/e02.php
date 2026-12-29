<?php
declare(strict_types=1);

interface Payable
{
    public function pay(): int;                      // in rupees
}

trait HasTitle
{
    public function title(): string
    {
        return static::class . ' ' . $this->name;
    }
}

abstract class Employee implements Payable
{
    use HasTitle;

    public function __construct(protected string $name)
    {
    }
}

class Clerk extends Employee
{
    public function __construct(string $name, private int $salary)
    {
        parent::__construct($name);
    }

    #[\Override]
    public function pay(): int
    {
        return $this->salary;
    }
}

class Guest extends Employee
{
    public function __construct(string $name, private int $lectures)
    {
        parent::__construct($name);
    }

    #[\Override]
    public function pay(): int
    {
        return $this->lectures * 1000;
    }
}

function total(Payable ...$people): int
{
    return array_sum(array_map(fn (Payable $p): int => $p->pay(), $people));
}

$people = [new Clerk('Neha', 30000), new Guest('Imran', 8)];
foreach ($people as $person) {
    echo $person->title(), ': ', $person->pay(), "\n";
}
echo 'Total: ', total(...$people), "\n";
