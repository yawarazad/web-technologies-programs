<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$pattern = '%' . addcslashes(input($_GET, 'word'), '\\%_') . '%';
$find = db()->prepare('SELECT roll_no, name, marks FROM students
                       WHERE name LIKE ? ORDER BY name LIMIT 10');
$find->execute([$pattern]);

header('Content-Type: application/json');
echo json_encode($find->fetchAll(), JSON_THROW_ON_ERROR);
