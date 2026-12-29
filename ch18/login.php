<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $find = db()->prepare('SELECT * FROM accounts WHERE username = ?');
    $find->execute([input($_POST, 'username')]);
    $account = $find->fetch();
    $password = $_POST['password'] ?? '';
    if ($account && is_string($password)
        && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $account['username'];
        go('home.php');
    }
    $message = 'The user name or password is wrong.';
}

$title = 'Log In';
require __DIR__ . '/header.php';
?>
<p class="error"><?= e($message) ?></p>
<form method="post">
  <label>User name: <input name="username" required></label>
  <label>Password: <input type="password" name="password" required></label>
  <button>Log in</button>
</form>
<?php
require __DIR__ . '/footer.php';
