<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marks = input($_POST, 'marks');
    $rollNo = input($_POST, 'roll_no');
    $find = db()->prepare('SELECT 1 FROM students WHERE roll_no = ?');
    $find->execute([$rollNo]);
    if ($find->fetchColumn() === false) {
        $message = 'No student has that roll number.';
    } elseif (!preg_match('/^(\d{1,2}|100)?$/D', $marks)) {
        $message = 'Marks must be from 0 to 100, or empty for absent.';
    } else {
        db()->prepare('UPDATE students SET marks = ? WHERE roll_no = ?')
            ->execute([$marks === '' ? null : $marks, $rollNo]);
        $message = 'Marks saved.';
    }
}
$title = 'Enter Marks';
require __DIR__ . '/header.php';
?>
<p role="status"><?= e($message) ?></p>
<form method="post">
  <label>Roll number: <input name="roll_no" required></label>
  <label>Marks: <input name="marks"></label>
  <button>Save</button>
</form>
<?php
require __DIR__ . '/footer.php';
