<?php
function factorial(int $n): int
{
    if ($n < 0) {
        throw new InvalidArgumentException('The number must not be negative');
    }
    return $n < 2 ? 1 : $n * factorial($n - 1);
}
echo factorial(0), ' ', factorial(5), "\n";
try {
    factorial(-1);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
