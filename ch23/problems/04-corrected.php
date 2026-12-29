<?php
require __DIR__ . '/../demo/common.php';
user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $email = filter_var(input($_POST, 'email'), FILTER_VALIDATE_EMAIL);
    if ($email !== false) {
        $_SESSION['email'] = $email;
    }
}
?>
<p>Email: <?= e($_SESSION['email'] ?? 'none') ?></p>
<form method="post">
  <input type="hidden" name="token" value="<?= token() ?>">
  <input type="email" name="email" aria-label="New address"> <button>Change</button>
</form>
