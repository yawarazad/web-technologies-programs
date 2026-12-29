<?php
function interest(float $principal, int $years = 1, float $rate = 7): float
{
    return $principal * $years * $rate / 100;
}
echo interest(10000), ' ', interest(10000, 2), ' ', interest(10000, rate: 8), "\n";

function average(int ...$numbers): ?float
{
    return $numbers === [] ? null : array_sum($numbers) / count($numbers);
}
var_dump(average(70, 81), average());

function addBonus(int &$marks): void
{
    $marks += 5;
}
$marks = 60;
addBonus($marks);
echo $marks, "\n";

function nextNumber(): int
{
    static $number = 0;
    return ++$number;
}
nextNumber();
echo nextNumber(), "\n";

$factor = 3;
$multiply = fn (int $x): int => $x * $factor;
echo $multiply(14), "\n";
