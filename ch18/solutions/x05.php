<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$columns = ['roll_no' => 'Roll No.', 'name' => 'Name', 'marks' => 'Marks'];
$sort = input($_GET, 'sort');
if (!isset($columns[$sort])) {
    $sort = 'roll_no';
}
// $sort is now one of our own three words, so it is safe in the SQL text.
$result = db()->query("SELECT roll_no, name, marks FROM students
                       ORDER BY $sort, roll_no");
$title = 'Students';
require __DIR__ . '/header.php';
?>
<table>
  <tr>
<?php foreach ($columns as $column => $heading): ?>
    <th><a href="?sort=<?= $column ?>"><?= $heading ?></a></th>
<?php endforeach; ?>
  </tr>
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
