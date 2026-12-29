<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $email = strtolower(input($_POST, 'email'));
    $password = $_POST['password'] ?? '';
    $user = array_find(require __DIR__ . '/users.php',
        fn (array $u): bool => $u['email'] === $email);

    if ($user !== null && is_string($password)
        && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash'], $_SESSION['token']);
        $_SESSION['user'] = $user;
        go('registrations.php');
    }
    $error = 'The email address or the password is wrong.';
    http_response_code(422);
}

$title = 'Log In';
require __DIR__ . '/header.php';
?>
    <form method="post">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <p class="error" role="alert"><?= e($error) ?></p>
      <p><label for="email">Email:</label>
        <input type="email" id="email" name="email"
               autocomplete="username" required></p>
      <p><label for="password">Password:</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password" required></p>
      <p><button>Log in</button></p>
    </form>
<?php
require __DIR__ . '/footer.php';
