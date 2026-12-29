<?php
declare(strict_types=1);

$lines = @file(__DIR__ . '/visitors.txt', FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    exit("The file cannot be read.\n");
}
$days = [];
foreach ($lines as $line) {
    if (preg_match('/^(\d{4}-\d{2}-\d{2}) \S/', $line, $match)) {
        $days[$match[1]] = ($days[$match[1]] ?? 0) + 1;
    }
}
ksort($days);
foreach ($days as $day => $number) {
    echo "$day  $number\n";
}
echo 'Total: ', array_sum($days), "\n";
