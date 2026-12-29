<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$sort = input($_GET, 'sort');
foreach (db()->query("SELECT name FROM users ORDER BY $sort") as $row) {
    echo e($row['name']), "<br>\n";
}
