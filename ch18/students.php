<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$result = db()->query('SELECT roll_no, name, marks FROM students ORDER BY roll_no');

$title = 'Students';
require __DIR__ . '/header.php';
?>
<table>
  <tr><th>Roll No.</th><th>Name</th><th>Marks</th></tr>
<?php foreach ($result as $row): ?>
  <tr>
    <td><?= e($row['roll_no']) ?></td>
    <td><?= e($row['name']) ?></td>
    <td><?= $row['marks'] === null ? 'Absent' : e($row['marks']) ?></td>
  </tr>
<?php endforeach; ?>
</table>
<?php
require __DIR__ . '/footer.php';
