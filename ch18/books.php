<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$errors = [];
$book = ['id' => 0, 'title' => '', 'author' => '', 'copies' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) input($_POST, 'id');
    if (input($_POST, 'action') === 'delete') {
        db()->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
    } else {
        $book = ['id' => $id, 'title' => input($_POST, 'title'),
                 'author' => input($_POST, 'author'),
                 'copies' => input($_POST, 'copies')];
        if ($book['title'] === '' || mb_strlen($book['title']) > 100) {
            $errors[] = 'Enter a title of up to 100 characters.';
        }
        if ($book['author'] === '' || mb_strlen($book['author']) > 60) {
            $errors[] = 'Enter an author of up to 60 characters.';
        }
        if (!preg_match('/^\d{1,3}$/D', $book['copies'])) {
            $errors[] = 'Copies must be a whole number from 0 to 999.';
        }
        if ($errors === [] && $id === 0) {
            db()->prepare('INSERT INTO books (title, author, copies)
                           VALUES (?, ?, ?)')
                ->execute([$book['title'], $book['author'], $book['copies']]);
        } elseif ($errors === []) {
            db()->prepare('UPDATE books SET title = ?, author = ?, copies = ?
                           WHERE id = ?')
                ->execute([$book['title'], $book['author'], $book['copies'], $id]);
        }
    }
    if ($errors === []) {
        go('books.php');
    }
    http_response_code(422);
} elseif (isset($_GET['edit'])) {
    $find = db()->prepare('SELECT * FROM books WHERE id = ?');
    $find->execute([(int) input($_GET, 'edit')]);
    $book = $find->fetch() ?: $book;
}

$title = 'Library Books';
require __DIR__ . '/header.php';
?>
<table>
  <tr><th>Title</th><th>Author</th><th>Copies</th><th>Action</th></tr>
<?php foreach (db()->query('SELECT * FROM books ORDER BY title') as $row): ?>
  <tr>
    <td><?= e($row['title']) ?></td>
    <td><?= e($row['author']) ?></td>
    <td><?= e($row['copies']) ?></td>
    <td><a href="?edit=<?= $row['id'] ?>">Edit</a>
      <form method="post">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button>Delete</button>
      </form></td>
  </tr>
<?php endforeach; ?>
</table>
<h2><?= $book['id'] ? 'Edit Book' : 'Add Book' ?></h2>
<?php foreach ($errors as $message): ?>
<p class="error"><?= e($message) ?></p>
<?php endforeach; ?>
<form method="post" action="books.php">
  <input type="hidden" name="id" value="<?= $book['id'] ?>">
  <label>Title: <input name="title" value="<?= e($book['title']) ?>"></label>
  <label>Author: <input name="author" value="<?= e($book['author']) ?>"></label>
  <label>Copies: <input name="copies" value="<?= e($book['copies']) ?>"></label>
  <button>Save</button>
</form>
<?php
require __DIR__ . '/footer.php';
