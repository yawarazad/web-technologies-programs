<?php
$first = password_hash('river-42-lamp', PASSWORD_DEFAULT);
$second = password_hash('river-42-lamp', PASSWORD_DEFAULT);

echo strlen($first), ' ', substr($first, 0, 7), "\n";
var_dump($first === $second);
var_dump(password_verify('river-42-lamp', $first));
var_dump(password_verify('river-43-lamp', $first));
