<?php
declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text);
}

$values = ['name' => '', 'mark' => '', 'comment' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $value = $_POST[$field] ?? '';
        $values[$field] = is_string($value) ? trim($value) : '';
    }
    if ($values['name'] === '') {
        $errors['name'] = 'Enter your name.';
    }
    if (!in_array($values['mark'], ['1', '2', '3', '4', '5'], true)) {
        $errors['mark'] = 'Select a mark.';
    }
    if (mb_strlen($values['comment']) < 10) {
        $errors['comment'] = 'Write at least 10 characters.';
    }
    if ($errors === []) {
        // a real program stores the data here
        header('Location: s01.php?sent=1', true, 303);
        exit;
    }
    http_response_code(422);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Feedback</title>
  <style>.error { font-weight: bold; }</style>
</head>
<body>
  <h1>Feedback</h1>
<?php if (isset($_GET['sent']) && $errors === []): ?>
  <p>Thank you for your feedback.</p>
<?php endif; ?>
  <form method="post" action="s01.php">
    <p><label>Name: <input name="name" value="<?= e($values['name']) ?>"></label>
      <span class="error"><?= $errors['name'] ?? '' ?></span></p>
    <p>Mark:
<?php for ($i = 1; $i <= 5; $i++): ?>
      <label><input type="radio" name="mark" value="<?= $i ?>"<?=
        $values['mark'] === (string) $i ? ' checked' : '' ?>> <?= $i ?></label>
<?php endfor; ?>
      <span class="error"><?= $errors['mark'] ?? '' ?></span></p>
    <p><label>Comment:<br>
      <textarea name="comment" rows="3" cols="35"><?=
        e($values['comment']) ?></textarea></label>
      <span class="error"><?= $errors['comment'] ?? '' ?></span></p>
    <button>Send</button>
  </form>
</body>
</html>
