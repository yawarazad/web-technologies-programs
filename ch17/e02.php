<?php
$years = ['1', '2'];
$subjects = ['HTML', 'PHP', 'SQL'];

$year = $_POST['year'] ?? '';
$chosen = $_POST['subjects'] ?? [];
$chosen = is_array($chosen) ? array_intersect($subjects, $chosen) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Subjects</title>
</head>
<body>
  <h1>Subjects</h1>
  <form method="post">
    <p>Year:
<?php foreach ($years as $y): ?>
      <label><input type="radio" name="year" value="<?= $y ?>"> <?= $y ?></label>
<?php endforeach; ?>
    </p>
    <p>Subjects:
<?php foreach ($subjects as $s): ?>
      <label><input type="checkbox" name="subjects[]" value="<?= $s ?>">
        <?= $s ?></label>
<?php endforeach; ?>
    </p>
    <button>Send</button>
  </form>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
  <p>Year: <?= in_array($year, $years, true) ? $year : 'not selected' ?>.
    Subjects: <?= $chosen === [] ? 'none' : implode(', ', $chosen) ?></p>
<?php endif; ?>
</body>
</html>
