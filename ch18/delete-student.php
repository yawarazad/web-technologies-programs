<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete = db()->prepare('DELETE FROM students WHERE roll_no = ?');
    $delete->execute([input($_POST, 'roll_no')]);
    $message = $delete->rowCount() === 1
        ? 'The student was deleted.' : 'No student has that roll number.';
}

$title = 'Delete a Student';
require __DIR__ . '/header.php';
?>
<p role="status"><?= e($message) ?></p>
<form method="post">
  <label>Roll number: <input name="roll_no" required></label>
  <button>Delete</button>
</form>
<?php
require __DIR__ . '/footer.php';
