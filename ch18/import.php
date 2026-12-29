<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

if (PHP_SAPI !== 'cli' || $argc !== 2 || !is_readable($argv[1])) {
    exit("Usage: php import.php FILE.csv\n");
}
$file = fopen($argv[1], 'r');
$update = db()->prepare('UPDATE students SET marks = ? WHERE roll_no = ?');
$exists = db()->prepare('SELECT 1 FROM students WHERE roll_no = ?');
$line = 0;

db()->beginTransaction();
while (($cells = fgetcsv($file, escape: '')) !== false) {
    $line++;
    [$rollNo, $marks] = array_pad($cells, 2, '');
    $exists->execute([$rollNo]);
    $known = $exists->fetchColumn() !== false;
    if (!$known || !preg_match('/^(\d{1,2}|100)$/D', $marks ?? '')) {
        db()->rollBack();
        exit("Line $line is wrong. Nothing was changed.\n");
    }
    $update->execute([$marks, $rollNo]);
}
db()->commit();
echo "Marks entered for $line students\n";
