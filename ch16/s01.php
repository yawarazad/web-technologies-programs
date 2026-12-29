<?php
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

$primes = array_filter(range(1, 50), isPrime(...));
echo implode(' ', $primes), "\n";
echo 'Number of primes: ', count($primes), "\n";
