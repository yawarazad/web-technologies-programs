<?php
declare(strict_types=1);

$db = new mysqli('127.0.0.1', 'webapp', 'change-this', 'college', 3306);
$db->set_charset('utf8mb4');

$find = $db->prepare('SELECT name, marks FROM students WHERE department = ?');
$department = 'IT';
$find->bind_param('s', $department);
$find->execute();
foreach ($find->get_result() as $row) {
    echo $row['name'], ': ', $row['marks'], "\n";
}
