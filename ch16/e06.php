<?php
$name = 'asha verma';
echo ucwords($name), ' has ', strlen($name), " characters\n";
echo strtoupper(substr($name, 0, 4)), ' ', substr($name, -5), "\n";
echo str_replace('verma', 'sharma', $name), "\n";

$parts = explode(',', 'HTML,CSS,PHP');
echo count($parts), ': ', implode(' and ', $parts), "\n";

var_dump(strpos($name, 'a'), str_contains($name, 'verma'));
echo strlen('नमस्ते'), ' bytes, ', mb_strlen('नमस्ते'), " characters\n";
printf("%s: %05d %.2f\n", 'Values', 42, 3.14159);
