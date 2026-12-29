<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/model.php';

$id = (int) input($_GET, 'id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student = needUser('student');
    checkToken();
    registerStudent($id, $student);
    $_SESSION['message'] = 'You are registered for ' . findEvent($id)['title'] . '.';
    go('registrations.php');
}
$event = findEvent($id);
$role = $_SESSION['user']['role'] ?? 'visitor';

$title = $event['title'];
require __DIR__ . '/header.php';
?>
    <p><?= e(indiaTime($event['starts_at'])) ?>, <?= e($event['venue']) ?></p>
    <p><strong><?= e(seatsText($event)) ?></strong></p>
<?php if ($role === 'visitor'): ?>
    <p><a href="login.php">Log in</a> to register.</p>
<?php elseif ($role === 'student'): ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <p><button>Register</button></p>
    </form>
<?php else: ?>
    <p><a href="edit-event.php?id=<?= $id ?>">Change this event</a></p>
    <h2>Registered Students</h2>
    <ul>
<?php foreach (run('SELECT u.roll_no, u.name
                    FROM registrations AS r JOIN users AS u ON u.id = r.user_id
                    WHERE r.event_id = ? ORDER BY u.roll_no', [$id]) as $row): ?>
      <li><?= e($row['roll_no']) ?> <?= e($row['name']) ?></li>
<?php endforeach; ?>
    </ul>
<?php endif;
require __DIR__ . '/footer.php';
