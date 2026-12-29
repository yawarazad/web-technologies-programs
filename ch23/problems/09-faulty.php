<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$email = input($_POST, 'email');
$password = md5(input($_POST, 'password'));
$user = db()->query("SELECT * FROM users
    WHERE email = '$email' AND password = '$password'")->fetch();
echo $user ? 'Welcome, ' . e($user['name']) : 'Wrong password';
