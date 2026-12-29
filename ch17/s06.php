<?php
declare(strict_types=1);
const BOOK = __DIR__ . '/storage/guestbook.txt';     // outside the web folder in a real site

function e(string $text): string
{
    return htmlspecialchars($text);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $text = is_string($_POST['text'] ?? null) ? trim($_POST['text']) : '';
    if ($name === '' || $text === '' || mb_strlen($name) > 40 || mb_strlen($text) > 500) {
        $error = 'Enter a name (at most 40 characters) and a message (at most 500).';
        http_response_code(422);
    } else {
        $line = json_encode(['name' => $name, 'text' => $text], JSON_THROW_ON_ERROR);
        file_put_contents(BOOK, $line . "\n", FILE_APPEND | LOCK_EX);
        header('Location: s06.php', true, 303);
        exit;
    }
}
$lines = is_file(BOOK) ? file(BOOK, FILE_IGNORE_NEW_LINES) : [];
$entries = array_map(fn (string $l): array => json_decode($l, true), array_reverse($lines));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Guest Book</title>
</head>
<body>
  <h1>Guest Book</h1>
  <p role="alert"><?= e($error) ?></p>
  <form method="post">
    <p><label>Name: <input name="name" maxlength="40" value="<?= e($name ?? '') ?>"></label></p>
    <p><label>Message:<br>
      <textarea name="text" rows="3" cols="35" maxlength="500"><?= e($text ?? '') ?></textarea></label></p>
    <button>Write</button>
  </form>
<?php foreach ($entries as $entry): ?>
  <h2><?= e($entry['name']) ?></h2>
  <p><?= nl2br(e($entry['text'])) ?></p>
<?php endforeach; ?>
</body>
</html>
