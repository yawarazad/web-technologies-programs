<?php
$subjects = ['HTML', 'CSS', 'PHP'];                  // indexed
$subjects[] = 'SQL';
echo $subjects[0], ' ', count($subjects), "\n";

$marks = ['HTML' => 78, 'CSS' => 86];                // associative
$marks['SQL'] = 64;
foreach ($marks as $subject => $value) {
    echo "$subject: $value\n";
}

$students = [                                        // multidimensional
    ['name' => 'Asha', 'marks' => [78, 86]],
    ['name' => 'Imran', 'marks' => [91, 60]],
];
echo $students[1]['name'], ' ', $students[1]['marks'][0], "\n";
echo $marks['PHP'] ?? 'not entered', "\n";
