<?php
$file = __DIR__ . '/visitors.txt';

file_put_contents($file, "Asha\nImran\n");
file_put_contents($file, "Neha\n", FILE_APPEND | LOCK_EX);
echo filesize($file), " bytes\n";

$names = file($file, FILE_IGNORE_NEW_LINES);
echo count($names), ' names, the last is ', $names[2], "\n";

$handle = fopen($file, 'r');
$number = 0;
while (($line = fgets($handle)) !== false) {
    $number++;
    echo $number, ': ', rtrim($line), "\n";
}
fclose($handle);

unlink($file);
var_dump(is_file($file));
