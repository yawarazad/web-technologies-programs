<?php
function transpose(array $m): array
{
    return array_map(fn (int $j): array => array_column($m, $j), array_keys($m[0]));
}

function multiply(array $a, array $b): array
{
    if (count($a[0]) !== count($b)) {
        throw new InvalidArgumentException('Wrong orders');
    }
    $columns = transpose($b);
    return array_map(fn (array $row): array => array_map(
        fn (array $column): int|float => array_sum(array_map(fn ($x, $y) => $x * $y, $row, $column)),
        $columns), $a);
}

$show = fn (array $m): string => implode(' / ', array_map(fn (array $r): string => implode(' ', $r), $m));
echo $show(transpose([[1, 2, 3], [4, 5, 6]])), "\n";
echo $show(multiply([[1, 2], [3, 4]], [[5, 6], [7, 8]])), "\n";
try {
    multiply([[1, 2]], [[1, 2]]);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
