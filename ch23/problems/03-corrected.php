<?php
require __DIR__ . '/../demo/common.php';
$marks = require __DIR__ . '/marks.php';
$roll = user();                                 // from the session, not from the URL
echo isset($marks[$roll]) ? "Marks: $marks[$roll]" : 'No marks';
