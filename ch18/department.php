<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$department = input($_GET, 'department');
$find = db()->prepare(
    'SELECT roll_no, name FROM students WHERE department = :department');
$find->execute(['department' => $department]);
$rows = $find->fetchAll();

$title = 'Department List';
require __DIR__ . '/header.php';
?>
<p>Students found: <?= count($rows) ?></p>
<ul>
<?php foreach ($rows as $row): ?>
  <li><?= e($row['roll_no']) ?> <?= e($row['name']) ?></li>
<?php endforeach; ?>
</ul>
<?php
require __DIR__ . '/footer.php';
