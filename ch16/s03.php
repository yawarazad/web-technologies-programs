<?php
$a = [40, 10, 30];
$b = [20, 40, 50, 10];

$all = array_unique(array_merge($a, $b));
sort($all);
echo implode(' ', $all), "\n";
rsort($all);
echo implode(' ', $all), "\n";

function mergeSorted(array $a, array $b): array
{
    $result = [];
    $i = $j = 0;
    while ($i < count($a) && $j < count($b)) {
        $result[] = $a[$i] <= $b[$j] ? $a[$i++] : $b[$j++];
    }
    return [...$result, ...array_slice($a, $i), ...array_slice($b, $j)];
}
echo implode(' ', mergeSorted([10, 30, 40], [10, 20, 40, 50])), "\n";
