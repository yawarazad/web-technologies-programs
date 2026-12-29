<?php
declare(strict_types=1);
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));

$db = new PDO(getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=college;charset=utf8mb4',
    getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('The form is not valid.');
    }
    $title = trim((string) ($_POST['title'] ?? ''));
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    if ($title === '' || mb_strlen($title) > 100 || $price === false || $price < 0.01
        || $price > 99999) {
        $error = 'Enter a title and a price greater than 0.';
    } else {
        $insert = $db->prepare('INSERT INTO books (title, price) VALUES (?, ?)');
        $insert->execute([$title, $price]);
        header('Location: books.php', true, 303);
        exit;
    }
}
$books = $db->query('SELECT title, price FROM books ORDER BY title')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Books</title></head>
<body>
<h1>Books</h1>
<form method="post">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <label>Title <input name="title"></label>
  <label>Price <input name="price"></label> <button>Add</button>
</form>
<p role="alert"><?= $error ?></p>
<table border="1">
  <tr><th>Title</th><th>Price</th></tr>
<?php foreach ($books as $book): ?>
  <tr><td><?= htmlspecialchars($book['title']) ?></td><td><?= $book['price'] ?></td></tr>
<?php endforeach; ?>
</table>
</body>
</html>
