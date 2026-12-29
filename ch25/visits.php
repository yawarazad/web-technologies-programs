<?php
declare(strict_types=1);
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
    header('Location: visits.php', true, 303);
    exit;
}
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Visits</title></head>
<body>
<p>Visits in this session: <?= $_SESSION['visits'] ?></p>
<form method="post"><button>End the session</button></form>
</body>
</html>
