<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {         // the Log out button
    $_SESSION = [];
    session_destroy();
}
if (!isset($_SESSION['username'])) {
    go('login.php');
}

$title = 'Welcome, ' . $_SESSION['username'];
require __DIR__ . '/header.php';
?>
<form method="post"><button>Log out</button></form>
<?php
require __DIR__ . '/footer.php';
