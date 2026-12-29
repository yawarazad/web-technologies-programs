<?php
$marks = ['Asha' => 78, 'Imran' => 91, 'Neha' => 35];

arsort($marks);
echo implode(', ', array_keys($marks)), "\n";

$passed = array_filter($marks, fn (int $m): bool => $m >= 40);
$withBonus = array_map(fn (int $m): int => $m + 5, $passed);
print_r($withBonus);

$students = [
    ['name' => 'Asha', 'age' => 20],
    ['name' => 'Ravi', 'age' => 18],
    ['name' => 'Divya', 'age' => 21],
];
usort($students, fn (array $a, array $b): int => $b['age'] <=> $a['age']);
echo implode(' ', array_column($students, 'name')), "\n";
