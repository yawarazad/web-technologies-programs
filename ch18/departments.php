<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$result = db()->query(
    'SELECT department, COUNT(*) AS students, COUNT(marks) AS present,
            ROUND(AVG(marks), 1) AS average, MAX(marks) AS highest
     FROM students GROUP BY department ORDER BY department');

$title = 'Department-wise Result';
require __DIR__ . '/header.php';
?>
<table>
  <tr><th>Department</th><th>Students</th><th>Present</th>
      <th>Average</th><th>Highest</th></tr>
<?php foreach ($result as $row): ?>
  <tr>
    <td><?= e($row['department']) ?></td>
    <td><?= e($row['students']) ?></td>
    <td><?= e($row['present']) ?></td>
    <td><?= e($row['average'] ?? '-') ?></td>
    <td><?= e($row['highest'] ?? '-') ?></td>
  </tr>
<?php endforeach; ?>
</table>
<?php
require __DIR__ . '/footer.php';
