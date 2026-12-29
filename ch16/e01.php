<?php
$number = 7;
$title = "Table of $number";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
</head>
<body>
  <h1><?= $title ?></h1>
  <ul>
<?php for ($i = 1; $i <= 5; $i++): ?>
    <li><?= $number ?> × <?= $i ?> = <?= $number * $i ?></li>
<?php endfor; ?>
  </ul>
</body>
</html>
