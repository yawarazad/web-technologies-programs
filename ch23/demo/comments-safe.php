<?php
require __DIR__ . '/common.php';
$comments = require __DIR__ . '/comments.php';
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Comments</title></head>
<body>
<h1>Comments</h1>
<?php foreach ($comments as $c): ?>
<p><?= e($c['name']) ?>: <?= e($c['text']) ?></p>
<?php endforeach; ?>
</body>
</html>
