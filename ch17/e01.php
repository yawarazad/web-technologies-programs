<?php
$word = $_GET['word'] ?? '';
if (!is_string($word)) {
    $word = '';
}
$word = trim($word);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search</title>
</head>
<body>
  <h1>Search</h1>
  <form method="get">
    <label>Word: <input type="search" name="word"
      value="<?= htmlspecialchars($word) ?>"></label>
    <button>Search</button>
  </form>
<?php if ($word !== ''): ?>
  <p>You searched for: <?= htmlspecialchars($word) ?></p>
<?php endif; ?>
</body>
</html>
