<?php
declare(strict_types=1);
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$db = new PDO(getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=hostel;charset=utf8mb4',
    getenv('DB_USER') ?: 'student', getenv('DB_PASSWORD') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('The form is not valid.');
    }
    $room = trim((string) ($_POST['room'] ?? ''));
    $details = trim((string) ($_POST['details'] ?? ''));
    if (preg_match('/^[A-Z]-\d{1,3}$/', $room) && $details !== '' && mb_strlen($details) <= 500) {
        $db->prepare('INSERT INTO complaints (room, details) VALUES (?, ?)')
            ->execute([$room, $details]);
        header('Location: complaints.php', true, 303);
        exit;
    }
    $error = 'Enter a room such as B-12 and the details.';
}
$rows = $db->query('SELECT room, details FROM complaints ORDER BY id DESC LIMIT 10')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Complaints</title></head>
<body>
<h1>Complaint Box</h1>
<form method="post">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <p><label>Room <input name="room"></label></p>
  <p><label>Details <input name="details" maxlength="500"></label> <button>Send</button></p>
</form>
<p role="alert"><?= $error ?></p>
<ul>
<?php foreach ($rows as $row): ?>
  <li><?= htmlspecialchars($row['room'] . ': ' . $row['details']) ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
