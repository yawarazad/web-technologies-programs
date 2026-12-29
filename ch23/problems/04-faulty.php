<?php
require __DIR__ . '/../demo/common.php';
user();
if (isset($_GET['email'])) {
    $_SESSION['email'] = input($_GET, 'email');
}
echo 'Email: ', e($_SESSION['email'] ?? 'none');
