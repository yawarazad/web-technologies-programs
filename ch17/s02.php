<?php
declare(strict_types=1);
session_start();

$old = filter_var($_COOKIE['visits'] ?? 0, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0, 'max_range' => 100000, 'default' => 0]]);
$byCookie = $old + 1;
setcookie('visits', (string) $byCookie, ['expires' => time() + 30 * 24 * 60 * 60,
    'httponly' => true, 'samesite' => 'Lax']);

$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Visits</title>
</head>
<body>
  <h1>Visits</h1>
  <p>Cookie: visit <?= $byCookie ?></p>
  <p>Session: visit <?= $_SESSION['visits'] ?></p>
</body>
</html>
