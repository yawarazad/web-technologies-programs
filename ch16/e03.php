<?php
echo 7 / 2, ' ', intdiv(7, 2), ' ', 7 % 2, ' ', 2 ** 10, "\n";
echo '10' + 5, ' ', '10' . 5, "\n";

var_dump('5' == 5, '5' === 5, '1e1' == '10');
var_dump((int) '25 km', (bool) '0', (string) false);

$marks = null;
echo $marks ?? 'absent', ' ', 3 <=> 8, "\n";
