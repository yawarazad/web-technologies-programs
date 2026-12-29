<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$result = db()->query('SELECT name, marks FROM students
                       WHERE marks IS NOT NULL ORDER BY marks DESC, name LIMIT 3');
$title = 'Top Three';
require __DIR__ . '/header.php';
?>
<ol>
<?php foreach ($result as $row): ?>
  <li><?= e($row['name']) ?>, <?= e($row['marks']) ?></li>
<?php endforeach; ?>
</ol>
<?php
require __DIR__ . '/footer.php';
