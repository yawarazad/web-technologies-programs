<?php
$name = 'Asha';
$age = 19;
$average = 78.5;
$hostel = true;
$phone = null;

var_dump($name, $age, $average, $hostel, $phone);

$age = 'nineteen';                   // the type can change
echo gettype($age), "\n";
var_dump(isset($name), isset($phone), isset($city));
