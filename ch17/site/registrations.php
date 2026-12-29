<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/store.php';

if (!isset($_SESSION['user'])) {
    go('login.php');
}
$roll = $_SESSION['user']['roll_no'];
$own = array_filter(registrations(), fn (array $r): bool => $r['roll_no'] === $roll);
$chosen = array_column($own, 'event_id');

$title = 'My Registrations';
require __DIR__ . '/header.php';
?>
    <ul>
<?php foreach (events() as $event): ?>
<?php if (in_array($event['id'], $chosen, true)): ?>
      <li><?= e($event['title']) ?>, <?= e(indiaTime($event['starts_at'])) ?>,
        <?= e($event['venue']) ?></li>
<?php endif; ?>
<?php endforeach; ?>
    </ul>
    <p>Number of registrations: <?= count($own) ?></p>
<?php
require __DIR__ . '/footer.php';
