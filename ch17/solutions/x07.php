<?php
declare(strict_types=1);

// The array stands for a table with the columns email and time.
class LoginLimit
{
    private array $failures = [];

    public function allowed(string $email, int $now): bool
    {
        $recent = array_filter($this->failures[$email] ?? [],
            fn (int $time): bool => $time > $now - 15 * 60);
        return count($recent) < 5;
    }

    public function failed(string $email, int $now): void
    {
        $this->failures[$email][] = $now;
    }

    public function succeeded(string $email): void
    {
        unset($this->failures[$email]);
    }
}

$limit = new LoginLimit();
for ($i = 0; $i < 5; $i++) {
    $limit->failed('neha@example.edu', 1000 + $i);
}
var_dump($limit->allowed('neha@example.edu', 1010), $limit->allowed('ravi@example.edu', 1010),
    $limit->allowed('neha@example.edu', 1000 + 15 * 60));
