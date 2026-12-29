<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $_SESSION = [];
    session_destroy();
}
go('index.php');
