<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$student = needUser('student');
if (isset($_GET['student']) && (int) input($_GET, 'student') !== $student) {
    throw new Refused('You can see only your own registrations.', 403);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $cancelled = run('DELETE FROM registrations WHERE event_id = ? AND user_id = ?',
        [(int) input($_POST, 'event'), $student])->rowCount();
    if ($cancelled === 0) {
        throw new Refused('You are not registered for this event.', 404);
    }
    $_SESSION['message'] = 'The registration is cancelled.';
    go('registrations.php');
}
$rows = run('SELECT e.id, e.title, e.starts_at
             FROM registrations AS r JOIN events AS e ON e.id = r.event_id
             WHERE r.user_id = ? ORDER BY e.starts_at', [$student]);

$title = 'My Registrations';
require __DIR__ . '/header.php';
?>
    <table>
      <thead><tr><th>Event</th><th>Time</th><th>Action</th></tr></thead>
      <tbody>
<?php foreach ($rows as $row): ?>
        <tr>
          <td><?= e($row['title']) ?></td>
          <td><?= e(indiaTime($row['starts_at'])) ?></td>
          <td><form method="post">
            <input type="hidden" name="token" value="<?= e(token()) ?>">
            <input type="hidden" name="event" value="<?= $row['id'] ?>">
            <button>Cancel</button>
          </form></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
<?php
require __DIR__ . '/footer.php';
