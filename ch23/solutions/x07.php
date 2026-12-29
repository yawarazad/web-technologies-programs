<?php
declare(strict_types=1);

// Exercise 7: at most five failures in 15 minutes for an account and an address.
final class LoginLimit
{
    private const NUMBER = 5;
    private const SECONDS = 900;

    private array $failures = [];                   // in a real site: a table

    private function key(string $email, string $ip): string
    {
        return mb_strtolower(trim($email)) . '|' . $ip;
    }

    public function isBlocked(string $email, string $ip, int $now): bool
    {
        $times = $this->failures[$this->key($email, $ip)] ?? [];
        $recent = array_filter($times, fn (int $t) => $t > $now - self::SECONDS);
        return count($recent) >= self::NUMBER;
    }

    public function failed(string $email, string $ip, int $now): void
    {
        $this->failures[$this->key($email, $ip)][] = $now;
    }

    public function succeeded(string $email, string $ip): void
    {
        unset($this->failures[$this->key($email, $ip)]);
    }
}

$limit = new LoginLimit();
for ($i = 0; $i < 5; $i++) {
    $limit->failed('Asha@example.edu', '10.0.0.1', 100 + $i);
}
var_dump($limit->isBlocked('asha@example.edu', '10.0.0.1', 200));
var_dump($limit->isBlocked('asha@example.edu', '10.0.0.2', 200));
var_dump($limit->isBlocked('asha@example.edu', '10.0.0.1', 104 + 900));
