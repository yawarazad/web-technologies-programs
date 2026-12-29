<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$name = strtolower(input($_POST, 'username'));
$password = $_POST['password'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/^[a-z][a-z0-9]{2,29}$/D', $name)) {
        $errors[] = 'The name has 3 to 30 letters or digits, first a letter.';
    }
    if (!is_string($password) || mb_strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'The password needs 10 to 72 characters.';
    } elseif ($password !== ($_POST['repeated'] ?? '')) {
        $errors[] = 'The two passwords are different.';
    }
    if ($errors === []) {
        try {
            db()->prepare('INSERT INTO accounts (username, password_hash)
                           VALUES (?, ?)')
                ->execute([$name, password_hash($password, PASSWORD_DEFAULT)]);
            go('login.php');
        } catch (PDOException $error) {
            if ($error->errorInfo[1] !== 1062) {
                throw $error;
            }
            $errors[] = 'This user name is already used.';
        }
    }
    http_response_code(422);
}

$title = 'Create an Account';
require __DIR__ . '/header.php';
foreach ($errors as $message): ?>
<p class="error"><?= e($message) ?></p>
<?php endforeach; ?>
<form method="post">
  <label>User name:
    <input name="username" value="<?= e($name) ?>"
      autocomplete="username" required></label>
  <label>Password:
    <input type="password" name="password" autocomplete="new-password" required></label>
  <label>Password again:
    <input type="password" name="repeated" autocomplete="new-password" required></label>
  <button>Create</button>
</form>
<?php
require __DIR__ . '/footer.php';
