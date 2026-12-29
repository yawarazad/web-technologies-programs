<?php
function grade(int $marks): string
{
    return match (true) {
        $marks >= 80 => 'A',
        $marks >= 60 => 'B',
        $marks >= 40 => 'C',
        default => 'F',
    };
}

foreach (['Asha' => 82, 'Imran' => 67, 'Neha' => 35] as $name => $marks) {
    if ($marks < 40) {
        echo "$name: failed\n";
        continue;
    }
    echo "$name: ", grade($marks), "\n";
}

$sum = 0;
for ($i = 1; $i <= 10; $i++) {
    $sum += $i;
}
echo "Sum: $sum\n";

$n = 2027;
$digits = 0;
while ($n > 0) {
    $digits++;
    $n = intdiv($n, 10);
}
echo "Digits: $digits\n";
