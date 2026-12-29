<?php
$name = 'Asha Verma';
$marks = ['HTML and CSS' => 78, 'JavaScript' => 64, 'PHP' => 71, 'Databases' => 86];

$total = array_sum($marks);
$percent = $total / count($marks);
$grade = match (true) {
    min($marks) < 40 => 'F',
    $percent >= 80 => 'A',
    $percent >= 60 => 'B',
    default => 'C',
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Marks Sheet</title>
  <style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 4px 10px; text-align: left; }
  </style>
</head>
<body>
  <h1>Marks Sheet</h1>
  <p>Name: <?= htmlspecialchars($name) ?></p>
  <table>
    <tr><th>Subject</th><th>Marks</th><th>Result</th></tr>
<?php foreach ($marks as $subject => $m): ?>
    <tr><td><?= htmlspecialchars($subject) ?></td><td><?= $m ?></td>
      <td><?= $m >= 40 ? 'Pass' : 'Fail' ?></td></tr>
<?php endforeach; ?>
    <tr><th>Total</th><td><?= $total ?></td><td>of <?= count($marks) * 100 ?></td></tr>
  </table>
  <p>Percentage: <?= number_format($percent, 1) ?>, grade: <?= $grade ?></p>
</body>
</html>
