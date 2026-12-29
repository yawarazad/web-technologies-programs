<?php
$first = new DateTimeImmutable('2027-02-01');
$before = (int) $first->format('N') - 1;             // empty cells before day 1
$cells = [...array_fill(0, $before, ''), ...range(1, (int) $first->format('t'))];
while (count($cells) % 7 !== 0) {
    $cells[] = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Calendar</title>
  <style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 6px 10px; text-align: right; }
  </style>
</head>
<body>
  <h1><?= $first->format('F Y') ?></h1>
  <table>
    <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr>
<?php foreach (array_chunk($cells, 7) as $week): ?>
    <tr><td><?= implode('</td><td>', $week) ?></td></tr>
<?php endforeach; ?>
  </table>
</body>
</html>
