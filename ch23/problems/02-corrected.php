<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$columns = ['name' => 'name', 'number' => 'roll_no'];
$sort = $columns[input($_GET, 'sort')] ?? 'name';
foreach (db()->query("SELECT name FROM users ORDER BY $sort") as $row) {
    echo e($row['name']), "<br>\n";
}
