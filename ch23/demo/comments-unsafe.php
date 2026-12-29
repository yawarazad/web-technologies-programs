<?php
// WARNING: deliberately faulty. Run it only on your own computer.
$comments = require __DIR__ . '/comments.php';
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Comments</title></head>
<body>
<h1>Comments</h1>
<?php foreach ($comments as $c): ?>
<p><?= $c['name'] ?>: <?= $c['text'] ?></p>
<?php endforeach; ?>
</body>
</html>
