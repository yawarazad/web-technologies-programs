<?php
require __DIR__ . '/../demo/common.php';
$marks = require __DIR__ . '/marks.php';
user();
$roll = input($_GET, 'roll');
echo isset($marks[$roll]) ? "Marks: $marks[$roll]" : 'No marks';
