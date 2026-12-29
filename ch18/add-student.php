<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$errors = [];
$rollNo = strtoupper(input($_POST, 'roll_no'));
$name = input($_POST, 'name');
$department = input($_POST, 'department');
$departments = ['CSE', 'IT', 'ECE', 'ME'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/^[A-Z]{2}-\d{3}$/D', $rollNo)) {
        $errors[] = 'Write the roll number like CS-105.';
    }
    if ($name === '' || mb_strlen($name) > 60) {
        $errors[] = 'Enter a name of up to 60 characters.';
    }
    if (!in_array($department, $departments, true)) {
        $errors[] = 'Choose a department.';
    }
    if ($errors === []) {
        try {
            $add = db()->prepare('INSERT INTO students (roll_no, name, department)
                                  VALUES (:roll_no, :name, :department)');
            $add->execute(['roll_no' => $rollNo, 'name' => $name,
                           'department' => $department]);
            go('students.php');
        } catch (PDOException $error) {
            if ($error->errorInfo[1] !== 1062) {       // not a duplicate key
                throw $error;
            }
            $errors[] = "Roll number $rollNo is already in the list.";
        }
    }
    http_response_code(422);
}

$title = 'Add a Student';
require __DIR__ . '/header.php';
foreach ($errors as $message): ?>
<p class="error"><?= e($message) ?></p>
<?php endforeach; ?>
<form method="post">
  <label>Roll number:
    <input name="roll_no" value="<?= e($rollNo) ?>" required></label>
  <label>Name:
    <input name="name" value="<?= e($name) ?>" maxlength="60" required></label>
  <label>Department:
    <select name="department">
<?php foreach ($departments as $d): ?>
      <option<?= $d === $department ? ' selected' : '' ?>><?= e($d) ?></option>
<?php endforeach; ?>
    </select></label>
  <button>Add</button>
</form>
<?php
require __DIR__ . '/footer.php';
