<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$query = db()->prepare('SELECT * FROM users WHERE email = ?');
$query->execute([input($_POST, 'email')]);
$user = $query->fetch();
if ($user && password_verify(input($_POST, 'password'), $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['roll_no' => $user['roll_no']];
    echo 'Welcome, ', e($user['name']);
} else {
    echo 'The email address or the password is wrong.';
}
