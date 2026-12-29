<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

const PER_PAGE = 5;

$word = input($_GET, 'word');
$pattern = '%' . addcslashes($word, '\\%_') . '%';

$count = db()->prepare('SELECT COUNT(*) FROM students WHERE name LIKE ?');
$count->execute([$pattern]);
$total = $count->fetchColumn();

$pages = max(1, (int) ceil($total / PER_PAGE));
$page = min(max(1, (int) input($_GET, 'page')), $pages);

$find = db()->prepare('SELECT roll_no, name, department FROM students
                       WHERE name LIKE :pattern ORDER BY name, roll_no
                       LIMIT :size OFFSET :start');
$find->bindValue('pattern', $pattern);
$find->bindValue('size', PER_PAGE, PDO::PARAM_INT);
$find->bindValue('start', ($page - 1) * PER_PAGE, PDO::PARAM_INT);
$find->execute();

function pageLink(string $word, int $page, string $label): string
{
    $query = http_build_query(['word' => $word, 'page' => $page]);
    return '<a href="?' . e($query) . '">' . e($label) . '</a>';
}

$title = 'Search Students';
require __DIR__ . '/header.php';
?>
<form>
  <label>Name contains: <input name="word" value="<?= e($word) ?>"></label>
  <button>Search</button>
</form>
<table>
  <tr><th>Roll No.</th><th>Name</th><th>Department</th></tr>
<?php foreach ($find as $row): ?>
  <tr>
    <td><?= e($row['roll_no']) ?></td>
    <td><?= e($row['name']) ?></td>
    <td><?= e($row['department']) ?></td>
  </tr>
<?php endforeach; ?>
</table>
<p>
  <?= $page > 1 ? pageLink($word, $page - 1, 'Previous') : '' ?>
  Page <?= $page ?> of <?= $pages ?> (<?= $total ?> found)
  <?= $page < $pages ? pageLink($word, $page + 1, 'Next') : '' ?>
</p>
<?php
require __DIR__ . '/footer.php';
